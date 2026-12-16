<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Business;
use App\Models\Card;
use App\Models\Category;
use App\Services\Captcha;
use App\Services\Mailer;

/** Feature 2: List Your Business (+ public business details page for Feature 3) */
class BusinessController
{
    public function create(): void
    {
        $token = (string)($_GET['resubmit'] ?? '');
        if ($token !== '') {
            $biz = Business::findByToken($token);
            if (!$biz) {
                flash('error', 'This resubmission link is no longer valid. Please fill the form again.');
                redirect('list-business');
            }
            $photos = Business::photos((int)$biz['id']);
            $biz['services'] = implode(', ', list_json($biz['services']));
            $biz['hours'] = list_json($biz['hours']);
            $this->form($biz, [], $photos, $token);
            return;
        }
        $this->form([], [], null, '', [], isset($_GET['embed'])); // ?embed=1: inside the home page popup
    }

    public function store(): void
    {
        csrf_check();
        // Sent from the home page popup (an iframe): errors stay in the popup, success opens full page
        $embed = !empty($_POST['embed']);
        if (honeypot_tripped()) {
            if ($embed) $this->leaveFrame(url(''));
            redirect('');
        }

        $token = (string)($_POST['resubmit_token'] ?? '');
        $existing = $token !== '' ? Business::findByToken($token) : null;
        if ($token !== '' && !$existing) {
            flash('error', 'This resubmission link is no longer valid. Please fill the form again.');
            redirect('list-business');
        }
        $oldPhotos = $existing ? Business::photos((int)$existing['id']) : ['logo' => null, 'cover' => null, 'gallery' => [], 'proof' => null];

        $errors = [];
        if (!Captcha::check('listing', $_POST['captcha'] ?? null)) $errors['captcha'] = 'The code did not match. Please type the new code shown.';

        [$data, $media, $vErrors] = Business::validate($_POST, $_FILES, $existing, $oldPhotos);
        $errors = array_merge($vErrors, $errors);
        if (!$errors && rate_limited('listing')) $errors['form'] = 'Too many listings were submitted from your connection. Please try again in an hour.';
        if ($errors) {
            http_response_code(422);
            $input = $_POST;
            $input['hours'] = list_json($data['hours']);
            $this->form($input, $errors, $oldPhotos, $token, $media, $embed);
            return;
        }

        if ($existing) {
            Business::update((int)$existing['id'], $data, $media, $oldPhotos, 'Pending');
            $id = (int)$existing['id'];
        } else {
            $id = Business::create($data, $media);
        }

        Mailer::send(
            Mailer::office(),
            ($existing ? 'Listing resubmitted: ' : 'New business listing: ') . $data['business_name'],
            "A business listing is waiting for review.\n\nBusiness: {$data['business_name']}\nOwner: {$data['owner_name']}\n"
            . "Mobile: " . format_mobile($data['mobile']) . "\nEmail: {$data['email']}\nCity: {$data['city']}\n\nReview it: " . abs_url('admin/listings/' . $id)
        );
        $_SESSION['listing_done'] = true;
        if ($embed) $this->leaveFrame(url('list-business/thanks'));
        redirect('list-business/thanks');
    }

    /** Inside the popup iframe: open $to in the whole browser window instead of the frame. */
    private function leaveFrame(string $to): void
    {
        $js = json_encode($to, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
        echo '<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="robots" content="noindex">'
            . '<script>(window.top || window).location.href = ' . $js . ';</script></head>'
            . '<body><p><a href="' . e($to) . '" target="_top">Continue</a></p></body></html>';
        exit;
    }

    private function form(array $biz, array $errors, ?array $photos, string $token, array $media = [], bool $embed = false): void
    {
        render('businesses/form', [
            'title'      => 'List your business',
            'biz'        => $biz,
            'errors'     => $errors,
            'photos'     => $photos ?? ['logo' => null, 'cover' => null, 'gallery' => [], 'proof' => null],
            'media'      => $media,
            'token'      => $token,
            'categories' => Category::parents(),
            'subs'       => Category::subsByParent(),
            'embed'      => $embed,
        ], $embed ? 'layouts/embed' : 'layouts/site');
    }

    public function thanks(): void
    {
        if (empty($_SESSION['listing_done'])) redirect('list-business');
        render('businesses/thanks', ['title' => 'Thank you, your listing is under review', 'noindex' => true]);
    }

    /** /business/<slug> — Live listings only (admins can preview any status). */
    public function show(string $slug): void
    {
        $biz = Business::findBySlug($slug);
        if (!$biz || ($biz['status'] !== 'Live' && !current_admin())) not_found();
        $photos = Business::photos((int)$biz['id']);
        render('businesses/show', [
            'page'      => 'business', // body class page-business (backdrop style in app.css)
            'title'     => $biz['business_name'] . ' — ' . ($biz['category_name'] ?? 'Business') . ' in ' . $biz['city'],
            'meta_desc' => mb_substr($biz['about'], 0, 155),
            'og_image'  => $photos['cover']['file_path'] ?? ($photos['logo']['file_path'] ?? null),
            'canonical' => abs_url('business/' . $biz['slug']),
            'biz'       => $biz,
            'photos'    => $photos,
            'hours'     => Business::hoursSummary($biz['hours']),
            'ownerCard' => Card::forContact($biz['email'], $biz['mobile']),
        ]);
    }
}
