<?php
declare(strict_types=1);

use App\Controllers\HomeController;
use App\Controllers\CardController;
use App\Controllers\BusinessController;
use App\Controllers\DirectoryController;
use App\Controllers\PageController;
use App\Controllers\Admin\AuthController;
use App\Controllers\Admin\DashboardController;
use App\Controllers\Admin\CardsController;
use App\Controllers\Admin\RequestsController;
use App\Controllers\Admin\ListingsController;
use App\Controllers\Admin\SearchesController;
use App\Controllers\Admin\SettingsController;
use App\Controllers\Admin\ActivityController;

/** @var App\Core\Router $router */

/* ---------------- Public site ---------------- */
$router->get('/', [HomeController::class, 'index']);

// Feature 1: digital card
$router->get('/get-card', [CardController::class, 'create']);
$router->post('/get-card', [CardController::class, 'store']);
$router->get('/card-created/{slug}', [CardController::class, 'success']);
$router->post('/api/card-choice', [CardController::class, 'saveChoice']);
$router->get('/api/slug-check', [CardController::class, 'slugCheck']);
$router->get('/card/{slug}', [CardController::class, 'show']);
$router->get('/card/{slug}/vcard', [CardController::class, 'vcard']);
$router->get('/card/{slug}/qr', [CardController::class, 'qr']);

// Feature 2: list business
$router->get('/list-business', [BusinessController::class, 'create']);
$router->post('/list-business', [BusinessController::class, 'store']);
$router->get('/list-business/thanks', [BusinessController::class, 'thanks']);

// Feature 3: search
$router->get('/directory', [DirectoryController::class, 'index']);
$router->get('/business/{slug}', [BusinessController::class, 'show']);

// Footer pages and utilities
$router->get('/privacy-policy', [PageController::class, 'privacy']);
$router->get('/terms', [PageController::class, 'terms']);
$router->get('/captcha/{form}', [PageController::class, 'captcha']);
$router->get('/sitemap.xml', [PageController::class, 'sitemap']);
$router->get('/robots.txt', [PageController::class, 'robots']);

/* ---------------- Admin panel (/admin) ---------------- */
$router->any('/admin/login', [AuthController::class, 'login']);
$router->post('/admin/logout', [AuthController::class, 'logout']);
$router->any('/admin/forgot-password', [AuthController::class, 'forgot']);
$router->any('/admin/reset-password', [AuthController::class, 'reset']);

$router->get('/admin', [DashboardController::class, 'index']);

// A3 Digital cards
$router->get('/admin/cards', [CardsController::class, 'index']);
$router->get('/admin/cards/export', [CardsController::class, 'export']);
$router->any('/admin/cards/new', [CardsController::class, 'form']);
$router->get('/admin/cards/{id}', [CardsController::class, 'show']);
$router->any('/admin/cards/{id}/edit', [CardsController::class, 'form']);
$router->post('/admin/cards/{id}/status', [CardsController::class, 'status']);
$router->post('/admin/cards/{id}/delete', [CardsController::class, 'delete']);

// A4 Follow-up on card checkbox requests (shown on the Digital cards page)
$router->post('/admin/requests/{id}/follow', [RequestsController::class, 'follow']);

// A5 Business listings / review queue
$router->get('/admin/review', [ListingsController::class, 'review']);
$router->get('/admin/listings', [ListingsController::class, 'index']);
$router->get('/admin/listings/export', [ListingsController::class, 'export']);
$router->get('/admin/listings/{id}', [ListingsController::class, 'show']);
$router->any('/admin/listings/{id}/edit', [ListingsController::class, 'edit']);
$router->post('/admin/listings/{id}/approve', [ListingsController::class, 'approve']);
$router->post('/admin/listings/{id}/reject', [ListingsController::class, 'reject']);
$router->post('/admin/listings/{id}/suspend', [ListingsController::class, 'suspend']);
$router->post('/admin/listings/{id}/reactivate', [ListingsController::class, 'reactivate']);
$router->post('/admin/listings/{id}/delete', [ListingsController::class, 'delete']);
$router->get('/admin/proof/{id}', [ListingsController::class, 'proof']);

// A6 Search activity
$router->get('/admin/searches', [SearchesController::class, 'index']);
$router->get('/admin/searches/export', [SearchesController::class, 'export']);


// A8 Settings
$router->get('/admin/settings', [SettingsController::class, 'index']);
$router->post('/admin/settings/site', [SettingsController::class, 'saveSite']);
$router->post('/admin/settings/pages', [SettingsController::class, 'savePages']);
$router->post('/admin/categories', [SettingsController::class, 'saveCategory']);
$router->post('/admin/categories/{id}/delete', [SettingsController::class, 'deleteCategory']);
$router->post('/admin/admins', [SettingsController::class, 'saveAdmin']);
$router->post('/admin/admins/{id}/delete', [SettingsController::class, 'deleteAdmin']);

// Audit log
$router->get('/admin/activity', [ActivityController::class, 'index']);
