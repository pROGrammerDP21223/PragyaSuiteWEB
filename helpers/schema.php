<?php
declare(strict_types=1);

// ── Core schemas ──────────────────────────────────────────────────────────────

function schema_org(): array
{
    $schema = [
        '@context'        => 'https://schema.org',
        '@type'           => 'ProfessionalService',
        '@id'             => BASE_URL . '/#organization',
        'name'            => SITE_NAME,
        'url'             => BASE_URL,
        'logo'            => [
            '@type'  => 'ImageObject',
            'url'    => ASSETS_URL . '/images/logo.png',
            'width'  => 34,
            'height' => 34,
        ],
        'image'           => ASSETS_URL . '/images/og-default.jpg',
        'description'     => 'Custom software development company building scalable web, mobile, cloud and AI solutions.',
        'email'           => SITE_EMAIL,
        'telephone'       => SITE_PHONE,
        'address'         => [
            '@type'           => 'PostalAddress',
            'streetAddress'   => SITE_STREET,
            'addressLocality' => SITE_CITY,
            'addressRegion'   => SITE_STATE,
            'postalCode'      => SITE_ZIP,
            'addressCountry'  => SITE_COUNTRY,
        ],
        'foundingDate'    => '2019',
        'numberOfEmployees' => ['@type' => 'QuantitativeValue', 'value' => 25],
        'priceRange'      => '$$',
        'sameAs'          => [SOCIAL_LINKEDIN, SOCIAL_TWITTER, SOCIAL_GITHUB],
        'contactPoint'    => [
            '@type'             => 'ContactPoint',
            'contactType'       => 'sales',
            'email'             => SITE_EMAIL,
            'telephone'         => SITE_PHONE,
            'availableLanguage' => ['English'],
            'areaServed'        => 'IN',
        ],
    ];
    if (defined('REVIEW_RATING') && defined('REVIEW_COUNT')) {
        $schema['aggregateRating'] = [
            '@type'       => 'AggregateRating',
            'ratingValue' => REVIEW_RATING,
            'reviewCount' => REVIEW_COUNT,
            'bestRating'  => '5',
            'worstRating' => '1',
        ];
    }
    return $schema;
}

function schema_website(): array
{
    return [
        '@context'        => 'https://schema.org',
        '@type'           => 'WebSite',
        '@id'             => BASE_URL . '/#website',
        'url'             => BASE_URL,
        'name'            => SITE_NAME,
        'description'     => 'Custom software development for startups, SMEs and enterprise teams.',
        'inLanguage'      => 'en-IN',
        'publisher'       => ['@id' => BASE_URL . '/#organization'],
        'potentialAction' => [
            '@type'       => 'ContactAction',
            'target'      => BASE_URL . '/contact/',
            'name'        => 'Book a Free Discovery Call',
        ],
    ];
}

function schema_webpage(array $page): array
{
    $canonical = seo_canonical($page);
    $today     = date('Y-m-d');
    return [
        '@context'      => 'https://schema.org',
        '@type'         => 'WebPage',
        '@id'           => $canonical . '#webpage',
        'url'           => $canonical,
        'name'          => seo_title($page),
        'description'   => $page['meta_description'] ?? '',
        'inLanguage'    => 'en-IN',
        'datePublished' => $page['date_published'] ?? '2024-01-01',
        'dateModified'  => $today,
        'isPartOf'      => ['@id' => BASE_URL . '/#website'],
        'about'         => ['@id' => BASE_URL . '/#organization'],
        'breadcrumb'    => ['@id' => $canonical . '#breadcrumb'],
    ];
}

function schema_service(array $page): array
{
    $schema = [
        '@context'    => 'https://schema.org',
        '@type'       => 'Service',
        '@id'         => seo_canonical($page) . '#service',
        'name'        => $page['title'],
        'description' => $page['meta_description'] ?? '',
        'url'         => seo_canonical($page),
        'provider'    => ['@id' => BASE_URL . '/#organization'],
        'areaServed'  => $page['schema']['area_served'] ?? 'IN',
    ];
    if (defined('REVIEW_RATING') && defined('REVIEW_COUNT')) {
        $schema['aggregateRating'] = [
            '@type'       => 'AggregateRating',
            'ratingValue' => REVIEW_RATING,
            'reviewCount' => REVIEW_COUNT,
            'bestRating'  => '5',
        ];
    }
    return $schema;
}

// ── City / LocalBusiness schema ───────────────────────────────────────────────

function schema_local_business(array $page): array
{
    $geo  = $page['geo'] ?? [];
    $city = $geo['name'] ?? '';

    $schema = [
        '@context'    => 'https://schema.org',
        '@type'       => ['ProfessionalService', 'LocalBusiness'],
        '@id'         => seo_canonical($page) . '#local',
        'name'        => SITE_NAME . ' ' . $city,
        'url'         => seo_canonical($page),
        'image'       => ASSETS_URL . '/images/og-default.jpg',
        'telephone'   => SITE_PHONE,
        'email'       => SITE_EMAIL,
        'priceRange'  => '$$',
        'description' => $page['meta_description'] ?? '',
        'address'     => [
            '@type'           => 'PostalAddress',
            'addressLocality' => $city,
            'addressRegion'   => $geo['state'] ?? $geo['region'] ?? '',
            'addressCountry'  => 'IN',
        ],
        'areaServed'  => [
            '@type' => 'City',
            'name'  => $city,
        ],
        'parentOrganization' => ['@id' => BASE_URL . '/#organization'],
        'sameAs'      => [SOCIAL_LINKEDIN, SOCIAL_TWITTER, SOCIAL_GITHUB],
        'openingHoursSpecification' => [
            [
                '@type'      => 'OpeningHoursSpecification',
                'dayOfWeek'  => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'opens'      => '09:00',
                'closes'     => '18:00',
            ],
        ],
    ];
    if (defined('REVIEW_RATING') && defined('REVIEW_COUNT')) {
        $schema['aggregateRating'] = [
            '@type'       => 'AggregateRating',
            'ratingValue' => REVIEW_RATING,
            'reviewCount' => REVIEW_COUNT,
            'bestRating'  => '5',
            'worstRating' => '1',
        ];
    }

    if (!empty($geo['lat']) && !empty($geo['lng'])) {
        $schema['geo'] = [
            '@type'     => 'GeoCoordinates',
            'latitude'  => $geo['lat'],
            'longitude' => $geo['lng'],
        ];
    }

    return $schema;
}

// ── HowTo schema (process section) ───────────────────────────────────────────

function schema_howto(array $steps): array
{
    return [
        '@context'    => 'https://schema.org',
        '@type'       => 'HowTo',
        'name'        => 'Our Software Development Process',
        'description' => 'Six clear stages from idea to launch — discovery, planning, design, development, testing and launch — with weekly demos throughout.',
        'totalTime'   => 'P3M',
        'step'        => array_map(fn($step, $i) => [
            '@type'    => 'HowToStep',
            'position' => $i + 1,
            'name'     => $step['title'],
            'text'     => $step['description'],
            'url'      => BASE_URL . '/#process',
        ], $steps, array_keys($steps)),
    ];
}

// ── FAQ schema ────────────────────────────────────────────────────────────────

function schema_faq(array $faqs): array
{
    return [
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => array_map(fn($f) => [
            '@type' => 'Question',
            'name'  => $f['question'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text'  => strip_tags($f['answer']),
            ],
        ], $faqs),
    ];
}

// ── Review schema from testimonials ──────────────────────────────────────────

function schema_reviews(array $testimonials): array
{
    return array_map(fn($t) => [
        '@context'     => 'https://schema.org',
        '@type'        => 'Review',
        'author'       => ['@type' => 'Person', 'name' => $t['author']],
        'reviewRating' => ['@type' => 'Rating', 'ratingValue' => '5', 'bestRating' => '5'],
        'reviewBody'   => $t['quote'],
        'itemReviewed' => ['@id' => BASE_URL . '/#organization'],
        'publisher'    => ['@id' => BASE_URL . '/#organization'],
    ], $testimonials);
}

// ── Breadcrumb schema ─────────────────────────────────────────────────────────

function schema_breadcrumb(array $items, string $id = ''): array
{
    $schema = [
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => array_map(fn($item, $i) => [
            '@type'    => 'ListItem',
            'position' => $i + 1,
            'name'     => $item['label'],
            'item'     => $item['url'],
        ], $items, array_keys($items)),
    ];
    if ($id !== '') {
        $schema['@id'] = $id;
    }
    return $schema;
}

// ── Article schema (case studies) ────────────────────────────────────────────

function schema_article(array $page): array
{
    $cs = $page['case_study'] ?? [];
    return [
        '@context'        => 'https://schema.org',
        '@type'           => 'Article',
        '@id'             => seo_canonical($page) . '#article',
        'headline'        => $page['title'],
        'description'     => $page['meta_description'] ?? '',
        'image'           => $page['og_image'] ?? ASSETS_URL . '/images/og-default.jpg',
        'url'             => seo_canonical($page),
        'datePublished'   => $page['date_published'] ?? '2024-06-01',
        'dateModified'    => date('Y-m-d'),
        'author'          => ['@id' => BASE_URL . '/#organization'],
        'publisher'       => ['@id' => BASE_URL . '/#organization'],
        'inLanguage'      => 'en-IN',
        'about'           => [
            '@type' => 'Thing',
            'name'  => $cs['industry'] ?? 'Software Development',
        ],
        'mentions'        => array_map(fn($t) => ['@type' => 'SoftwareApplication', 'name' => $t], $cs['tech'] ?? []),
        'isPartOf'        => ['@id' => BASE_URL . '/#website'],
    ];
}

// ── Output helper ─────────────────────────────────────────────────────────────

function schema_output(array $schema): void
{
    echo '<script type="application/ld+json">' . "\n";
    echo json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    echo "\n</script>\n";
}

// ── Master render (called once per page) ─────────────────────────────────────

function schema_render_all(array $page): void
{
    schema_output(schema_org());
    schema_output(schema_website());
    schema_output(schema_webpage($page));

    $type = $page['schema']['type'] ?? '';

    // Article pages (case studies)
    if ($type === 'Article') {
        schema_output(schema_article($page));
    }

    // Service pages
    if ($type === 'Service') {
        schema_output(schema_service($page));
    }

    // City pages — LocalBusiness replaces generic Service
    if (!empty($page['geo'])) {
        schema_output(schema_local_business($page));
    }

    // Process steps → HowTo
    if (!empty($page['process'])) {
        schema_output(schema_howto($page['process']));
    }

    // Testimonials → Review items
    if (!empty($page['testimonials'])) {
        foreach (schema_reviews($page['testimonials']) as $review) {
            schema_output($review);
        }
    }

    // FAQ
    if (!empty($page['faqs'])) {
        schema_output(schema_faq($page['faqs']));
    }

    // Breadcrumb
    if (!empty($page['breadcrumbs'])) {
        schema_output(schema_breadcrumb($page['breadcrumbs'], seo_canonical($page) . '#breadcrumb'));
    }
}
