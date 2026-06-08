<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

header('Content-Type: text/plain; charset=utf-8');
header('X-Robots-Tag: noindex');

echo "User-agent: *\n";
echo "Allow: /\n";
echo "\n";
echo "# Block internal PHP files\n";
echo "Disallow: /data/\n";
echo "Disallow: /helpers/\n";
echo "Disallow: /templates/\n";
echo "Disallow: /config.php\n";
echo "\n";
echo "Sitemap: " . BASE_URL . "/sitemap.xml\n";
