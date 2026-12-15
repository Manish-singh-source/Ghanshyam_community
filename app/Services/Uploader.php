<?php
declare(strict_types=1);

namespace App\Services;

/**
 * Upload handling with type/size checks.
 * Images are re-encoded with GD (resized + compressed), which also strips any hidden payload.
 * Proof documents go to storage/proofs (not web-accessible) and are served to admins only.
 */
class Uploader
{
    public const IMAGE_PATH_RE = '#^uploads/(cards|businesses|site)/[a-f0-9]{32}\.(jpg|png)$#';
    public const PROOF_PATH_RE = '#^[a-f0-9]{32}\.(pdf|jpg|png)$#';

    /** @return array{0:?string,1:?string} [path, error] — path relative to public/, null when no file. */
    public static function image(?array $file, string $dir, int $maxPx = 0): array
    {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return [null, null];
        if ($file['error'] !== UPLOAD_ERR_OK) return [null, self::errorText($file['error'])];
        if ($file['size'] > config('upload.image_max')) return [null, 'Image must be 2 MB or smaller.'];

        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!in_array($mime, ['image/jpeg', 'image/png'], true)) return [null, 'Only JPG or PNG images are allowed.'];
        $info = @getimagesize($file['tmp_name']);
        if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG], true)) return [null, 'This image could not be read.'];

        if (!function_exists('imagecreatetruecolor')) {
            // GD not enabled: keep the validated original (no resize/compression).
            $rel = 'uploads/' . $dir . '/' . bin2hex(random_bytes(16)) . ($info[2] === IMAGETYPE_PNG ? '.png' : '.jpg');
            return move_uploaded_file($file['tmp_name'], PUBLIC_PATH . '/' . $rel) ? [$rel, null] : [null, 'Could not save the image. Please try again.'];
        }

        $src =$mime === 'image/png' ? @imagecreatefrompng($file['tmp_name']) : @imagecreatefromjpeg($file['tmp_name']);
        if (!$src) return [null, 'This image could not be read.'];
        if ($mime === 'image/jpeg') $src = self::fixOrientation($src, $file['tmp_name']);

        $maxPx = $maxPx ?: (int)config('upload.image_max_px', 1400);
        [$w, $h] = [imagesx($src), imagesy($src)];
        $scale = min(1, $maxPx / max($w, $h));
        $nw = max(1, (int)round($w * $scale));
        $nh = max(1, (int)round($h * $scale));
        $dst = imagecreatetruecolor($nw, $nh);
        if ($mime === 'image/png') {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
        }
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);

        $ext = $mime === 'image/png' ? 'png' : 'jpg';
        $rel = 'uploads/' . $dir . '/' . bin2hex(random_bytes(16)) . '.' . $ext;
        $abs = PUBLIC_PATH . '/' . $rel;
        $ok = $ext === 'png' ? imagepng($dst, $abs, 8) : imagejpeg($dst, $abs, 82);
        imagedestroy($src);
        imagedestroy($dst);
        return $ok ? [$rel, null] : [null, 'Could not save the image. Please try again.'];
    }

    /** Multiple images from a `name[]` input. @return array{0:string[],1:?string} */
    public static function images(?array $files, string $dir, int $limit): array
    {
        $paths = [];
        if (!$files || !is_array($files['name'] ?? null)) return [[], null];
        $count = 0;
        foreach ($files['name'] as $i => $name) {
            if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) continue;
            if (++$count > $limit) return [$paths, "You can upload up to {$limit} photos."];
            [$p, $err] = self::image([
                'name' => $name, 'tmp_name' => $files['tmp_name'][$i], 'error' => $files['error'][$i], 'size' => $files['size'][$i],
            ], $dir);
            if ($err) return [$paths, '“' . $name . '”: ' . $err];
            $paths[] = $p;
        }
        return [$paths, null];
    }

    /** Business proof: PDF/JPG/PNG up to 5 MB, saved privately. @return array{0:?string,1:?string} [filename, error] */
    public static function proof(?array $file): array
    {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return [null, null];
        if ($file['error'] !== UPLOAD_ERR_OK) return [null, self::errorText($file['error'])];
        if ($file['size'] > config('upload.proof_max')) return [null, 'Proof must be 5 MB or smaller.'];
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $map = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'];
        if (!isset($map[$mime])) return [null, 'Proof must be a PDF, JPG or PNG file.'];
        if ($mime === 'application/pdf') {
            $head = (string)file_get_contents($file['tmp_name'], false, null, 0, 5);
            if ($head !== '%PDF-') return [null, 'This PDF could not be read.'];
        } elseif (!@getimagesize($file['tmp_name'])) {
            return [null, 'This image could not be read.'];
        }
        $name = bin2hex(random_bytes(16)) . '.' . $map[$mime];
        if (!move_uploaded_file($file['tmp_name'], STORAGE . '/proofs/' . $name)) {
            return [null, 'Could not save the file. Please try again.'];
        }
        return [$name, null];
    }

    /** Copy an uploaded public image into another uploads folder; returns the new path, or null. */
    public static function copyPublic(?string $rel, string $dir): ?string
    {
        if (!$rel || !preg_match(self::IMAGE_PATH_RE, $rel) || !is_file(PUBLIC_PATH . '/' . $rel)) return null;
        $new = 'uploads/' . $dir . '/' . bin2hex(random_bytes(16)) . '.' . pathinfo($rel, PATHINFO_EXTENSION);
        return @copy(PUBLIC_PATH . '/' . $rel, PUBLIC_PATH . '/' . $new) ? $new : null;
    }

    public static function deletePublic(?string $rel): void
    {
        if ($rel && preg_match(self::IMAGE_PATH_RE, $rel) && is_file(PUBLIC_PATH . '/' . $rel)) @unlink(PUBLIC_PATH . '/' . $rel);
    }

    public static function deleteProof(?string $name): void
    {
        if ($name && preg_match(self::PROOF_PATH_RE, $name) && is_file(STORAGE . '/proofs/' . $name)) @unlink(STORAGE . '/proofs/' . $name);
    }

    private static function fixOrientation(\GdImage $img, string $path): \GdImage
    {
        if (!function_exists('exif_read_data')) return $img;
        $exif = @exif_read_data($path);
        $o = (int)($exif['Orientation'] ?? 1);
        $angle = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
        if ($angle) {
            $r = imagerotate($img, $angle, 0);
            if ($r) return $r;
        }
        return $img;
    }

    private static function errorText(int $code): string
    {
        return in_array($code, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
            ? 'This file is too large.'
            : 'Upload failed. Please try again.';
    }
}
