<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

/** Audit trail: every approve, reject, edit and delete with the admin's name and time. */
class ActivityController extends BaseController
{
    public function index(): void
    {
        $total = (int)q('SELECT COUNT(*) FROM admin_logs')->fetchColumn();
        $pager = paginate($total, 40, (int)($_GET['page'] ?? 1));
        $rows = q("SELECT * FROM admin_logs ORDER BY id DESC LIMIT {$pager['per']} OFFSET {$pager['offset']}")->fetchAll();
        $this->view('activity', ['title' => 'Activity log', 'nav' => 'activity', 'rows' => $rows, 'pager' => $pager]);
    }
}
