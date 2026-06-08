<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers/seo.php';

$all_pages = require __DIR__ . '/data/pages.php';

header('Content-Type: application/xml; charset=utf-8');
header('X-Robots-Tag: noindex');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"' . "\n";
echo '        xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"' . "\n";
echo '        xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"' . "\n";
echo '        xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9' . "\n";
echo '          http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">' . "\n";

$today = date('Y-m-d');

foreach ($all_pages as $page) {
    if (str_contains($page['robots'] ?? '', 'noindex')) { continue; }

    $loc      = htmlspecialchars(seo_canonical($page), ENT_XML1 | ENT_QUOTES, 'UTF-8');
    $priority = ($page['slug'] === 'home') ? '1.0' : (($page['category'] ?? '') === 'location' ? '0.6' : '0.8');
    $change   = ($page['slug'] === 'home') ? 'weekly' : 'monthly';

    // Collect images for this page
    $images = [];

    // Hero image
    $hero_img = $page['hero']['image'] ?? null;
    $hero_alt = $page['hero']['image_alt'] ?? ($page['title'] ?? '');
    if ($hero_img && !str_ends_with($hero_img, '.svg')) {
        $images[] = ['src' => BASE_URL . $hero_img, 'alt' => $hero_alt];
    }

    // Case study illustration
    $cs_img = $page['case_study']['image'] ?? null;
    $cs_alt = $page['case_study']['image_alt'] ?? '';
    if ($cs_img && !str_ends_with($cs_img, '.svg')) {
        $images[] = ['src' => BASE_URL . $cs_img, 'alt' => $cs_alt];
    }

    // OG image (if custom)
    $og = $page['og_image'] ?? null;
    if ($og && !str_contains($og, 'og-default')) {
        $images[] = ['src' => $og, 'alt' => $page['title'] ?? ''];
    }

    // Deduplicate by src
    $seen   = [];
    $unique = [];
    foreach ($images as $img) {
        if (!isset($seen[$img['src']])) {
            $seen[$img['src']] = true;
            $unique[]          = $img;
        }
    }

    echo "  <url>\n";
    echo "    <loc>$loc</loc>\n";
    echo "    <lastmod>$today</lastmod>\n";
    echo "    <changefreq>$change</changefreq>\n";
    echo "    <priority>$priority</priority>\n";

    foreach ($unique as $img) {
        $isrc = htmlspecialchars($img['src'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
        $ialt = htmlspecialchars($img['alt'], ENT_XML1 | ENT_QUOTES, 'UTF-8');
        echo "    <image:image>\n";
        echo "      <image:loc>$isrc</image:loc>\n";
        if ($ialt !== '') {
            echo "      <image:caption>$ialt</image:caption>\n";
        }
        echo "    </image:image>\n";
    }

    echo "  </url>\n";
}

echo '</urlset>';
