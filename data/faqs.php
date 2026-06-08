<?php
declare(strict_types=1);

return [

    'general' => [
        [
            'question' => 'How long does a custom software project take?',
            'answer'   => 'Timelines depend on scope and complexity. A focused MVP typically takes 8–14 weeks; a full-scale enterprise platform can take 6–12 months. During the Planning phase we provide a detailed roadmap with milestones so you always know where things stand.',
        ],
        [
            'question' => 'What is your development process?',
            'answer'   => 'We follow six stages: Discovery, Planning, Design, Development, Testing and Launch. Each sprint ends with a working demo so you can give feedback early and steer the product as it evolves.',
        ],
        [
            'question' => 'Do you work with startups and enterprises?',
            'answer'   => 'Yes. We partner with seed-stage startups building their first product, SMEs modernizing legacy systems, and enterprise teams launching new business lines. Our engagement model adapts to your stage and budget.',
        ],
        [
            'question' => 'How is pricing structured?',
            'answer'   => 'We offer milestone-based fixed-price projects for well-defined scope, and time-and-materials retainers for evolving products. All pricing is transparent — no hidden fees or surprise invoices.',
        ],
        [
            'question' => 'Do you provide post-launch support?',
            'answer'   => 'Absolutely. We offer tiered SLA-backed support plans covering monitoring, bug fixes, performance tuning and incremental feature development after launch.',
        ],
    ],

    'custom-software' => [
        [
            'question' => 'What makes custom software better than off-the-shelf solutions?',
            'answer'   => 'Custom software is built around your unique workflows, integrations and data model. It eliminates the compromises and per-seat costs of generic SaaS and gives you full ownership and control over your product roadmap.',
        ],
        [
            'question' => 'Can you integrate with our existing systems?',
            'answer'   => 'Yes. We have deep experience integrating with CRMs, ERPs, payment gateways, data warehouses and third-party APIs. We treat integration complexity as a first-class engineering concern from day one.',
        ],
        [
            'question' => 'How do you ensure software quality?',
            'answer'   => 'Every project includes automated unit and integration tests, code reviews, static analysis and a dedicated QA phase with manual exploratory testing. We also conduct security audits and performance profiling before launch.',
        ],
        [
            'question' => 'Who owns the source code?',
            'answer'   => 'You do. At project completion we transfer full IP ownership, source code and deployment credentials. No lock-in, no licensing fees — the product is entirely yours.',
        ],
    ],

    'ai' => [
        [
            'question' => 'Which AI and ML technologies do you use?',
            'answer'   => 'We work with OpenAI, Anthropic and open-source LLMs (Llama, Mistral), as well as traditional ML frameworks (scikit-learn, PyTorch, TensorFlow). We select the right tool based on your latency, cost and data-privacy requirements.',
        ],
        [
            'question' => 'Can you build AI features on our existing platform?',
            'answer'   => 'Yes. We specialize in embedding AI capabilities into existing products via API integrations, internal microservices or SDK wrappers — without requiring a full rebuild.',
        ],
        [
            'question' => 'How do you handle data privacy when using AI?',
            'answer'   => 'We architect AI pipelines with data minimization, anonymization and strict access controls. For regulated industries we can deploy models on-premise or in private cloud environments so your data never leaves your infrastructure.',
        ],
    ],


    'web-development' => [
        [
            'question' => 'What is the difference between a website and a web application?',
            'answer'   => 'A website is primarily informational — it presents content to visitors. A web application is interactive: users log in, submit data, trigger actions and see personalised responses. Most modern businesses need both. We build everything from marketing sites to full-scale SaaS platforms.',
        ],
        [
            'question' => 'How long does a professional website take to build?',
            'answer'   => 'A custom marketing website typically takes 4–8 weeks. A complex web application can take 3–9 months depending on features and integrations. We give you a detailed timeline estimate after the Discovery workshop.',
        ],
        [
            'question' => 'Will my website rank on Google?',
            'answer'   => 'Yes — SEO is built into our development process from day one. We implement semantic HTML5, structured data (JSON-LD), optimised Core Web Vitals, fast page load times and mobile-first responsive design. You also get a sitemap, robots.txt and proper canonical setup.',
        ],
        [
            'question' => 'Do you build websites that we can manage ourselves?',
            'answer'   => 'Absolutely. We can integrate a headless CMS, WordPress admin or a custom content management interface so your team can update content without touching code. We provide full documentation and handover training.',
        ],
    ],

    'ecommerce' => [
        [
            'question' => 'Which e-commerce platform do you recommend?',
            'answer'   => 'It depends on your scale and needs. For SMEs, WooCommerce (on WordPress) offers the best flexibility-to-cost ratio. For high-volume businesses or unique workflows, we build custom e-commerce engines or headless storefronts. We advise after understanding your product catalogue, order volume and integration requirements.',
        ],
        [
            'question' => 'Can you integrate with our payment gateway and ERP?',
            'answer'   => 'Yes. We integrate with Razorpay, Stripe, PayPal, CCAvenue, and most major Indian and global payment gateways. We also connect e-commerce platforms to ERPs (SAP, Tally, Odoo), inventory systems, shipping providers and CRMs.',
        ],
        [
            'question' => 'How do you optimise e-commerce sites for conversions?',
            'answer'   => 'Conversion rate is a first-class concern in our design process. We implement fast checkout flows, persistent carts, mobile-optimised product pages, structured product schema (Google Shopping eligible), abandoned cart recovery, and A/B tested call-to-action layouts.',
        ],
        [
            'question' => 'Can you migrate our existing store to a new platform?',
            'answer'   => 'Yes. We handle full data migrations — products, categories, customer accounts, order history and SEO URLs — with zero data loss and SEO redirects so you don\'t lose your organic rankings during the switch.',
        ],
    ],

    'wordpress' => [
        [
            'question' => 'Do you build custom WordPress themes or use templates?',
            'answer'   => 'We build fully custom WordPress themes from scratch. We do not use generic page-builder templates. Custom themes are faster, more secure, easier to maintain and give you complete control over design and functionality.',
        ],
        [
            'question' => 'Can you build custom WordPress plugins?',
            'answer'   => 'Yes. We develop bespoke plugins for CRM integration, custom post types, booking systems, membership portals, API connectors and any functionality not available in the plugin marketplace.',
        ],
        [
            'question' => 'How do you secure WordPress sites?',
            'answer'   => 'We follow WordPress security hardening best practices: removing default login paths, disabling file editing from admin, enforcing strong authentication, keeping core/plugins/themes updated, and implementing a Web Application Firewall (WAF). We also set up automated backups.',
        ],
        [
            'question' => 'Will a WordPress site be fast enough for SEO?',
            'answer'   => 'A properly built WordPress site scores 90+ on Google PageSpeed. We implement server-side caching, CDN configuration, image optimisation (WebP), lazy loading, and minimal JavaScript to ensure excellent Core Web Vitals and LCP scores.',
        ],
    ],

    'google-analytics' => [
        [
            'question' => 'What is the difference between Universal Analytics and GA4?',
            'answer'   => 'Universal Analytics (UA) was session-based and has been permanently retired by Google. GA4 is the current standard — it is event-based, supports cross-platform tracking (web + app), uses machine learning for predictive insights, and has a more flexible data model. If you are still on UA, migration to GA4 is urgent.',
        ],
        [
            'question' => 'What does a Google Analytics setup include?',
            'answer'   => 'Our standard GA4 setup includes: account and property creation, Google Tag Manager integration, core event tracking (page views, scrolls, clicks, form submissions, file downloads), e-commerce tracking (if applicable), conversion goal configuration, Looker Studio dashboard build, and a 30-day post-launch review.',
        ],
        [
            'question' => 'Can you track conversions from Google Ads in GA4?',
            'answer'   => 'Yes. We link GA4 to Google Ads, import conversions, set up remarketing audiences and configure enhanced conversions for more accurate attribution. This typically improves ad optimisation signals significantly within 2–4 weeks.',
        ],
        [
            'question' => 'How long does a GA4 setup take?',
            'answer'   => 'A standard GA4 setup takes 5–10 business days. Complex implementations with custom e-commerce tracking, multi-domain setups or legacy UA migrations take 2–4 weeks.',
        ],
    ],

    'google-cloud' => [
        [
            'question' => 'Which Google Cloud services do you work with?',
            'answer'   => 'We work across the full GCP stack: Compute Engine, Cloud Run, GKE (Kubernetes), Cloud SQL, Firestore, BigQuery, Cloud Storage, Pub/Sub, Cloud Functions, Firebase, Vertex AI, and Cloud CDN. We right-size the architecture to your actual load and budget.',
        ],
        [
            'question' => 'Can you migrate our infrastructure to Google Cloud?',
            'answer'   => 'Yes. We run structured cloud migrations using Google\'s LIFT strategy — assessing your workloads, planning the migration roadmap, executing with minimal downtime and optimising costs post-migration. We also handle database migrations (PostgreSQL, MySQL, MongoDB) to managed Cloud SQL or Firestore.',
        ],
        [
            'question' => 'How do you manage costs on GCP?',
            'answer'   => 'We implement committed use discounts, right-size compute instances, use Cloud Run for variable workloads (pay-per-request), configure lifecycle policies on Cloud Storage, and set up budget alerts. Most clients see 20–40% cost reductions versus lift-and-shift migrations.',
        ],
        [
            'question' => 'Do you provide ongoing Google Cloud management?',
            'answer'   => 'Yes. We offer managed GCP retainers covering monitoring, alerting, security patching, cost reporting and architecture optimisation. We use Cloud Monitoring and Cloud Logging for full observability.',
        ],
    ],

];
