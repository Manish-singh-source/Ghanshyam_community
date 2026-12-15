<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Business;
use App\Models\Card;
use App\Models\Category;
use App\Services\Mailer;

/** A5: Business listings / Review queue — approve, reject with reason, edit, suspend, export */
class ListingsController extends BaseController
{
    private function filters(): array
    {
        $where = ['1=1'];
        $params = [];
        $status = (string)($_GET['status'] ?? '');
        if (in_array($status, Business::STATUSES, true)) {
            $where[] = 'b.status = ?';
            $params[] = $status;
        }
        $search = trim((string)($_GET['q'] ?? ''));
        if ($search !== '') {
            $like = '%' . $search . '%';
            $where[] = '(b.business_name LIKE ? OR b.owner_name LIKE ? OR b.email LIKE ? OR b.mobile LIKE ? OR b.city LIKE ?)';
            array_push($params, $like, $like, $like, $like, $like);
        }
        return ['FROM businesses b LEFT JOIN categories c ON c.id = b.category_id WHERE ' . implode(' AND ', $where), $params, $status, $search];
    }

    public function index(): void
    {
        [$from, $params, $status, $search] = $this->filters();
        $total = (int)q("SELECT COUNT(*) {$from}", $params)->fetchColumn();
        $pager = paginate($total, 20, (int)($_GET['page'] ?? 1));
        // Pending first, then newest
        $rows = q("SELECT b.*, c.name AS category_name {$from} ORDER BY b.status = 'Pending' DESC, b.submitted_at DESC LIMIT {$pager['per']} OFFSET {$pager['offset']}", $params)->fetchAll();
        $this->view('listings/index', [
            'title' => 'Business listings', 'nav' => 'listings', 'navStatus' => $status,
            'rows' => $rows, 'pager' => $pager, 'status' => $status, 'search' => $search, 'counts' => Business::counts(),
        ]);
    }

    /** Review queue: one pending listing at a time, oldest first, with prev/next. */
    /** Old Review queue address (still in sent emails): open the listing, or the Pending tab. */
    public function review(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        redirect($id ? 'admin/listings/' . $id : 'admin/listings?status=Pending');
    }

    public function show(string $id): void
    {
        $this->details($this->idOr404($id));
    }

    private function details(int $id): void
    {
        $ids = array_map('intval', q("SELECT id FROM businesses WHERE status = 'Pending' ORDER BY submitted_at, id")->fetchAll(\PDO::FETCH_COLUMN));
        $biz = $id ? Business::find($id) : null;
        if ($id && !$biz) not_found();
        $pos = $biz ? array_search((int)$biz['id'], $ids, true) : false;
        $this->view('listings/review', [
            'title'  => $biz ? $biz['business_name'] : 'Listing',
            'nav'    => 'listings',
            'biz'    => $biz,
            'photos' => $biz ? Business::photos((int)$biz['id']) : null,
            'hours'  => $biz ? Business::hoursSummary($biz['hours']) : [],
            'ids'    => $ids,
            'pos'    => $pos,
            'ownerCard' => $biz ? Card::forContact($biz['email'], $biz['mobile']) : null,
            'logs'   => $biz ? q("SELECT * FROM admin_logs WHERE item_type = 'listing' AND item_id = ? ORDER BY id DESC LIMIT 20", [$biz['id']])->fetchAll() : [],
        ]);
    }

    public function edit(string $id): void
    {
        $existing = Business::find($this->idOr404($id));
        if (!$existing) not_found();
        $photos = Business::photos((int)$existing['id']);
        $biz = $existing;
        $biz['services'] = implode(', ', list_json($existing['services']));
        $biz['hours'] = list_json($existing['hours']);
        $errors = [];
        $media = [];
        if (is_post()) {
            csrf_check();
            [$data, $media, $errors] = Business::validate($_POST, $_FILES, $existing, $photos, false);
            if (!$errors) {
                Business::update((int)$existing['id'], $data, $media, $photos);
                admin_log('edit', 'listing', (int)$existing['id'], $data['business_name']);
                flash('success', 'Listing updated.');
                redirect('admin/listings/' . $existing['id']);
            }
            $biz = array_merge($biz, $_POST);
            $biz['hours'] = list_json($data['hours']);
        }
        $this->view('listings/edit', [
            'title' => 'Edit listing', 'nav' => 'listings', 'biz' => $biz, 'existing' => $existing, 'photos' => $photos, 'media' => $media,
            'errors' => $errors, 'categories' => Category::parents(), 'subs' => Category::subsByParent(),
        ]);
    }

    public function approve(string $id): void
    {
        csrf_check();
        $biz = $this->load($id);
        q("UPDATE businesses SET status = 'Live', rejection_reason = NULL, resubmit_token = NULL, approved_by = ?, approved_at = NOW() WHERE id = ?", [$this->admin['id'], $biz['id']]);
        admin_log('approve', 'listing', (int)$biz['id'], $biz['business_name']);
        Mailer::send($biz['email'], 'Your business listing is live', "Hello {$biz['owner_name']},\n\nGood news — \"{$biz['business_name']}\" is now live in the Ghanshyam Enclave business directory:\n"
            . abs_url('business/' . $biz['slug']) . "\n\nThank you,\nTechnofra Community Team");
        flash('success', '“' . $biz['business_name'] . '” approved and now visible in Search.');
        $this->nextInQueue();
    }

    public function reject(string $id): void
    {
        csrf_check();
        $biz = $this->load($id);
        $reason = trim((string)($_POST['reason'] ?? ''));
        if ($reason === '') {
            flash('error', 'Please write a rejection reason so the owner knows what to fix.');
            redirect('admin/listings/' . $biz['id']);
        }
        $reason = mb_substr($reason, 0, 500);
        $token = bin2hex(random_bytes(20));
        q("UPDATE businesses SET status = 'Rejected', rejection_reason = ?, resubmit_token = ?, approved_by = NULL, approved_at = NULL WHERE id = ?", [$reason, $token, $biz['id']]);

        $notify = (array)($_POST['notify'] ?? ['email']);
        $link = abs_url('list-business?resubmit=' . $token);
        $sentVia = [];
        if (in_array('email', $notify, true)) {
            Mailer::send($biz['email'], 'Your business listing needs changes', "Hello {$biz['owner_name']},\n\nWe could not approve \"{$biz['business_name']}\" yet.\n\nReason: {$reason}\n\n"
                . "You can correct the details and submit again here:\n{$link}\n\nThank you,\nTechnofra Community Team");
            $sentVia[] = 'email';
        }
        if (in_array('sms', $notify, true)) {
            Mailer::sms($biz['mobile'], "Your listing \"{$biz['business_name']}\" was not approved: {$reason}. Correct and resubmit: {$link}");
            $sentVia[] = 'SMS';
        }
        admin_log('reject', 'listing', (int)$biz['id'], $biz['business_name'] . ' — ' . $reason . ($sentVia ? ' (notified by ' . implode(' + ', $sentVia) . ')' : ''));
        flash('success', '“' . $biz['business_name'] . '” rejected' . ($sentVia ? ' and the owner was notified by ' . implode(' and ', $sentVia) : '') . '.');
        $this->nextInQueue();
    }

    public function suspend(string $id): void
    {
        csrf_check();
        $biz = $this->load($id);
        q("UPDATE businesses SET status = 'Suspended' WHERE id = ?", [$biz['id']]);
        admin_log('suspend', 'listing', (int)$biz['id'], $biz['business_name']);
        flash('success', '“' . $biz['business_name'] . '” suspended and hidden from Search.');
        $this->back('admin/listings/' . $biz['id']);
    }

    public function reactivate(string $id): void
    {
        csrf_check();
        $biz = $this->load($id);
        q("UPDATE businesses SET status = 'Live', approved_by = COALESCE(approved_by, ?), approved_at = COALESCE(approved_at, NOW()) WHERE id = ?", [$this->admin['id'], $biz['id']]);
        admin_log('reactivate', 'listing', (int)$biz['id'], $biz['business_name']);
        flash('success', '“' . $biz['business_name'] . '” is live again.');
        $this->back('admin/listings/' . $biz['id']);
    }

    public function delete(string $id): void
    {
        csrf_check();
        $biz = $this->load($id);
        Business::delete((int)$biz['id']);
        admin_log('delete', 'listing', (int)$biz['id'], $biz['business_name']);
        flash('success', 'Listing deleted.');
        redirect('admin/listings');
    }

    /** Proof documents are private: served only through this admin route. */
    public function proof(string $id): void
    {
        $p = q("SELECT * FROM business_photos WHERE id = ? AND type = 'proof'", [$this->idOr404($id)])->fetch();
        if (!$p || !preg_match(\App\Services\Uploader::PROOF_PATH_RE, $p['file_path'])) not_found();
        $file = STORAGE . '/proofs/' . $p['file_path'];
        if (!is_file($file)) not_found();
        $ext = pathinfo($file, PATHINFO_EXTENSION);
        header('Content-Type: ' . ['pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'png' => 'image/png'][$ext]);
        header('Content-Disposition: inline; filename="proof-' . $p['business_id'] . '.' . $ext . '"');
        header('Content-Length: ' . filesize($file));
        readfile($file);
    }

    public function export(): void
    {
        [$from, $params] = $this->filters();
        $rows = q("SELECT b.*, c.name AS category_name {$from} ORDER BY b.id DESC", $params);
        $out = (function () use ($rows) {
            foreach ($rows as $b) {
                yield [
                    $b['id'], $b['business_name'], $b['owner_name'], $b['category_name'], $b['year_started'], format_mobile($b['mobile']),
                    format_mobile($b['whatsapp']), $b['email'], $b['website'], $b['address'], $b['city'], $b['state'], $b['pincode'],
                    implode(', ', list_json($b['services'])), $b['gst_number'], $b['status'], $b['rejection_reason'], $b['submitted_at'], $b['approved_at'],
                    $b['status'] === 'Live' ? abs_url('business/' . $b['slug']) : '',
                ];
            }
        })();
        csv_download('business-listings-' . date('Y-m-d') . '.csv', [
            'ID', 'Business', 'Owner', 'Category', 'Year started', 'Mobile', 'WhatsApp', 'Email', 'Website', 'Address', 'City', 'State', 'Pincode',
            'Services', 'GST', 'Status', 'Rejection reason', 'Submitted', 'Approved', 'Public link',
        ], $out);
    }

    private function load(string $id): array
    {
        $biz = Business::find($this->idOr404($id));
        if (!$biz) not_found();
        return $biz;
    }

    private function nextInQueue(): void
    {
        $next = q("SELECT id FROM businesses WHERE status = 'Pending' ORDER BY submitted_at, id LIMIT 1")->fetchColumn();
        redirect($next ? 'admin/listings/' . $next : 'admin/listings?status=Pending');
    }
}
