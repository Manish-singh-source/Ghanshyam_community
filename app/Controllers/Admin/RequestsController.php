<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

/** A4: Mark a card's checkbox request (Physical card / list business) as followed up. Listed on the Digital cards page. */
class RequestsController extends BaseController
{
    public function follow(string $id): void
    {
        csrf_check();
        $card = q('SELECT id, full_name, followed_up FROM digital_cards WHERE id = ?', [$this->idOr404($id)])->fetch();
        if (!$card) not_found();
        $new = $card['followed_up'] ? 0 : 1;
        q('UPDATE digital_cards SET followed_up = ?, followed_up_at = ' . ($new ? 'NOW()' : 'NULL') . ' WHERE id = ?', [$new, $card['id']]);
        admin_log($new ? 'followed_up' : 'reopen_request', 'card', (int)$card['id'], $card['full_name']);
        flash('success', $new ? 'Marked as followed up.' : 'Marked as not followed up.');
        $this->back('admin/cards');
    }
}
