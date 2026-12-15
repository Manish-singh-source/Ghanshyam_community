<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Minimal router: patterns like "/card/{slug}" map to [ControllerClass, 'method'].
 */
class Router
{
    private array $routes = [];

    public function get(string $pattern, array $handler): void
    {
        $this->add(['GET'], $pattern, $handler);
    }

    public function post(string $pattern, array $handler): void
    {
        $this->add(['POST'], $pattern, $handler);
    }

    public function any(string $pattern, array $handler): void
    {
        $this->add(['GET', 'POST'], $pattern, $handler);
    }

    private function add(array $methods, string $pattern, array $handler): void
    {
        $regex = preg_replace('#\{(\w+)\}#', '(?P<$1>[A-Za-z0-9\-_.]+)', rtrim($pattern, '/') ?: '/');
        $this->routes[] = [$methods, '#^' . $regex . '$#', $handler];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $path = rawurldecode($path);
        $base = base_path();
        if ($base !== '' && str_starts_with($path, $base)) $path = substr($path, strlen($base));
        $path = '/' . trim($path, '/');
        if ($path === '/index.php') $path = '/';

        $allowed = false;
        foreach ($this->routes as [$methods, $regex, $handler]) {
            if (!preg_match($regex, $path, $m)) continue;
            if (!in_array($method, $methods, true)) { $allowed = true; continue; }
            $params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
            [$class, $action] = $handler;
            (new $class())->$action(...array_values($params));
            return;
        }
        if ($allowed) {
            http_response_code(405);
            exit('Method not allowed');
        }
        not_found();
    }
}
