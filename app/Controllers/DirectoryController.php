<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Business;
use App\Models\Category;
use App\Models\SearchLog;

/** Feature 3: Search Business List (/directory) */
class DirectoryController
{
    public function index(): void
    {
        $keyword = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 100);
        $catId = (int)($_GET['category'] ?? 0) ?: null;
        $city = mb_substr(trim((string)($_GET['city'] ?? '')), 0, 80);
        $page = max(1, (int)($_GET['page'] ?? 1));
        $category = Category::find($catId);
        if (!$category) $catId = null;

        $result = Business::search($keyword, $catId, $city, $page, (int)config('per_page', 12));

        // Log each search (form submit), not every page turn.
        $searched = isset($_GET['q']) || $catId || $city !== '';
        if ($searched && $page === 1) SearchLog::record($keyword, $category, $city, $result['total']);

        render('directory/index', [
            'page'       => 'directory', // body class page-directory (backdrop style in app.css)
            'title'      => 'Search businesses',
            'meta_desc'  => 'Find and connect with businesses in the Ghanshyam Enclave community.',
            'keyword'    => $keyword,
            'catId'      => $catId,
            'city'       => $city,
            'categories' => Category::parents(),
            'subs'       => Category::subsByParent(),
            'cities'     => Business::liveCities(),
            'rows'       => $result['rows'],
            'total'      => $result['total'],
            'pager'      => $result['pager'],
            'logos'      => Business::logos(array_column($result['rows'], 'id')),
            'searched'   => $searched,
        ]);
    }
}
