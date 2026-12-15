<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Card;
use App\Models\Category;

/** A3: Digital cards — search, view, edit, suspend, delete, export CSV */
class CardsController extends BaseController
{
    private function filters(): array
    {
        $where = ['1=1'];
        $params = [];
        $search = trim((string)($_GET['q'] ?? ''));
        if ($search !== '') {
            $like = '%' . $search . '%';
            $where[] = '(c.full_name LIKE ? OR c.business_name LIKE ? OR c.email LIKE ? OR c.mobile LIKE ? OR c.slug LIKE ? OR c.city LIKE ?)';
            array_push($params, $like, $like, $like, $like, $like, $like);
        }
        $status = (string)($_GET['status'] ?? '');
        if (in_array($status, ['Live', 'Suspended'], true)) {
            $where[] = 'c.status = ?';
            $params[] = $status;
        }
        // Checkbox requests (was its own page): physical card / list business / still to follow up
        $request = (string)($_GET['request'] ?? '');
        if ($request === 'open') $where[] = '(c.wants_physical_card = 1 OR c.wants_listing = 1) AND c.followed_up = 0';
        elseif ($request === 'physical') $where[] = 'c.wants_physical_card = 1';
        elseif ($request === 'listing') $where[] = 'c.wants_listing = 1';
        else $request = '';
        return ['FROM digital_cards c LEFT JOIN categories cat ON cat.id = c.category_id WHERE ' . implode(' AND ', $where), $params, $search, $status, $request];
    }

    public function index(): void
    {
        [$from, $params, $search, $status, $request] = $this->filters();
        $total = (int)q("SELECT COUNT(*) {$from}", $params)->fetchColumn();
        $pager = paginate($total, 20, (int)($_GET['page'] ?? 1));
        $rows = q("SELECT c.*, cat.name AS category_name {$from} ORDER BY c.id DESC LIMIT {$pager['per']} OFFSET {$pager['offset']}", $params)->fetchAll();
        $listings = \App\Models\Business::forCards(array_column($rows, 'id'));
        $this->view('cards/index', ['title' => 'Digital cards', 'nav' => 'cards', 'rows' => $rows, 'pager' => $pager, 'search' => $search, 'status' => $status, 'request' => $request, 'listings' => $listings]);
    }

    public function show(string $id): void
    {
        $card = Card::find($this->idOr404($id));
        if (!$card) not_found();
        $logs = q("SELECT * FROM admin_logs WHERE item_type = 'card' AND item_id = ? ORDER BY id DESC LIMIT 20", [$card['id']])->fetchAll();
        $listing = \App\Models\Business::forCard((int)$card['id']);
        $this->view('cards/show', ['title' => $card['full_name'], 'nav' => 'cards', 'card' => $card, 'logs' => $logs, 'listing' => $listing]);
    }

    public function form(?string $id = null): void
    {
        $existing = null;
        if ($id !== null) {
            $existing = Card::find($this->idOr404($id));
            if (!$existing) not_found();
        }
        $card = $existing ?? [];
        if ($existing) $card['services'] = implode(', ', list_json($existing['services']));
        $errors = [];

        if (is_post()) {
            csrf_check();
            [$data, $errors] = Card::validate($_POST, $_FILES, $existing, false);
            if (!$errors) {
                if ($existing) {
                    Card::update((int)$existing['id'], $data, $existing);
                    admin_log('edit', 'card', (int)$existing['id'], $data['full_name'] . ' (' . $data['slug'] . ')');
                    flash('success', 'Card updated.');
                    redirect('admin/cards/' . $existing['id']);
                }
                $newId = Card::create($data, false);
                admin_log('create', 'card', $newId, $data['full_name'] . ' (' . $data['slug'] . ')');
                flash('success', 'Card created.');
                redirect('admin/cards/' . $newId);
            }
            $card = array_merge($card, $_POST, ['photo' => $data['photo'] ?? null, 'logo' => $data['logo'] ?? null]);
        }

        $this->view('cards/form', [
            'title'      => $existing ? 'Edit card' : 'Create digital card',
            'nav'        => 'cards',
            'card'       => $card,
            'existing'   => $existing,
            'errors'     => $errors,
            'categories' => Category::parents(),
        ]);
    }

    public function status(string $id): void
    {
        csrf_check();
        $card = Card::find($this->idOr404($id));
        if (!$card) not_found();
        $new = $card['status'] === 'Live' ? 'Suspended' : 'Live';
        q('UPDATE digital_cards SET status = ? WHERE id = ?', [$new, $card['id']]);
        admin_log($new === 'Live' ? 'activate' : 'suspend', 'card', (int)$card['id'], $card['full_name'] . ' (' . $card['slug'] . ')');
        flash('success', $new === 'Live' ? 'Card is live again.' : 'Card suspended. Its public page is now hidden.');
        $this->back('admin/cards/' . $card['id']);
    }

    public function delete(string $id): void
    {
        csrf_check();
        $card = Card::find($this->idOr404($id));
        if (!$card) not_found();
        Card::delete($card);
        admin_log('delete', 'card', (int)$card['id'], $card['full_name'] . ' (' . $card['slug'] . ')');
        flash('success', 'Card deleted.');
        redirect('admin/cards');
    }

    public function export(): void
    {
        [$from, $params] = $this->filters();
        $rows = q("SELECT c.*, cat.name AS category_name {$from} ORDER BY c.id DESC", $params);
        $out = (function () use ($rows) {
            foreach ($rows as $c) {
                yield [
                    $c['id'], $c['full_name'], $c['designation'], $c['business_name'], $c['category_name'], format_mobile($c['mobile']),
                    format_mobile($c['whatsapp']), $c['email'], $c['website'], $c['address'], $c['city'], $c['state'], $c['pincode'],
                    implode(', ', list_json($c['services'])), $c['about'], abs_url('card/' . $c['slug']), $c['status'],
                    $c['wants_physical_card'] ? 'Yes' : 'No', $c['wants_listing'] ? 'Yes' : 'No', $c['followed_up'] ? 'Yes' : 'No', $c['created_at'],
                ];
            }
        })();
        csv_download('digital-cards-' . date('Y-m-d') . '.csv', [
            'ID', 'Name', 'Designation', 'Business', 'Category', 'Mobile', 'WhatsApp', 'Email', 'Website', 'Address', 'City', 'State', 'Pincode',
            'Services', 'About', 'Card link', 'Status', 'Physical card', 'List business', 'Followed up', 'Created',
        ], $out);
    }
}
