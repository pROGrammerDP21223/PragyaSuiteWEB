<?php
declare(strict_types=1);

return [

    // ── Case Study 1: Fintech ─────────────────────────────────────────────────
    [
        // Card fields (used by the services/home page card grid)
        'slug'      => 'case-studies/fintech-real-time-payments',
        'tag'       => 'Fintech',
        'title'     => 'Real-time payments platform',
        'image'     => '/assets/illustrations/case-1.svg',
        'image_alt' => 'Fintech payments dashboard illustration',
        'challenge' => 'Legacy batch settlement made it impossible to launch instant payouts to merchants.',
        'solution'  => 'Event-driven microservices on AWS with idempotent ledger and webhook fan-out.',
        'result'    => ['metric' => '4.2×', 'label' => 'faster settlement, $0 downtime in 18 months'],

        // Full page fields
        'client'       => 'Northwind Finance',
        'industry'     => 'Financial Technology',
        'timeline'     => '14 weeks',
        'team_size'    => '4 engineers · 1 product designer · 1 QA lead',
        'services_used' => ['Custom Software Development', 'Cloud Solutions (AWS)'],
        'meta_title'   => 'Real-time Payments Platform — Fintech Case Study | Pragyasuite',
        'meta_description' => 'How Pragyasuite replaced legacy batch settlement with an event-driven payments platform for Northwind Finance — cutting settlement time 4.2× with zero downtime in 18 months.',
        'og_image'     => BASE_URL . '/assets/images/og-default.jpg',

        'challenge_full' => 'Northwind Finance was growing fast — but their settlement infrastructure was not. Every merchant payout ran through a nightly batch job that took 14–18 hours to complete. As the platform scaled toward 500 merchants, the complaints multiplied: merchants couldn\'t reconcile same-day transactions, support tickets for "missing funds" consumed the operations team, and two enterprise clients had already walked because Northwind couldn\'t offer the instant payout terms their competitors could.

The deeper problem was architectural. The existing system had been built as a monolith in 2017, with settlement logic tightly coupled to a single PostgreSQL database that was already showing signs of strain at current volume. Any attempt to add real-time capability to the existing system risked destabilising the batch process that the business depended on.',

        'solution_full' => 'We proposed building a parallel event-driven settlement layer alongside the existing system — not replacing it in a big-bang rewrite, but introducing a new path for real-time payouts that the existing batch system could eventually be migrated onto, module by module.

The architecture centred on an idempotent ledger service that processed payment events from an AWS SQS queue. Each event was assigned a deterministic idempotency key derived from the payment ID and timestamp, ensuring that duplicate events — inevitable in any distributed system — could never result in double-payouts. A webhook fan-out service then notified merchants in real time, with exponential-backoff retry and dead-letter queues for failed deliveries.',

        'approach' => [
            [
                'step'  => 'Discovery & threat modelling',
                'body'  => 'Two-week deep-dive into the existing settlement codebase, identifying all failure modes, race conditions and the exact database tables that would need to be mirrored in the new system. We produced a threat model for the payment flow before writing a line of new code.',
            ],
            [
                'step'  => 'Idempotent ledger service (weeks 3–6)',
                'body'  => 'Built and load-tested the core ledger service in isolation — 10,000 concurrent events, deliberate duplicate injection, and chaos engineering to validate failure recovery. Zero data inconsistencies observed across all test scenarios.',
            ],
            [
                'step'  => 'Webhook fan-out and merchant portal (weeks 7–11)',
                'body'  => 'Implemented the webhook delivery system with per-merchant configurable retry policies, delivery receipts and a self-service portal where merchants could view real-time payout status and re-trigger failed webhooks without raising a support ticket.',
            ],
            [
                'step'  => 'Parallel running and cutover (weeks 12–14)',
                'body'  => 'Ran both systems in parallel for two weeks, comparing outputs on every transaction. After zero discrepancies across 1.2 million test events, we cut over live traffic incrementally — 5%, 25%, 100% — with instant rollback capability at each stage.',
            ],
        ],

        'results' => [
            ['metric' => '4.2×',   'label' => 'faster average settlement time'],
            ['metric' => '$0',     'label' => 'downtime across 18 months post-launch'],
            ['metric' => '99.97%', 'label' => 'webhook delivery rate (target was 99.5%)'],
            ['metric' => '−78%',   'label' => 'reduction in settlement-related support tickets'],
            ['metric' => '3',      'label' => 'enterprise clients signed within 60 days of launch'],
        ],

        'tech' => ['Node.js', 'AWS SQS', 'AWS Lambda', 'PostgreSQL', 'Redis', 'Docker', 'GitHub Actions', 'Terraform'],

        'testimonial' => [
            'quote'  => 'Pragyasuite replaced three vendors with one senior team. They shipped our new platform in 14 weeks and it has scaled to 5× the traffic without a hiccup.',
            'author' => 'Anika Verma',
            'role'   => 'VP Product, Northwind Finance',
            'image'  => '/assets/images/testimonial-1.jpg',
        ],
    ],

    // ── Case Study 2: Logistics ───────────────────────────────────────────────
    [
        'slug'      => 'case-studies/logistics-fleet-intelligence',
        'tag'       => 'Logistics',
        'title'     => 'Fleet & route intelligence',
        'image'     => '/assets/illustrations/case-2.svg',
        'image_alt' => 'Logistics route tracking illustration',
        'challenge' => 'Dispatchers were juggling 6 tools and spreadsheets to plan multi-stop routes.',
        'solution'  => 'Unified web + mobile app with live ETAs, geo-fencing and proof-of-delivery capture.',
        'result'    => ['metric' => '−31%', 'label' => 'fuel cost, +22% on-time deliveries'],

        'client'       => 'Cargopath Logistics',
        'industry'     => 'Logistics & Supply Chain',
        'timeline'     => '18 weeks',
        'team_size'    => '5 engineers · 1 product designer · 1 QA lead',
        'services_used' => ['Custom Software Development', 'Mobile App Development', 'Web Application Development'],
        'meta_title'   => 'Fleet & Route Intelligence Platform — Logistics Case Study | Pragyasuite',
        'meta_description' => 'How Pragyasuite unified 6 disconnected tools into one intelligent fleet platform for Cargopath Logistics — cutting fuel costs 31% and improving on-time deliveries by 22%.',
        'og_image'     => BASE_URL . '/assets/images/og-default.jpg',

        'challenge_full' => 'Cargopath Logistics was operating a fleet of 340 vehicles across three states with a patchwork of six different tools — a route planner, a separate GPS tracker, WhatsApp groups for driver communication, Excel for proof-of-delivery logging, a third-party ETA tool and a manual dispatch board. None of these systems talked to each other.

Dispatchers were spending four to five hours per day manually reconciling data between systems and fielding calls from drivers who had received conflicting instructions. The result was predictable: fuel waste from suboptimal routes, missed delivery windows, and a dispatcher team that was burning out. The operations director calculated that the tool fragmentation was costing the business approximately ₹18 lakh per month in avoidable fuel, overtime and failed-delivery penalties.',

        'solution_full' => 'We built a unified dispatch intelligence platform with three interconnected surfaces: a web dispatcher console, an Android driver app and a customer-facing ETA tracking link.

The route optimisation engine ingested live traffic data from the Google Maps Platform, vehicle load data from the ERP integration and historical delivery performance by route — producing optimised multi-stop route sequences that saved an average of 2.3 hours of drive time per vehicle per day. The geo-fencing system automatically triggered status updates (departed, arrived, delivered) as drivers crossed digital boundaries, eliminating the need for manual check-ins.',

        'approach' => [
            [
                'step'  => 'Dispatcher and driver research (weeks 1–2)',
                'body'  => 'We shadowed dispatchers for three days and rode along on two delivery routes to understand the actual workflow before designing anything. The research revealed that 60% of dispatcher calls came from drivers asking for the next stop — a problem the app solved by making the route self-evident.',
            ],
            [
                'step'  => 'Web dispatcher console (weeks 3–9)',
                'body'  => 'Built the real-time dispatch map, route assignment workflow, live vehicle tracking and the historical analytics dashboard. Load tested against 340 simultaneous vehicle location updates to verify the WebSocket architecture could handle peak fleet size.',
            ],
            [
                'step'  => 'Android driver app (weeks 8–14)',
                'body'  => 'Flutter-based app with offline-first architecture — routes and customer details cached locally so drivers could continue working in warehouse dead zones. Proof-of-delivery capture with photo, signature and geo-tagged timestamp, synced to the console the moment connectivity returned.',
            ],
            [
                'step'  => 'ERP integration and rollout (weeks 15–18)',
                'body'  => 'Integrated with Cargopath\'s existing Tally-based ERP for order import and delivery confirmation. Rolled out to 10 pilot vehicles, then 100, then the full fleet — with dispatcher training sessions at each stage.',
            ],
        ],

        'results' => [
            ['metric' => '−31%', 'label' => 'reduction in fuel costs month-on-month'],
            ['metric' => '+22%', 'label' => 'improvement in on-time delivery rate'],
            ['metric' => '6 → 1', 'label' => 'tools replaced by the unified platform'],
            ['metric' => '−40%', 'label' => 'reduction in inbound dispatcher calls from drivers'],
            ['metric' => '4.5 hrs', 'label' => 'saved per dispatcher per day on manual reconciliation'],
        ],

        'tech' => ['React', 'Flutter (Android)', 'Node.js', 'PostgreSQL', 'Google Maps Platform', 'Firebase', 'AWS EC2', 'Redis', 'WebSockets'],

        'testimonial' => [
            'quote'  => 'Rare combination of strong engineering and genuine product thinking. They pushed back when we needed it, and the architecture choices have aged really well.',
            'author' => 'Daniel Hoffmann',
            'role'   => 'CTO, Cargopath Logistics',
            'image'  => '/assets/images/testimonial-2.jpg',
        ],
    ],

    // ── Case Study 3: Healthcare ──────────────────────────────────────────────
    [
        'slug'      => 'case-studies/healthcare-remote-patient-monitoring',
        'tag'       => 'Healthcare',
        'title'     => 'Remote patient monitoring',
        'image'     => '/assets/illustrations/case-3.svg',
        'image_alt' => 'Healthcare patient monitoring illustration',
        'challenge' => 'Clinicians had no single view of vitals streaming from home devices.',
        'solution'  => 'HIPAA-compliant ingestion pipeline with AI-flagged anomalies and clinician triage UI.',
        'result'    => ['metric' => '−47%', 'label' => 'readmissions across 3 pilot hospitals'],

        'client'       => 'CareSync Health',
        'industry'     => 'Healthcare Technology',
        'timeline'     => '22 weeks',
        'team_size'    => '6 engineers · 1 product designer · 1 clinical consultant · 1 QA lead',
        'services_used' => ['Custom Software Development', 'AI Integration', 'Cloud Solutions (AWS)'],
        'meta_title'   => 'Remote Patient Monitoring Platform — Healthcare Case Study | Pragyasuite',
        'meta_description' => 'How Pragyasuite built a HIPAA-compliant remote patient monitoring platform for CareSync Health that reduced hospital readmissions by 47% across three pilot hospitals.',
        'og_image'     => BASE_URL . '/assets/images/og-default.jpg',

        'challenge_full' => 'CareSync Health had partnered with three hospitals to pilot a remote patient monitoring programme for post-discharge cardiac and diabetic patients. The concept was sound — patients wore FDA-cleared biosensors at home that streamed vitals (heart rate, blood oxygen, blood glucose) to CareSync\'s servers. The problem was that no one could actually see and act on this data in a useful way.

Clinicians were expected to log into a raw data dashboard that showed every reading from every patient as an undifferentiated stream of numbers. There was no alerting, no prioritisation and no clinical context. Nurses reported spending up to three hours per shift manually reviewing vitals data — and still missing critical changes because the volume made pattern recognition impossible. In the first month of the pilot, two patients who had deteriorating readings visible in the data were readmitted to hospital, with the data reviewed only after the fact.',

        'solution_full' => 'We built a three-layer system: a HIPAA-compliant data ingestion and storage layer on AWS HIPAA-eligible services, an AI anomaly detection layer that flagged readings requiring clinical review, and a clinician-facing triage interface that presented patients in priority order with full vitals history and contextual alerts.

The anomaly detection model was trained on a combination of published clinical thresholds (from the American Heart Association and ADA guidelines) and the historical data from CareSync\'s first month of readings. Rather than replacing clinical judgement, the model\'s job was narrow and specific: reduce the triage burden from reviewing every patient to reviewing the patients most likely to need intervention, ranked by urgency.',

        'approach' => [
            [
                'step'  => 'Clinical workflow research and HIPAA architecture (weeks 1–3)',
                'body'  => 'We worked with CareSync\'s clinical consultant and a cardiologist from one of the pilot hospitals to understand triage workflow before designing any UI. Simultaneously, we designed the AWS architecture against the HIPAA Security Rule technical safeguards — encryption at rest (AES-256), encryption in transit (TLS 1.3), audit logging on all PHI access and strict IAM role boundaries.',
            ],
            [
                'step'  => 'Ingestion pipeline and storage layer (weeks 3–8)',
                'body'  => 'Built the HL7 FHIR-compliant ingestion pipeline to receive vitals from three different biosensor manufacturers, normalise them to a common schema and store them in a partitioned PostgreSQL database on AWS RDS (HIPAA-eligible). Load tested to 10,000 concurrent device connections — 20× the current deployment size.',
            ],
            [
                'step'  => 'AI anomaly detection service (weeks 8–14)',
                'body'  => 'Trained a gradient boosting model on 4.2 million historical readings to classify each new reading as normal, watch or alert. Built a human-in-the-loop review interface so clinical staff could mark false positives, which fed back into weekly model retraining. After six weeks of live operation, false positive rate dropped from 12% to 3.1%.',
            ],
            [
                'step'  => 'Clinician triage UI and hospital rollout (weeks 14–22)',
                'body'  => 'Built the clinician dashboard with patient priority queue, 30-day vitals sparklines, alert history and one-click escalation to the on-call physician. Rolled out to three hospitals with dedicated training sessions. Gathered feedback from 24 nurses and 8 physicians across the pilot before the final production release.',
            ],
        ],

        'results' => [
            ['metric' => '−47%', 'label' => 'reduction in 30-day hospital readmissions'],
            ['metric' => '3 → 12','label' => 'hospitals expanded to within 6 months of launch'],
            ['metric' => '99.9%', 'label' => 'platform uptime across the first year'],
            ['metric' => '−68%', 'label' => 'reduction in daily clinical triage time per nurse'],
            ['metric' => '3.1%',  'label' => 'false positive rate (down from 12% at launch)'],
        ],

        'tech' => ['Python', 'FastAPI', 'PostgreSQL', 'AWS (HIPAA-eligible)', 'React', 'HL7 FHIR', 'Docker', 'Kubernetes', 'scikit-learn', 'Redis'],

        'testimonial' => [
            'quote'  => 'They modernized a decade-old codebase with zero downtime. Weekly demos kept everyone aligned and the rollout to 12 hospitals went off without surprises.',
            'author' => 'Folake Adeyemi',
            'role'   => 'Head of Engineering, CareSync Health',
            'image'  => '/assets/images/testimonial-3.jpg',
        ],
    ],

];
