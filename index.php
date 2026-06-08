<?php
declare(strict_types=1);

// ── Bootstrap ─────────────────────────────────────────────────────────────────
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers/router.php';
require_once __DIR__ . '/helpers/seo.php';
require_once __DIR__ . '/helpers/schema.php';
require_once __DIR__ . '/helpers/image.php';
require_once __DIR__ . '/helpers/internal-links.php';
require_once __DIR__ . '/helpers/form.php';
form_session_start(); // must run before any HTML output so the session cookie can be sent

// Load all page definitions (BASE_URL is available via config.php)
$all_pages = require __DIR__ . '/data/pages.php';

// ── Route resolution ──────────────────────────────────────────────────────────
$page = router_resolve($all_pages);

// 404 handler
if ($page === null) {
    http_response_code(404);
    $page = [
        'slug'             => '404',
        'title'            => 'Page Not Found',
        'meta_title'       => 'Page Not Found | ' . SITE_NAME,
        'meta_description' => 'The page you are looking for does not exist or has been moved.',
        'robots'           => 'noindex, nofollow',
        'breadcrumbs'      => [['label' => 'Home', 'url' => BASE_URL . '/']],
        'sections'         => [],
    ];
    include __DIR__ . '/templates/head.php';
    include __DIR__ . '/templates/header.php';
    ?>
    <section style="text-align:center;padding:clamp(80px,14vw,160px) 24px">
      <div class="container">
        <span class="eyebrow">404 Error</span>
        <h1>Page Not Found</h1>
        <p class="lead" style="margin:16px auto 32px">The page you're looking for doesn't exist or has been moved.</p>
        <a href="/" class="btn btn-primary">Back to Home</a>
      </div>
    </section>
    <?php
    include __DIR__ . '/templates/footer.php';
    exit;
}

// ── Section → template map ────────────────────────────────────────────────────
$section_map = [
    'hero'          => 'hero.php',
    'trust'         => 'trust.php',
    'services'      => 'services.php',
    'process'       => 'process.php',
    'case-studies'  => 'case-studies.php',
    'why-us'        => 'why-us.php',
    'tech-stack'    => 'tech-stack.php',
    'testimonials'  => 'testimonials.php',
    'faq'           => 'faq.php',
    'cta'           => 'cta.php',
    'breadcrumbs'   => 'breadcrumbs.php',
    'related-pages' => 'related-pages.php',
    'city-links'      => 'city-links.php',
    'city-area-links' => 'city-area-links.php',
    'local-content'   => 'local-content.php',
    'service-features'   => 'service-features.php',
    'case-studies-hub'   => 'case-studies-hub.php',
    'case-study-single'  => 'case-study-single.php',
    'services-hub'       => 'services-hub.php',
    'about'         => 'about.php',
    'contact'       => 'contact.php',
];

// ── Render ────────────────────────────────────────────────────────────────────
include __DIR__ . '/templates/head.php';
include __DIR__ . '/templates/header.php';

// Auto-inject breadcrumbs on all non-home pages
if ($page['slug'] !== 'home') {
    include __DIR__ . '/templates/breadcrumbs.php';
}

foreach (($page['sections'] ?? []) as $section) {
    $tpl = $section_map[$section] ?? null;
    if ($tpl !== null && file_exists(__DIR__ . '/templates/' . $tpl)) {
        include __DIR__ . '/templates/' . $tpl;
    }
}

// Auto-inject city links + related pages on service pages
if (($page['category'] ?? '') === 'services') {
    include __DIR__ . '/templates/city-links.php';
    include __DIR__ . '/templates/related-pages.php';
}

// Auto-inject area links on city pages that have sub-areas (Mumbai, Pune)
if (($page['category'] ?? '') === 'location' && empty($page['geo']['parent_city_slug'])) {
    include __DIR__ . '/templates/city-area-links.php';
}

include __DIR__ . '/templates/footer.php';
