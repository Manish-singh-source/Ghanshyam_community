<?php
declare(strict_types=1);

/* ---------- config / db ---------- */

function config(string $key, $default = null)
{
    $val = $GLOBALS['config'];
    foreach (explode('.', $key) as $part) {
        if (!is_array($val) || !array_key_exists($part, $val)) return $default;
        $val = $val[$part];
    }
    return $val;
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $c = config('db');
        $dsn = "mysql:host={$c['host']};port={$c['port']};dbname={$c['name']};charset={$c['charset']}";
        $pdo = new PDO($dsn, $c['user'], $c['pass'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

function q(string $sql, array $params = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}

/* ---------- URLs ---------- */

function base_path(): string
{
    static $b = null;
    if ($b === null) {
        // index.php lives in /public; the root .htaccess hides that folder from URLs.
        $b = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
        $b = (string)preg_replace('#/public$#', '', $b);
    }
    return $b;
}

function app_url(): string
{
    $u = (string)config('app_url', '');
    if ($u !== '') return rtrim($u, '/');
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    $host  = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return ($https ? 'https' : 'http') . '://' . $host . base_path();
}

function url(string $path = ''): string
{
    return base_path() . '/' . ltrim($path, '/');
}

function abs_url(string $path = ''): string
{
    return app_url() . '/' . ltrim($path, '/');
}

/** Short display form of an absolute URL, e.g. "technofra.com/card/rahul-sharma". */
function display_url(string $path): string
{
    return preg_replace('#^https?://(www\.)?#', '', abs_url($path));
}

function asset(string $path): string
{
    $file = PUBLIC_PATH . '/assets/' . ltrim($path, '/');
    $v = is_file($file) ? filemtime($file) : 1;
    return url('assets/' . ltrim($path, '/')) . '?v=' . $v;
}

/** Public URL for an uploaded file path stored in DB (e.g. "uploads/cards/x.jpg"). */
function upload_url(?string $path): string
{
    return $path ? url($path) : '';
}

function redirect(string $path): void
{
    $to = preg_match('#^https?://#', $path) ? $path : url($path);
    header('Location: ' . $to);
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/* ---------- output ---------- */

function e($v): string
{
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function render(string $view, array $vars = [], ?string $layout = 'layouts/site'): void
{
    extract($vars, EXTR_SKIP);
    ob_start();
    require APP . '/Views/' . $view . '.php';
    $content = ob_get_clean();
    if ($layout === null) {
        echo $content;
        return;
    }
    require APP . '/Views/' . $layout . '.php';
}

function partial(string $view, array $vars = []): void
{
    extract($vars, EXTR_SKIP);
    require APP . '/Views/' . $view . '.php';
}

function json_out($data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

function not_found(): void
{
    http_response_code(404);
    render('pages/404', ['title' => 'Page not found']);
    exit;
}

/* ---------- security ---------- */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $t = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    if (!is_string($t) || !hash_equals(csrf_token(), $t)) {
        http_response_code(403);
        exit('Your session expired. Please go back, refresh the page and try again.');
    }
}

function client_ip(): string
{
    return substr((string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
}

/** Returns true when this IP has exceeded the limit for $action (and records the hit otherwise). */
function rate_limited(string $action, ?int $max = null, ?int $window = null): bool
{
    $max    = $max ?? (int)config('rate_limit.max', 8);
    $window = $window ?? (int)config('rate_limit.window', 3600);
    $ip = client_ip();
    q('DELETE FROM rate_limits WHERE created_at < (NOW() - INTERVAL 1 DAY)');
    $n = (int)q(
        'SELECT COUNT(*) FROM rate_limits WHERE ip = ? AND action = ? AND created_at > (NOW() - INTERVAL ? SECOND)',
        [$ip, $action, $window]
    )->fetchColumn();
    if ($n >= $max) return true;
    q('INSERT INTO rate_limits (ip, action) VALUES (?, ?)', [$ip, $action]);
    return false;
}

/** Honeypot field: real users leave it empty. */
function honeypot_field(): string
{
    return '<div class="hp" aria-hidden="true"><label>Leave this empty<input type="text" name="company_site" tabindex="-1" autocomplete="off"></label></div>';
}

function honeypot_tripped(): bool
{
    return !empty($_POST['company_site']);
}

/* ---------- flash ---------- */

function flash(string $type, string $msg): void
{
    $_SESSION['flash'][] = ['type' => $type, 'msg' => $msg];
}

function flashes(): array
{
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

/* ---------- settings ---------- */

function setting(string $key, string $default = ''): string
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            foreach (q('SELECT skey, svalue FROM settings')->fetchAll() as $r) $cache[$r['skey']] = (string)$r['svalue'];
        } catch (Throwable $e) {
        }
    }
    if ($key === '__reset__') { $cache = null; return ''; }
    return array_key_exists($key, $cache) && $cache[$key] !== '' ? $cache[$key] : $default;
}

function set_setting(string $key, string $value): void
{
    q('INSERT INTO settings (skey, svalue) VALUES (?, ?) ON DUPLICATE KEY UPDATE svalue = VALUES(svalue)', [$key, $value]);
    setting('__reset__');
}

/* ---------- text helpers ---------- */

function slugify(string $s, int $max = 60): string
{
    $s = mb_strtolower(trim($s));
    $s = preg_replace('/[^a-z0-9]+/u', '-', $s);
    $s = trim((string)$s, '-');
    return substr($s, 0, $max) ?: 'item';
}

function unique_slug(string $table, string $base, ?int $exceptId = null): string
{
    $slug = $base;
    $i = 2;
    while (true) {
        $sql = "SELECT id FROM {$table} WHERE slug = ?" . ($exceptId ? ' AND id <> ?' : '');
        $params = $exceptId ? [$slug, $exceptId] : [$slug];
        if (!q($sql, $params)->fetch()) return $slug;
        $slug = $base . '-' . $i++;
    }
}

/** Strip +91 / 0 / spaces; returns 10 digits or the cleaned string. */
function normalize_mobile(string $m): string
{
    $d = preg_replace('/\D+/', '', $m);
    if (strlen($d) === 12 && str_starts_with($d, '91')) $d = substr($d, 2);
    if (strlen($d) === 11 && str_starts_with($d, '0')) $d = substr($d, 1);
    return $d;
}

function valid_mobile(string $m): bool
{
    return (bool)preg_match('/^[6-9]\d{9}$/', $m);
}

function format_mobile(?string $m): string
{
    if (!$m) return '';
    return '+91 ' . substr($m, 0, 5) . ' ' . substr($m, 5);
}

/** Adds https:// when missing; returns '' for empty, null when invalid. */
function normalize_url(string $u): ?string
{
    $u = trim($u);
    if ($u === '') return '';
    if (!preg_match('#^https?://#i', $u)) $u = 'https://' . $u;
    if (!filter_var($u, FILTER_VALIDATE_URL)) return null;
    $scheme = strtolower((string)parse_url($u, PHP_URL_SCHEME));
    return in_array($scheme, ['http', 'https'], true) ? $u : null;
}

function short_url(?string $u): string
{
    return $u ? rtrim(preg_replace('#^https?://(www\.)?#i', '', $u), '/') : '';
}

/** "a, b, c" or newline list → array of trimmed, unique, non-empty items. */
function parse_list(string $s): array
{
    $parts = preg_split('/[,\n]+/', $s);
    $out = [];
    foreach ($parts as $p) {
        $p = trim(preg_replace('/\s+/', ' ', $p));
        if ($p !== '' && !in_array($p, $out, true)) $out[] = mb_substr($p, 0, 80);
    }
    return $out;
}

function list_json(?string $json): array
{
    $a = $json ? json_decode($json, true) : [];
    return is_array($a) ? $a : [];
}

function initials(string $name): string
{
    $words = preg_split('/\s+/', trim($name));
    $i = '';
    foreach (array_slice($words, 0, 2) as $w) $i .= mb_strtoupper(mb_substr($w, 0, 1));
    return $i ?: '?';
}

function maps_directions_url(?string $mapsLink, string $address): string
{
    if ($mapsLink) return $mapsLink;
    return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($address);
}

function fmt_date(?string $dt, string $fmt = 'd M Y, h:i A'): string
{
    return $dt ? date($fmt, strtotime($dt)) : '';
}

/** Safe rich text for admin-edited pages: escaped, "## " headings, "- " bullets, paragraphs. */
function simple_format(string $text): string
{
    $html = '';
    $blocks = preg_split("/\R{2,}/", trim($text));
    foreach ($blocks as $b) {
        $lines = preg_split('/\R/', trim($b));
        if (preg_match('/^#{1,3}\s+/', $lines[0])) {
            $html .= '<h2>' . e(preg_replace('/^#{1,3}\s+/', '', $lines[0])) . '</h2>';
            array_shift($lines);
            if (!$lines) continue;
        }
        if (preg_match('/^[-*]\s+/', $lines[0])) {
            $html .= '<ul>';
            foreach ($lines as $l) $html .= '<li>' . e(preg_replace('/^[-*]\s+/', '', $l)) . '</li>';
            $html .= '</ul>';
        } else {
            $html .= '<p>' . implode('<br>', array_map('e', $lines)) . '</p>';
        }
    }
    return $html;
}

/* ---------- pagination ---------- */

function paginate(int $total, int $perPage, int $page): array
{
    $pages = max(1, (int)ceil($total / $perPage));
    $page  = min(max(1, $page), $pages);
    return ['total' => $total, 'per' => $perPage, 'page' => $page, 'pages' => $pages, 'offset' => ($page - 1) * $perPage];
}

function page_link(int $page): string
{
    $qs = $_GET;
    unset($qs['route']);
    $qs['page'] = $page;
    return '?' . http_build_query($qs);
}

/* ---------- admin auth ---------- */

function current_admin(): ?array
{
    static $admin = false;
    if ($admin === false) {
        $admin = null;
        if (!empty($_SESSION['admin_id'])) {
            $admin = q('SELECT id, name, email, role FROM admins WHERE id = ? AND active = 1', [$_SESSION['admin_id']])->fetch() ?: null;
        }
    }
    return $admin;
}

function require_admin(?string $role = null): array
{
    $a = current_admin();
    if (!$a) redirect('admin/login');
    if ($role === 'super' && $a['role'] !== 'super') {
        http_response_code(403);
        exit('Only a super admin can do this.');
    }
    return $a;
}

function admin_log(string $action, string $itemType, ?int $itemId, string $details = ''): void
{
    $a = current_admin();
    q(
        'INSERT INTO admin_logs (admin_id, admin_name, action, item_type, item_id, details) VALUES (?, ?, ?, ?, ?, ?)',
        [$a['id'] ?? null, $a['name'] ?? 'system', $action, $itemType, $itemId, mb_substr($details, 0, 500)]
    );
}

/* ---------- CSV ---------- */

function csv_download(string $filename, array $headers, iterable $rows): void
{
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows Hindi/₹ correctly
    fputcsv($out, $headers);
    foreach ($rows as $r) {
        // Neutralise spreadsheet formula injection.
        $r = array_map(fn($v) => is_string($v) && preg_match('/^[=+\-@]/', $v) ? "'" . $v : $v, $r);
        fputcsv($out, $r);
    }
    fclose($out);
    exit;
}
