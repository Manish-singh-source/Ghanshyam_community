<?php
declare(strict_types=1);

namespace App\Models;

class SearchLog
{
    public static function record(string $keyword, ?array $category, string $city, int $results): void
    {
        q(
            'INSERT INTO search_logs (keyword, category_id, category_name, city, results_count, ip) VALUES (?, ?, ?, ?, ?, ?)',
            [mb_substr($keyword, 0, 150) ?: null, $category['id'] ?? null, $category['name'] ?? null, $city ?: null, $results, client_ip()]
        );
    }
}
