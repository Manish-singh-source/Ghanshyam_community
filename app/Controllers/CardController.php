<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Business;
use App\Models\Card;
use App\Models\Category;
use App\Services\Captcha;
use App\Services\Mailer;
use App\Services\Uploader;

/** Feature 1: Get Your First Business Digital Card */
class CardController
{
    public function create(): void
    {
        $this->form([], []);
    }

    public function store(): void
    {
        // The home page popup sends the form in the background and shows errors in place
        $ajax = ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch';
        if ($ajax && !hash_equals(csrf_token(), (string)($_POST['_csrf'] ?? ''))) {
            json_out(['ok' => false, 'errors' => ['form' => 'Your session expired. Please refresh the page and try again.']], 403);
        }
        csrf_check();
        $input = $_POST;
        $input['slug'] = $this->autoSlug((string)($input['full_name'] ?? ''));
        $errors = [];

        if (honeypot_tripped()) {
            if ($ajax) json_out(['ok' => true, 'redirect' => url('')]);
            redirect('');
        }
        if (!Captcha::check('card', $_POST['captcha'] ?? null)) $errors['captcha'] = 'The code did not match. Please type the new code shown.';

        [$data, $vErrors] = Card::validate($input, $_FILES);
        $errors = array_merge($vErrors, $errors);
        if (!$errors && rate_limited('card')) $errors['form'] = 'Too many cards were created from your connection. Please try again in an hour.';
        if ($errors) {
            if ($ajax) {
                // The browser still holds the chosen files and sends them again: drop this attempt's copies
                foreach (['photo', 'logo'] as $k) Uploader::deletePublic($data[$k] ?? null);
                json_out(['ok' => false, 'errors' => $errors], 422);
            }
            http_response_code(422);
            $this->form(array_merge($input, ['photo' => $data['photo'] ?? null, 'logo' => $data['logo'] ?? null]), $errors);
            return;
        }

        $id = Card::create($data);
        $_SESSION['my_cards'][] = $id;
        if ($ajax) json_out(['ok' => true, 'redirect' => url('card-created/' . $data['slug'])]);
        redirect('card-created/' . $data['slug']);
    }

    /** The public form has no Card link field: make a free, valid link from the name. */
    private function autoSlug(string $name): string
    {
        $base = trim(substr(slugify($name, 50), 0, 50), '-');
        if (strlen($base) < 3) $base = trim($base . '-card', '-');
        return Card::suggestSlug($base);
    }

    private function form(array $card, array $errors): void
    {
        render('cards/form', [
            'title'      => 'Create your digital business card',
            'card'       => $card,
            'errors'     => $errors,
            'categories' => Category::parents(),
        ]);
    }

    /** Success screen: card, link, copy, QR, WhatsApp share, two checkboxes. */
    public function success(string $slug): void
    {
        $card = Card::findBySlug($slug);
        if (!$card) not_found();
        if (!in_array((int)$card['id'], $_SESSION['my_cards'] ?? [], true)) redirect('card/' . $slug);
        $listing = Business::forCard((int)$card['id']);
        render('cards/success', ['title' => 'Your digital card is live', 'card' => $card, 'noindex' => true, 'listingNote' => $listing ? self::listingStatusText($listing['status']) : null]);
    }

    /** Saves a success-screen checkbox. Only the browser that created the card may change it. */
    public function saveChoice(): void
    {
        csrf_check();
        $card = Card::findBySlug((string)($_POST['slug'] ?? ''));
        if (!$card || !in_array((int)$card['id'], $_SESSION['my_cards'] ?? [], true)) json_out(['ok' => false], 403);
        $col = ['physical' => 'wants_physical_card', 'listing' => 'wants_listing'][$_POST['field'] ?? ''] ?? null;
        if (!$col) json_out(['ok' => false], 422);
        $value = !empty($_POST['value']) && $_POST['value'] !== '0' ? 1 : 0;
        q("UPDATE digital_cards SET {$col} = ? WHERE id = ?", [$value, $card['id']]);
        $message = $col === 'wants_listing' ? $this->listingRequest($card, (bool)$value) : null;
        json_out(['ok' => true, 'message' => $message]);
    }

    /**
     * "I want to list business details": ticking it sends the card's details to the admin review queue
     * as a Pending listing; once an admin approves it, the business appears in Search.
     * Unticking withdraws the request while it is still Pending.
     */
    private function listingRequest(array $card, bool $wants): string
    {
        $listing = Business::forCard((int)$card['id']);
        if ($wants) {
            if ($listing && $listing['status'] !== 'Rejected') return self::listingStatusText($listing['status']);
            $id = Business::createFromCard($card);
            Mailer::send(
                Mailer::office(),
                'Listing requested from a digital card: ' . $card['business_name'],
                "A business listing was requested from a digital card and is waiting for review.\n\nBusiness: {$card['business_name']}\nOwner: {$card['full_name']}\n"
                . 'Mobile: ' . format_mobile($card['mobile']) . "\nEmail: {$card['email']}\nCity: {$card['city']}\n\nReview it: " . abs_url('admin/listings/' . $id)
            );
            return self::listingStatusText('Pending');
        }
        if ($listing && $listing['status'] === 'Pending') {
            Business::delete((int)$listing['id']);
            return 'Listing request withdrawn.';
        }
        return $listing ? 'Choice saved. Your existing listing is unchanged — contact us to remove it.' : 'Choice saved.';
    }

    public static function listingStatusText(string $status): string
    {
        return [
            'Pending'   => 'Listing request sent. Our team will review it, and your business will appear in Search once approved.',
            'Live'      => 'Your business is approved and listed in Search.',
            'Suspended' => 'Your listing is currently paused. Please contact us.',
        ][$status] ?? 'Choice saved.';
    }

    public function slugCheck(): void
    {
        $slug = strtolower(trim((string)($_GET['slug'] ?? '')));
        $exceptId = isset($_GET['except']) && current_admin() ? (int)$_GET['except'] : null;
        if ($slug === '' || strlen($slug) < 3 || strlen($slug) > 60 || !preg_match(Card::SLUG_RE, $slug)) {
            json_out(['available' => false, 'message' => 'Use 3–60 lowercase letters, numbers and hyphens']);
        }
        $ok = Card::slugAvailable($slug, $exceptId);
        json_out([
            'available'  => $ok,
            'message'    => $ok ? 'This link is available' : 'This link is taken',
            'suggestion' => $ok ? null : Card::suggestSlug($slug, $exceptId),
        ]);
    }

    /** Public card page /card/<slug> */
    public function show(string $slug): void
    {
        $card = Card::findBySlug($slug);
        if (!$card || ($card['status'] !== 'Live' && !current_admin())) not_found();
        render('cards/show', [
            'title'     => $card['full_name'] . ' — ' . $card['business_name'],
            'meta_desc' => $card['designation'] . ' at ' . $card['business_name'] . ', ' . $card['city'] . '. ' . ($card['about'] ?: 'Digital business card.'),
            'og_image'  => $card['photo'] ?: $card['logo'],
            'canonical' => abs_url('card/' . $card['slug']),
            'card'      => $card,
        ]);
    }

    public function vcard(string $slug): void
    {
        $card = Card::findBySlug($slug);
        if (!$card || $card['status'] !== 'Live') not_found();
        header('Content-Type: text/vcard; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $card['slug'] . '.vcf"');
        echo Card::vcard($card);
    }

    public function qr(string $slug): void
    {
        $card = Card::findBySlug($slug);
        if (!$card || ($card['status'] !== 'Live' && !current_admin())) not_found();
        $path = $card['qr_path'] && is_file(PUBLIC_PATH . '/' . $card['qr_path']) ? $card['qr_path'] : Card::generateQr((int)$card['id']);
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        header('Content-Type: ' . ($ext === 'svg' ? 'image/svg+xml' : 'image/png'));
        header('Cache-Control: public, max-age=86400');
        if (!empty($_GET['download'])) header('Content-Disposition: attachment; filename="' . $card['slug'] . '-qr.' . $ext . '"');
        readfile(PUBLIC_PATH . '/' . $path);
    }
}
