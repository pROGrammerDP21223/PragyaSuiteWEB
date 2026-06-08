<?php
declare(strict_types=1);

function router_slug(): string
{
    $uri  = $_SERVER['REQUEST_URI'] ?? '/';
    $path = parse_url($uri, PHP_URL_PATH) ?: '/';
    return trim($path, '/') ?: 'home';
}

function router_resolve(array $pages): ?array
{
    $slug = router_slug();
    foreach ($pages as $page) {
        if (($page['slug'] ?? '') === $slug) {
            return $page;
        }
    }
    return null;
}

function router_redirect(string $url, int $code = 301): never
{
    http_response_code($code);
    header('Location: ' . $url);
    exit;
}
