<?php
// Dev-only router for `php -S localhost:8000 dev-router.php`
// Mimics the .htaccess rules so the site works without Apache/nginx.

$uri  = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$base = __DIR__;

// Serve real files/dirs as-is (CSS, JS, images, fonts, etc.)
if ($uri !== '/' && file_exists($base . $uri) && !is_dir($base . $uri)) {
    return false; // let PHP built-in server handle it
}

// Special endpoints
if ($uri === '/sitemap.xml') { require $base . '/sitemap.php'; exit; }
if ($uri === '/robots.txt')  { require $base . '/robots.php';  exit; }
if ($uri === '/site.webmanifest') {
    header('Content-Type: application/manifest+json');
    readfile($base . '/site.webmanifest');
    exit;
}

// Everything else → index.php
require $base . '/index.php';
