<?php
declare(strict_types=1);

namespace App\Models;

class Category
{
    /** Active top-level categories. */
    public static function parents(bool $activeOnly = true): array
    {
        return q('SELECT * FROM categories WHERE parent_id IS NULL' . ($activeOnly ? ' AND active = 1' : '') . ' ORDER BY sort_order, name')->fetchAll();
    }

    /** [parent_id => [sub categories]] */
    public static function subsByParent(bool $activeOnly = true): array
    {
        $out = [];
        $rows = q('SELECT * FROM categories WHERE parent_id IS NOT NULL' . ($activeOnly ? ' AND active = 1' : '') . ' ORDER BY sort_order, name')->fetchAll();
        foreach ($rows as $r) $out[(int)$r['parent_id']][] = $r;
        return $out;
    }

    public static function find(?int $id): ?array
    {
        if (!$id) return null;
        return q('SELECT * FROM categories WHERE id = ?', [$id])->fetch() ?: null;
    }

    public static function isActiveParent(int $id): bool
    {
        return (bool)q('SELECT id FROM categories WHERE id = ? AND parent_id IS NULL AND active = 1', [$id])->fetch();
    }

    public static function isActiveChildOf(int $id, int $parentId): bool
    {
        return (bool)q('SELECT id FROM categories WHERE id = ? AND parent_id = ? AND active = 1', [$id, $parentId])->fetch();
    }

    public static function allWithCounts(): array
    {
        return q(
            'SELECT c.*, p.name AS parent_name,
                (SELECT COUNT(*) FROM businesses b WHERE b.category_id = c.id OR b.subcategory_id = c.id) AS biz_count,
                (SELECT COUNT(*) FROM digital_cards d WHERE d.category_id = c.id) AS card_count
             FROM categories c LEFT JOIN categories p ON p.id = c.parent_id
             ORDER BY COALESCE(p.sort_order, c.sort_order), COALESCE(p.name, c.name), c.parent_id IS NOT NULL, c.sort_order, c.name'
        )->fetchAll();
    }
}
