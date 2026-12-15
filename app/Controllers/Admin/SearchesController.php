<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

/** A6: Search activity — keyword, category, city, results count, date; top and no-result searches */
class SearchesController extends BaseController
{
    public function index(): void
    {
        $days = (int)($_GET['days'] ?? 30);
        if (!in_array($days, [7, 30, 90, 365], true)) $days = 30;
        $only = (string)($_GET['only'] ?? '');
        $where = 'created_at >= (NOW() - INTERVAL ' . $days . ' DAY)' . ($only === 'none' ? ' AND results_count = 0' : '');

        $total = (int)q("SELECT COUNT(*) FROM search_logs WHERE {$where}")->fetchColumn();
        $pager = paginate($total, 30, (int)($_GET['page'] ?? 1));
        $rows = q("SELECT * FROM search_logs WHERE {$where} ORDER BY id DESC LIMIT {$pager['per']} OFFSET {$pager['offset']}")->fetchAll();

        $label = "COALESCE(NULLIF(LOWER(keyword), ''), CONCAT('[', COALESCE(category_name, 'any category'), ' · ', COALESCE(city, 'any city'), ']'))";
        $top = q("SELECT {$label} AS term, COUNT(*) n, ROUND(AVG(results_count)) avg_results FROM search_logs
                  WHERE created_at >= (NOW() - INTERVAL {$days} DAY) GROUP BY term ORDER BY n DESC LIMIT 10")->fetchAll();
        $none = q("SELECT {$label} AS term, COUNT(*) n, MAX(created_at) last_at FROM search_logs
                   WHERE results_count = 0 AND created_at >= (NOW() - INTERVAL {$days} DAY) GROUP BY term ORDER BY n DESC LIMIT 10")->fetchAll();
        $summary = q("SELECT COUNT(*) total, SUM(results_count = 0) none FROM search_logs WHERE created_at >= (NOW() - INTERVAL {$days} DAY)")->fetch();

        $this->view('searches', [
            'title' => 'Search activity', 'nav' => 'searches', 'rows' => $rows, 'pager' => $pager,
            'top' => $top, 'none' => $none, 'summary' => $summary, 'days' => $days, 'only' => $only,
        ]);
    }

    public function export(): void
    {
        $rows = q('SELECT * FROM search_logs ORDER BY id DESC');
        $out = (function () use ($rows) {
            foreach ($rows as $r) yield [$r['keyword'], $r['category_name'], $r['city'], $r['results_count'], $r['created_at']];
        })();
        csv_download('search-activity-' . date('Y-m-d') . '.csv', ['Keyword', 'Category', 'City', 'Results', 'Date'], $out);
    }
}
