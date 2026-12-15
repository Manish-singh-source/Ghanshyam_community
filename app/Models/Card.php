<?php
declare(strict_types=1);

namespace App\Models;

use App\Services\QrCode;
use App\Services\Uploader;

class Card
{
    public const SLUG_RE = '/^[a-z0-9]+(?:-[a-z0-9]+)*$/';

    private const FIELDS = [
        'slug', 'full_name', 'designation', 'photo', 'business_name', 'category_id', 'logo', 'about', 'services',
        'mobile', 'whatsapp', 'email', 'website', 'address', 'city', 'state', 'pincode', 'maps_link',
        'facebook', 'instagram', 'linkedin', 'youtube', 'x_url',
    ];

    public static function find(int $id): ?array
    {
        return q('SELECT c.*, cat.name AS category_name FROM digital_cards c LEFT JOIN categories cat ON cat.id = c.category_id WHERE c.id = ?', [$id])->fetch() ?: null;
    }

    public static function findBySlug(string $slug): ?array
    {
        return q('SELECT c.*, cat.name AS category_name FROM digital_cards c LEFT JOIN categories cat ON cat.id = c.category_id WHERE c.slug = ?', [$slug])->fetch() ?: null;
    }

    public static function slugAvailable(string $slug, ?int $exceptId = null): bool
    {
        $sql = 'SELECT id FROM digital_cards WHERE slug = ?' . ($exceptId ? ' AND id <> ?' : '');
        return !q($sql, $exceptId ? [$slug, $exceptId] : [$slug])->fetch();
    }

    /** Suggest a free slug based on a name. */
    public static function suggestSlug(string $name, ?int $exceptId = null): string
    {
        $base = slugify($name, 50);
        $slug = $base;
        for ($i = 2; !self::slugAvailable($slug, $exceptId); $i++) $slug = $base . '-' . $i;
        return $slug;
    }

    /** Live card owned by the same email or mobile (to link a business to its owner's card). */
    public static function forContact(string $email, string $mobile): ?array
    {
        return q(
            "SELECT * FROM digital_cards WHERE status = 'Live' AND (email = ? OR mobile = ?) ORDER BY id DESC LIMIT 1",
            [$email, $mobile]
        )->fetch() ?: null;
    }

    /**
     * Validate the Get Card form (used by the public form and the admin editor).
     * @return array{0:array,1:array} [clean data, errors]
     */
    public static function validate(array $in, array $files, ?array $existing = null, bool $requireConsent = true): array
    {
        $err = [];
        $s = fn(string $k): string => trim((string)($in[$k] ?? ''));
        $d = [];

        $d['full_name'] = preg_replace('/\s+/', ' ', $s('full_name'));
        if ($d['full_name'] === '') $err['full_name'] = 'Enter your full name';
        elseif (!preg_match("/^[\p{L} .'-]{2,60}$/u", $d['full_name']) || mb_strlen(preg_replace("/[^\p{L}]/u", '', $d['full_name'])) < 2) {
            $err['full_name'] = 'Use 2–60 letters (spaces, dots and hyphens are fine)';
        }

        $d['designation'] = $s('designation');
        if ($d['designation'] === '') $err['designation'] = 'Enter your designation';
        elseif (mb_strlen($d['designation']) > 80) $err['designation'] = 'Keep it under 80 characters';

        $d['business_name'] = $s('business_name');
        $len = mb_strlen($d['business_name']);
        if ($len === 0) $err['business_name'] = 'Enter your business name';
        elseif ($len < 2 || $len > 80) $err['business_name'] = 'Business name must be 2–80 characters';

        $d['category_id'] = (int)$s('category_id') ?: null;
        if (!$d['category_id'] || !Category::isActiveParent($d['category_id'])) $err['category_id'] = 'Select a business category';

        $d['about'] = $s('about');
        if (mb_strlen($d['about']) > 300) $err['about'] = 'About business can be up to 300 characters';

        $services = parse_list($s('services'));
        if (count($services) > 10) $err['services'] = 'Add up to 10 services or products';
        $d['services'] = json_encode(array_slice($services, 0, 10), JSON_UNESCAPED_UNICODE);

        $d['mobile'] = normalize_mobile($s('mobile'));
        if ($d['mobile'] === '') $err['mobile'] = 'Enter your mobile number';
        elseif (!valid_mobile($d['mobile'])) $err['mobile'] = 'Enter a valid 10-digit mobile number';

        if (!empty($in['whatsapp_same'])) {
            $d['whatsapp'] = $d['mobile'];
        } else {
            $d['whatsapp'] = normalize_mobile($s('whatsapp'));
            if ($d['whatsapp'] !== '' && !valid_mobile($d['whatsapp'])) $err['whatsapp'] = 'Enter a valid 10-digit WhatsApp number';
        }

        $d['email'] = mb_strtolower($s('email'));
        if ($d['email'] === '') $err['email'] = 'Enter your email address';
        elseif (!filter_var($d['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($d['email']) > 150) $err['email'] = 'Enter a valid email address';

        foreach (['website' => 'website', 'maps_link' => 'Google Maps link'] as $k => $label) {
            $u = normalize_url($s($k));
            if ($u === null) $err[$k] = "Enter a valid {$label}";
            $d[$k] = (string)$u;
        }

        $d['address'] = $s('address');
        if ($d['address'] === '') $err['address'] = 'Enter your address';
        elseif (mb_strlen($d['address']) > 255) $err['address'] = 'Address is too long';
        $d['city'] = $s('city');
        if ($d['city'] === '') $err['city'] = 'Enter your city';
        elseif (mb_strlen($d['city']) > 80) $err['city'] = 'City name is too long';
        $d['state'] = $s('state');
        if (!in_array($d['state'], indian_states(), true)) $err['state'] = 'Select your state';
        $d['pincode'] = $s('pincode');
        if (!preg_match('/^[1-9]\d{5}$/', $d['pincode'])) $err['pincode'] = 'Enter a valid 6-digit pincode';

        foreach (social_fields() as $k => [$label]) {
            $u = normalize_url($s($k));
            if ($u === null) $err[$k] = "Enter a valid {$label} link";
            $d[$k] = (string)$u;
        }

        $d['slug'] = strtolower($s('slug'));
        if ($d['slug'] === '') $err['slug'] = 'Choose a card link';
        elseif (strlen($d['slug']) < 3 || strlen($d['slug']) > 60 || !preg_match(self::SLUG_RE, $d['slug'])) {
            $err['slug'] = 'Use 3–60 lowercase letters, numbers and hyphens';
        } elseif (!self::slugAvailable($d['slug'], $existing['id'] ?? null)) {
            $err['slug'] = 'This card link is taken. Try ' . self::suggestSlug($d['slug'], $existing['id'] ?? null);
        }

        if ($requireConsent && empty($in['consent'])) $err['consent'] = 'Please confirm your details and accept the terms';

        // Images: new upload > kept upload from a previous failed attempt > existing value
        foreach (['photo' => 'profile photo', 'logo' => 'logo'] as $k => $label) {
            [$path, $upErr] = Uploader::image($files[$k] ?? null, 'cards', $k === 'logo' ? 600 : 800);
            if ($upErr) $err[$k] = $upErr;
            $keep = $s($k . '_keep');
            if ($path) $d[$k] = $path;
            elseif ($keep !== '' && preg_match(Uploader::IMAGE_PATH_RE, $keep) && is_file(PUBLIC_PATH . '/' . $keep)) $d[$k] = $keep;
            elseif (!empty($in[$k . '_remove'])) $d[$k] = null;
            else $d[$k] = $existing[$k] ?? null;
        }

        return [$d, $err];
    }

    public static function create(array $d, bool $consent = true): int
    {
        $cols = self::FIELDS;
        $vals = array_map(fn($c) => $d[$c] ?? null, $cols);
        $cols[] = 'consent_at';
        $vals[] = $consent ? date('Y-m-d H:i:s') : null;
        $cols[] = 'ip';
        $vals[] = client_ip();
        q('INSERT INTO digital_cards (' . implode(',', $cols) . ') VALUES (' . rtrim(str_repeat('?,', count($cols)), ',') . ')', $vals);
        $id = (int)db()->lastInsertId();
        self::generateQr($id);
        return $id;
    }

    public static function update(int $id, array $d, ?array $old = null): void
    {
        $sets = implode(', ', array_map(fn($c) => "{$c} = ?", self::FIELDS));
        q("UPDATE digital_cards SET {$sets} WHERE id = ?", [...array_map(fn($c) => $d[$c] ?? null, self::FIELDS), $id]);
        if ($old) {
            foreach (['photo', 'logo'] as $k) {
                if ($old[$k] && $old[$k] !== ($d[$k] ?? null)) Uploader::deletePublic($old[$k]);
            }
            if ($old['slug'] !== $d['slug']) self::deleteQr($old['qr_path']);
        }
        self::generateQr($id);
    }

    public static function delete(array $card): void
    {
        q('DELETE FROM digital_cards WHERE id = ?', [$card['id']]);
        foreach (['photo', 'logo'] as $k) Uploader::deletePublic($card[$k]);
        self::deleteQr($card['qr_path']);
    }

    /** Create the QR image for the card's public link and save its path. */
    public static function generateQr(int $id): string
    {
        $card = q('SELECT id, slug, qr_path FROM digital_cards WHERE id = ?', [$id])->fetch();
        $qr = QrCode::encode(abs_url('card/' . $card['slug']));
        // PNG needs the GD extension; without it an SVG is saved (same QR, vector format).
        $png = function_exists('imagecreatetruecolor');
        $rel = 'uploads/qr/' . $card['slug'] . ($png ? '.png' : '.svg');
        file_put_contents(PUBLIC_PATH . '/' . $rel, $png ? $qr->png(10) : $qr->svg());
        if ($card['qr_path'] && $card['qr_path'] !== $rel) self::deleteQr($card['qr_path']);
        if ($card['qr_path'] !== $rel) q('UPDATE digital_cards SET qr_path = ? WHERE id = ?', [$rel, $id]);
        return $rel;
    }

    private static function deleteQr(?string $rel): void
    {
        if ($rel && preg_match('#^uploads/qr/[a-z0-9-]+\.(png|svg)$#', $rel) && is_file(PUBLIC_PATH . '/' . $rel)) @unlink(PUBLIC_PATH . '/' . $rel);
    }

    public static function vcard(array $c): string
    {
        $esc = fn(?string $v): string => str_replace(["\\", ';', ',', "\r\n", "\n"], ["\\\\", '\;', '\,', '\n', '\n'], (string)$v);
        $parts = explode(' ', $c['full_name']);
        $last = count($parts) > 1 ? array_pop($parts) : '';
        $lines = [
            'BEGIN:VCARD', 'VERSION:3.0',
            'N:' . $esc($last) . ';' . $esc(implode(' ', $parts)) . ';;;',
            'FN:' . $esc($c['full_name']),
            'ORG:' . $esc($c['business_name']),
            'TITLE:' . $esc($c['designation']),
            'TEL;TYPE=CELL,VOICE:+91' . $c['mobile'],
        ];
        if ($c['whatsapp'] && $c['whatsapp'] !== $c['mobile']) $lines[] = 'TEL;TYPE=WHATSAPP:+91' . $c['whatsapp'];
        $lines[] = 'EMAIL;TYPE=INTERNET,WORK:' . $esc($c['email']);
        if ($c['website']) $lines[] = 'URL:' . $esc($c['website']);
        $lines[] = 'URL;TYPE=CARD:' . $esc(abs_url('card/' . $c['slug']));
        $lines[] = 'ADR;TYPE=WORK:;;' . $esc($c['address']) . ';' . $esc($c['city']) . ';' . $esc($c['state']) . ';' . $esc($c['pincode']) . ';India';
        if ($c['about']) $lines[] = 'NOTE:' . $esc($c['about']);
        if ($c['photo'] && is_file(PUBLIC_PATH . '/' . $c['photo']) && filesize(PUBLIC_PATH . '/' . $c['photo']) < 100 * 1024) {
            $type = str_ends_with($c['photo'], '.png') ? 'PNG' : 'JPEG';
            $lines[] = 'PHOTO;ENCODING=b;TYPE=' . $type . ':' . base64_encode((string)file_get_contents(PUBLIC_PATH . '/' . $c['photo']));
        }
        $lines[] = 'END:VCARD';
        return implode("\r\n", $lines) . "\r\n";
    }
}
