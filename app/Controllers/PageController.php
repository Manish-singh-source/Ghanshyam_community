<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Services\Captcha;

/** Footer pages (Privacy Policy, Terms) and utility routes. */
class PageController
{
    public function privacy(): void
    {
        render('pages/text', ['title' => 'Privacy Policy', 'heading' => 'Privacy Policy', 'body' => setting('privacy_text')]);
    }

    public function terms(): void
    {
        render('pages/text', ['title' => 'Terms of Use', 'heading' => 'Terms of Use', 'body' => setting('terms_text')]);
    }

    public function captcha(string $form): void
    {
        Captcha::image($form);
    }

    public function sitemap(): void
    {
        header('Content-Type: application/xml; charset=utf-8');
        $urls = [['', null], ['get-card', null], ['list-business', null], ['directory', null], ['privacy-policy', null], ['terms', null]];
        foreach (q("SELECT slug, COALESCE(updated_at, created_at) m FROM digital_cards WHERE status = 'Live'")->fetchAll() as $r) $urls[] = ['card/' . $r['slug'], $r['m']];
        foreach (q("SELECT slug, COALESCE(updated_at, approved_at, created_at) m FROM businesses WHERE status = 'Live'")->fetchAll() as $r) $urls[] = ['business/' . $r['slug'], $r['m']];
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as [$path, $mod]) {
            echo '  <url><loc>' . e(abs_url($path)) . '</loc>' . ($mod ? '<lastmod>' . date('Y-m-d', strtotime($mod)) . '</lastmod>' : '') . "</url>\n";
        }
        echo '</urlset>';
    }

    public function robots(): void
    {
        header('Content-Type: text/plain');
        echo "User-agent: *\nDisallow: " . url('admin') . "\nDisallow: " . url('card-created') . "\nSitemap: " . abs_url('sitemap.xml') . "\n";
    }
}
