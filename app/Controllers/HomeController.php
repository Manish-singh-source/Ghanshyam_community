<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Category;

class HomeController
{
    public function index(): void
    {
        render('home/index', [
            'title'     => setting('site_name', 'Ghanshyam Enclave') . ' — ' . setting('hero_eyebrow', 'Commercial Community Society'),
            'meta_desc' => 'Create your free digital business card, list your business and search the Ghanshyam Enclave business community.',
            'page'      => 'home',
            'categories' => Category::parents(), // for the Get Card popup
        ]);
    }
}
