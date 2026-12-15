<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Models\Business;

/** A2: Dashboard — only what needs attention: pending reviews, live listings, cards, open requests */
class DashboardController extends BaseController
{
    public function index(): void
    {
        $one = fn(string $sql) => (int)q($sql)->fetchColumn();
        $counts = Business::counts();
        $stats = [
            'pending'       => $counts['Pending'],
            'live'          => $counts['Live'],
            'cards'         => $one('SELECT COUNT(*) FROM digital_cards'),
            'requests_open' => $one('SELECT COUNT(*) FROM digital_cards WHERE (wants_physical_card = 1 OR wants_listing = 1) AND followed_up = 0'),
        ];
        $this->view('dashboard', [
            'title'   => 'Dashboard',
            'nav'     => 'dashboard',
            'stats'   => $stats,
            'pending' => q("SELECT id, business_name, city, submitted_at FROM businesses WHERE status = 'Pending' ORDER BY submitted_at LIMIT 5")->fetchAll(),
            'cards'   => q('SELECT id, full_name, business_name, wants_physical_card, created_at FROM digital_cards ORDER BY id DESC LIMIT 5')->fetchAll(),
        ]);
    }
}
