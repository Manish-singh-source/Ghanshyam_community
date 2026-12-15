<?php
declare(strict_types=1);

namespace App\Services;

/**
 * Image captcha (GD) — no third-party service. One code per form, stored in the session.
 */
class Captcha
{
    private const CHARS = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    public const FORMS = ['card', 'listing'];

    public static function image(string $form): void
    {
        if (!in_array($form, self::FORMS, true)) {
            http_response_code(404);
            exit;
        }
        $code = '';
        for ($i = 0; $i < 5; $i++) $code .= self::CHARS[random_int(0, strlen(self::CHARS) - 1)];
        $_SESSION['captcha'][$form] = $code;

        $w = 150; $h = 46;
        if (!function_exists('imagecreatetruecolor')) {
            self::svg($code, $w, $h);
            return;
        }
        $img = imagecreatetruecolor($w, $h);
        $bg = imagecolorallocate($img, 238, 245, 252);
        imagefilledrectangle($img, 0, 0, $w, $h, $bg);
        for ($i = 0; $i < 6; $i++) {
            $c = imagecolorallocate($img, random_int(140, 200), random_int(170, 220), random_int(200, 240));
            imageline($img, random_int(0, $w), random_int(0, $h), random_int(0, $w), random_int(0, $h), $c);
        }
        for ($i = 0; $i < 120; $i++) {
            $c = imagecolorallocate($img, random_int(150, 220), random_int(170, 230), random_int(200, 250));
            imagesetpixel($img, random_int(0, $w), random_int(0, $h), $c);
        }
        $x = 14;
        foreach (str_split($code) as $ch) {
            $c = imagecolorallocate($img, random_int(5, 40), random_int(30, 70), random_int(100, 150));
            // Built-in font 5, drawn twice offset for weight; random vertical jitter
            $y = random_int(8, 20);
            $tmp = imagecreatetruecolor(12, 16);
            imagefill($tmp, 0, 0, $bg);
            imagecolortransparent($tmp, $bg);
            imagestring($tmp, 5, 1, 0, $ch, $c);
            imagecopyresized($img, $tmp, $x, $y - 6, 0, 0, 22, 28, 12, 16);
            imagedestroy($tmp);
            $x += 25;
        }
        header('Content-Type: image/png');
        header('Cache-Control: no-store, no-cache, must-revalidate');
        imagepng($img);
        imagedestroy($img);
        exit;
    }

    /** Fallback when the GD extension is not enabled: an SVG with jittered, rotated letters and noise. */
    private static function svg(string $code, int $w, int $h): void
    {
        $out = '<svg xmlns="http://www.w3.org/2000/svg" width="' . $w . '" height="' . $h . '" viewBox="0 0 ' . $w . ' ' . $h . '">'
            . '<rect width="100%" height="100%" fill="#eef5fc"/>';
        for ($i = 0; $i < 7; $i++) {
            $out .= '<line x1="' . random_int(0, $w) . '" y1="' . random_int(0, $h) . '" x2="' . random_int(0, $w) . '" y2="' . random_int(0, $h)
                . '" stroke="rgb(' . random_int(120, 190) . ',' . random_int(150, 210) . ',' . random_int(200, 240) . ')" stroke-width="' . random_int(1, 2) . '"/>';
        }
        foreach (str_split($code) as $i => $ch) {
            $x = 16 + $i * 26 + random_int(-3, 3);
            $y = 32 + random_int(-5, 5);
            $out .= '<text x="' . $x . '" y="' . $y . '" transform="rotate(' . random_int(-22, 22) . ' ' . $x . ' ' . $y . ')" font-family="Verdana,Arial,sans-serif" font-size="' . random_int(22, 27)
                . '" font-weight="700" fill="rgb(' . random_int(5, 40) . ',' . random_int(30, 70) . ',' . random_int(100, 150) . ')">' . $ch . '</text>';
        }
        for ($i = 0; $i < 40; $i++) {
            $out .= '<circle cx="' . random_int(0, $w) . '" cy="' . random_int(0, $h) . '" r="1" fill="#9fb6d6"/>';
        }
        header('Content-Type: image/svg+xml');
        header('Cache-Control: no-store, no-cache, must-revalidate');
        echo $out . '</svg>';
        exit;
    }

    /** One-time check: the code is cleared whether it matches or not. */
    public static function check(string $form, ?string $input): bool
    {
        $expected = $_SESSION['captcha'][$form] ?? null;
        unset($_SESSION['captcha'][$form]);
        return $expected !== null && is_string($input) && hash_equals($expected, strtoupper(trim($input)));
    }
}
