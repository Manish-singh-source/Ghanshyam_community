<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

/** Every admin controller requires a logged-in admin. */
abstract class BaseController
{
    protected array $admin;

    public function __construct()
    {
        $this->admin = require_admin();
        header('X-Robots-Tag: noindex, nofollow');
        header('Cache-Control: no-store');
    }

    protected function view(string $view, array $vars = []): void
    {
        $vars['admin'] = $this->admin;
        $vars['pendingCount'] = (int)q("SELECT COUNT(*) FROM businesses WHERE status = 'Pending'")->fetchColumn();
        render('admin/' . $view, $vars, 'layouts/admin');
    }

    protected function idOr404(string $id): int
    {
        if (!ctype_digit($id)) not_found();
        return (int)$id;
    }

    protected function back(string $fallback): void
    {
        $to = (string)($_POST['_back'] ?? '');
        // Only allow local admin paths
        if ($to !== '' && preg_match('#^admin(/[A-Za-z0-9/_\-]*)?(\?[A-Za-z0-9=&_%\-.+]*)?$#', $to)) redirect($to);
        redirect($fallback);
    }
}
