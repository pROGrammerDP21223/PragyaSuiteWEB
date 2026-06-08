<?php
declare(strict_types=1);

/**
 * Return pages most related to $current based on shared tags and category.
 * Location pages (category=location) are excluded from the related set so
 * service pages don't link to dozens of city variants.
 */
function related_pages(array $all_pages, array $current, int $limit = 3): array
{
    $current_slug = $current['slug'] ?? '';
    $current_tags = $current['tags'] ?? [];
    $current_cat  = $current['category'] ?? '';
    $scored       = [];

    foreach ($all_pages as $page) {
        if (($page['slug'] ?? '') === $current_slug) { continue; }
        if (empty($page['slug'])) { continue; }
        // Skip home and location pages from the related widget
        if (in_array($page['slug'], ['home'], true)) { continue; }
        if (($page['category'] ?? '') === 'location') { continue; }

        $score  = 0;
        $score += count(array_intersect($current_tags, $page['tags'] ?? []));
        if ($current_cat && ($page['category'] ?? '') === $current_cat) {
            $score += 2;
        }

        if ($score > 0) {
            $scored[] = ['page' => $page, 'score' => $score];
        }
    }

    usort($scored, fn($a, $b) => $b['score'] <=> $a['score']);
    return array_column(array_slice($scored, 0, $limit), 'page');
}

/**
 * Return all city variants for a given service slug base.
 * e.g. slug_base='custom-software-development' → all custom-software-development-{city} pages
 */
function city_pages_for_service(array $all_pages, string $slug_base): array
{
    return array_values(array_filter(
        $all_pages,
        fn($p) => ($p['category'] ?? '') === 'location'
               && str_starts_with($p['slug'] ?? '', $slug_base . '-')
    ));
}

/**
 * Return sub-area pages for a city-level location page.
 * e.g. on /custom-software-development-mumbai/ → returns BKC, Andheri, Powai etc.
 */
function area_pages_for_city(array $all_pages, array $current_page): array
{
    $current_slug = $current_page['slug'] ?? '';
    $city_slug    = $current_page['geo']['slug'] ?? '';
    if (!$city_slug) return [];

    // Derive service base: strip trailing "-{city_slug}"
    $service_base = substr($current_slug, 0, -(strlen($city_slug) + 1));
    if (!$service_base) return [];

    return array_values(array_filter(
        $all_pages,
        fn($p) => ($p['category'] ?? '') === 'location'
               && str_starts_with($p['slug'] ?? '', $service_base . '-')
               && ($p['geo']['parent_city_slug'] ?? '') === $city_slug
    ));
}

/**
 * Return all pages belonging to a service cluster (same category).
 */
function service_cluster(array $all_pages, string $category): array
{
    return array_values(array_filter(
        $all_pages,
        fn($p) => ($p['category'] ?? '') === $category && !empty($p['slug'])
    ));
}
