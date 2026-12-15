<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

$router = new App\Core\Router();
require APP . '/routes.php';

try {
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
} catch (PDOException $e) {
    error_log((string)$e);
    http_response_code(500);
    echo config('debug')
        ? '<pre>Database error: ' . e($e->getMessage()) . "\n\nHave you run database/install.php?</pre>"
        : 'Something went wrong. Please try again later.';
}
