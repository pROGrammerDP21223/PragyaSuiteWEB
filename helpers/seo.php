<?php
declare(strict_types=1);

function esc(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function seo_title(array $page): string
{
    return $page['meta_title'] ?? ($page['title'] . ' | ' . SITE_NAME);
}

function seo_canonical(array $page): string
{
    if (!empty($page['canonical'])) {
        return $page['canonical'];
    }
    $slug = $page['slug'] ?? '';
    return $slug === 'home' ? BASE_URL . '/' : BASE_URL . '/' . $slug . '/';
}

function seo_render_meta(array $page): void
{
    $title   = esc(seo_title($page));
    $desc    = esc($page['meta_description'] ?? '');
    $canon   = esc(seo_canonical($page));
    $robots  = esc($page['robots'] ?? 'index, follow');
    $og_img  = esc($page['og_image'] ?? ASSETS_URL . '/images/og-default.jpg');
    $theme   = esc($page['theme_color'] ?? '#13234B');
    $locale  = esc($page['locale'] ?? 'en_US');
    $site    = esc(SITE_NAME);

    echo "  <title>$title</title>\n";
    echo "  <meta name=\"description\" content=\"$desc\" />\n";
    echo "  <link rel=\"canonical\" href=\"$canon\" />\n";
    echo "  <meta name=\"robots\" content=\"$robots\" />\n";
    echo "  <meta name=\"theme-color\" content=\"$theme\" />\n\n";

    // Open Graph
    echo "  <meta property=\"og:type\" content=\"website\" />\n";
    echo "  <meta property=\"og:title\" content=\"$title\" />\n";
    echo "  <meta property=\"og:description\" content=\"$desc\" />\n";
    echo "  <meta property=\"og:url\" content=\"$canon\" />\n";
    echo "  <meta property=\"og:image\" content=\"$og_img\" />\n";
    echo "  <meta property=\"og:image:width\" content=\"1200\" />\n";
    echo "  <meta property=\"og:image:height\" content=\"630\" />\n";
    echo "  <meta property=\"og:image:alt\" content=\"$title\" />\n";
    echo "  <meta property=\"og:locale\" content=\"$locale\" />\n";
    echo "  <meta property=\"og:site_name\" content=\"$site\" />\n\n";

    // Twitter Card
    echo "  <meta name=\"twitter:card\" content=\"summary_large_image\" />\n";
    echo "  <meta name=\"twitter:title\" content=\"$title\" />\n";
    echo "  <meta name=\"twitter:description\" content=\"$desc\" />\n";
    echo "  <meta name=\"twitter:image\" content=\"$og_img\" />\n";
    echo "  <meta name=\"twitter:image:alt\" content=\"$title\" />\n";
    echo "  <meta name=\"twitter:site\" content=\"\@pragyasuit\" />\n";

    // Geo tags (city / location pages only)
    if (!empty($page['geo'])) {
        $geo = $page['geo'];
        if (!empty($geo['iso_region'])) {
            echo "  <meta name=\"geo.region\" content=\"" . esc($geo['iso_region']) . "\" />\n";
        }
        if (!empty($geo['name'])) {
            echo "  <meta name=\"geo.placename\" content=\"" . esc($geo['name']) . "\" />\n";
        }
        if (!empty($geo['lat']) && !empty($geo['lng'])) {
            echo "  <meta name=\"ICBM\" content=\"" . esc($geo['lat'] . ', ' . $geo['lng']) . "\" />\n";
        }
    }

    // Article dates (improves freshness signal)
    echo "  <meta property=\"article:published_time\" content=\"" . esc($page['date_published'] ?? '2024-01-01') . "\" />\n";
    echo "  <meta property=\"article:modified_time\" content=\"" . date('Y-m-d') . "\" />\n";
}
