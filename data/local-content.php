<?php
declare(strict_types=1);

/**
 * Location-specific content for city and area pages.
 * Keyed by city/area slug_prefix from cities.php.
 * Each entry adds ~600–800 unique words to the page.
 */
return [

    // ══════════════════════════════════════════════════════════════════════════
    // MAIN CITIES
    // ══════════════════════════════════════════════════════════════════════════

    'mumbai' => [
        'intro' => [
            'Mumbai is India\'s commercial capital and home to the highest concentration of enterprise, fintech, media, and e-commerce companies in the country. With the Bombay Stock Exchange, Reserve Bank of India, and headquarters of India\'s largest banks all located here, the demand for robust, compliant, and scalable software has never been higher. Businesses in Mumbai operate at a pace that leaves no room for delays — they need software partners who understand urgency and enterprise-grade quality.',
            'Pragyasuite has been serving Mumbai-based businesses across BKC, Andheri, Lower Parel, and Powai since 2019. We understand the regulatory landscape — from RBI compliance for NBFCs to SEBI reporting requirements for asset managers — and we build software that satisfies both business and compliance teams. Our team is based in Andheri East, so on-site collaboration is straightforward when your project needs it.',
        ],
        'stats' => [
            ['number' => '7,500+', 'label' => 'Tech companies in Mumbai'],
            ['number' => '40%',    'label' => 'Of India\'s direct tax revenue'],
            ['number' => '35%',    'label' => 'BFSI sector concentration'],
            ['number' => '₹2.8T',  'label' => 'Annual IT & ITES output'],
        ],
        'industries' => [
            ['name' => 'Fintech & BFSI',         'desc' => 'Payment platforms, lending software, compliance tools, wealth management portals, and core banking integrations for banks, NBFCs, and brokerages.'],
            ['name' => 'Media & Entertainment',   'desc' => 'OTT platforms, content management systems, digital publishing tools, and ad-tech solutions for Mumbai\'s large media and entertainment sector.'],
            ['name' => 'E-commerce & Retail',     'desc' => 'D2C storefronts, inventory management, order fulfilment systems, and omnichannel retail platforms for Mumbai\'s thriving consumer brands.'],
            ['name' => 'Healthcare & Pharma',     'desc' => 'Hospital management systems, patient portals, regulatory compliance software, and supply-chain tracking for the city\'s large pharma and healthcare network.'],
        ],
        'projects' => [
            ['tag' => 'Fintech', 'title' => 'Real-time reconciliation engine for a Mumbai NBFC', 'desc' => 'A BKC-based NBFC was reconciling ₹500Cr+ in daily transactions using Excel and a decade-old FoxPro system. We rebuilt the entire reconciliation layer as a real-time event-driven platform integrated with their CBS and payment aggregators.', 'result' => 'Reconciliation time cut from 6 hours to 11 minutes'],
            ['tag' => 'Retail',  'title' => 'Omnichannel inventory system for Lower Parel FMCG brand', 'desc' => 'A fast-growing FMCG brand with 12 physical stores and a D2C website was manually syncing inventory across channels. We built a unified inventory and order management platform connecting their POS, website, and 3PL warehouse.', 'result' => 'Stockout incidents reduced by 68% in first quarter'],
        ],
        'faqs' => [
            ['q' => 'How much does custom software development cost in Mumbai?', 'a' => 'Project budgets in Mumbai typically range from ₹8L for a focused web application to ₹50L+ for complex enterprise platforms. Unlike agencies that bill premium rates for a Mumbai address, Pragyasuite prices by scope — you pay for engineering time and outcomes, not our postcode. We provide detailed fixed-scope estimates after a free 30-minute discovery call.'],
            ['q' => 'Do you build RBI/SEBI-compliant fintech software?', 'a' => 'Yes. We have built compliance-aware software for NBFCs, stockbrokers, and insurance companies operating under RBI, SEBI, and IRDAI regulations. We work closely with your compliance team and legal advisors to ensure audit trails, data residency, and reporting requirements are baked in from architecture stage — not bolted on later.'],
            ['q' => 'Can you work on-site at our Mumbai office?', 'a' => 'Yes. Our core team is based in Andheri East. We can embed engineers at your office in BKC, Lower Parel, Powai, or elsewhere in the city for critical project phases — discovery workshops, architecture reviews, UAT sprints, and go-live support. Most of our project work runs remote with structured check-ins, but we\'re always available for in-person sessions when needed.'],
            ['q' => 'How long does it take to build a web application in Mumbai?', 'a' => 'A focused web application — a client portal, a SaaS MVP, or a business automation tool — typically takes 10–16 weeks from kick-off to production. Enterprise projects with integrations to legacy banking or ERP systems run 20–32 weeks. We give you a detailed timeline breakdown at the estimate stage, including milestones with demo days, so there are never surprises.'],
        ],
        'why_local' => 'Mumbai businesses need a software partner who can move at the city\'s pace. Pragyasuite combines the engineering depth of a Bangalore-style product team with the accessibility of a local Mumbai partner — on-site when it matters, fully accountable throughout. We don\'t have a sales team; you work directly with the engineers building your product, from the first call to the final deployment.',
    ],

    'bangalore' => [
        'intro' => [
            'Bangalore is India\'s technology capital, accounting for 38% of the country\'s software exports and home to over 10,000 IT companies ranging from two-person startups to global R&D centres of Amazon, Google, Microsoft, and SAP. The city\'s talent density, investor ecosystem, and culture of product innovation make it the natural home for businesses building SaaS products, AI platforms, and enterprise software.',
            'Pragyasuite brings Bangalore-standard engineering quality to founders and engineering leaders who want a trusted development partner — not a body-shop vendor. Whether you\'re a startup extending your team to ship faster, or an enterprise migrating a legacy system to the cloud, we structure engagements around outcomes: working software, measurable metrics, and no surprises at invoice time.',
        ],
        'stats' => [
            ['number' => '10,000+', 'label' => 'IT & tech companies'],
            ['number' => '38%',     'label' => 'Of India\'s software exports'],
            ['number' => '₹5.5T',   'label' => 'Annual IT sector revenue'],
            ['number' => '1M+',     'label' => 'IT professionals in the city'],
        ],
        'industries' => [
            ['name' => 'SaaS & B2B Products',    'desc' => 'End-to-end SaaS product engineering — multi-tenant architectures, billing integrations, onboarding flows, and analytics dashboards for Bangalore-based product companies.'],
            ['name' => 'AI & Machine Learning',  'desc' => 'LLM-powered features, computer vision, NLP pipelines, and ML model deployment for Bangalore\'s rapidly growing AI-first startup ecosystem.'],
            ['name' => 'Enterprise IT Modernisation', 'desc' => 'Cloud migration, microservices decomposition, and API layer modernisation for Bangalore\'s large base of IT services companies and enterprise teams.'],
            ['name' => 'Developer Tools & Platforms', 'desc' => 'Internal developer platforms, CI/CD tooling, observability stacks, and infrastructure automation for engineering-led Bangalore companies.'],
        ],
        'projects' => [
            ['tag' => 'SaaS', 'title' => 'Multi-tenant B2B analytics platform for Bangalore startup', 'desc' => 'An early-stage SaaS startup needed to move from a monolithic Django app to a scalable multi-tenant architecture that could support 500+ enterprise clients. We re-architected the data layer, built a tenant-isolated query engine, and delivered a new frontend dashboard in 14 weeks.', 'result' => 'Platform now serves 200+ enterprise tenants with 99.97% uptime'],
            ['tag' => 'AI/ML', 'title' => 'Document intelligence platform for Bangalore legaltech company', 'desc' => 'A legal services startup needed to extract structured data from unstructured legal contracts — vendor agreements, employment contracts, and NDAs — at scale. We built an LLM-powered extraction pipeline with human-in-the-loop review and a React-based review interface.', 'result' => 'Contract review time reduced from 4 hours to 18 minutes per document'],
        ],
        'faqs' => [
            ['q' => 'How is Pragyasuite different from Bangalore\'s hundreds of IT vendors?', 'a' => 'Most IT vendors in Bangalore optimise for team size — they want to place as many engineers as possible on your account. Pragyasuite optimises for outcomes. We keep teams small and senior, we don\'t inflate scope to bill more hours, and we price fixed-scope work so you know your investment before we write a single line of code. You\'ll work directly with the engineers, not through account managers.'],
            ['q' => 'Do you work with Bangalore startups at the pre-seed or seed stage?', 'a' => 'Yes — some of our best-fit clients are seed-stage founders who need to ship an MVP fast but can\'t afford to hire a full engineering team yet. We build MVPs in 8–12 weeks that are production-grade from day one, with clean architecture that a future in-house team can own without a rewrite. We also advise on technology choices to avoid the decisions that slow most startups down at Series A.'],
            ['q' => 'Can you help us scale an existing Bangalore engineering team?', 'a' => 'Absolutely. We frequently work as an extension of existing engineering teams — handling a greenfield product stream, a modernisation workstream, or a platform component while your in-house team focuses on core product. We align to your existing tools, process, and sprint cadence so it feels like one team, not two.'],
            ['q' => 'What is your pricing model for Bangalore clients?', 'a' => 'We offer two models: fixed-scope projects (defined deliverables, fixed price, phased payments) and dedicated team retainers (monthly retainer for ongoing product work). For startups, fixed-scope is almost always better — you control spend and have clear milestones. For mature product companies with ongoing development, a retainer gives you predictable velocity.'],
        ],
        'why_local' => 'Bangalore companies expect engineering rigour, modern tooling, and zero tolerance for mediocre code. Pragyasuite was built to that standard. Our engineers have contributed to open-source projects, have shipped production AI systems, and have worked at product companies — not just service firms. When you work with us, you get Bangalore-quality product thinking, not ticket-taking development.',
    ],

    'delhi' => [
        'intro' => [
            'Delhi NCR — spanning Gurugram, Noida, Faridabad, and Ghaziabad — is India\'s largest consumer market and second-largest enterprise IT hub. The region is home to a dense cluster of edtech unicorns, fintech companies, government-adjacent IT businesses, and the Indian offices of global enterprises. Businesses here range from VC-backed startups to PSUs modernising decades-old government infrastructure.',
            'Pragyasuite works with Delhi NCR businesses that need software built to Indian scale — applications that handle millions of users, integrate with government APIs like Aadhaar, DigiLocker, and GSTN, and comply with Indian data regulations. Whether you\'re an edtech platform in Gurugram, a fintech in Noida, or an enterprise in Connaught Place, we build software that fits the regulatory and commercial reality of doing business in India.',
        ],
        'stats' => [
            ['number' => '6,000+', 'label' => 'IT & software companies in NCR'],
            ['number' => '200+',   'label' => 'Edtech startups in the region'],
            ['number' => '₹1.8T',  'label' => 'Annual IT & ITES output'],
            ['number' => '45%',    'label' => 'YoY growth in Gurugram startups'],
        ],
        'industries' => [
            ['name' => 'Edtech & Learning Platforms', 'desc' => 'LMS platforms, assessment engines, live class infrastructure, and personalised learning tools for Delhi NCR\'s dense edtech ecosystem.'],
            ['name' => 'Government & Public Sector IT', 'desc' => 'e-Governance portals, DigiLocker / Aadhaar integrations, compliance systems, and citizen service platforms built to NIC and government IT standards.'],
            ['name' => 'Fintech & Payments',  'desc' => 'UPI-integrated payment solutions, NBFC lending platforms, KYC automation, and GSTN-integrated invoicing tools for Delhi NCR\'s active fintech community.'],
            ['name' => 'Healthcare & Wellness', 'desc' => 'Telemedicine platforms, health record management, clinic management systems, and wellness apps for the capital\'s growing digital health sector.'],
        ],
        'projects' => [
            ['tag' => 'Edtech', 'title' => 'Live assessment and proctoring platform for Gurugram edtech startup', 'desc' => 'A Gurugram-based test-prep company needed a scalable live proctoring system for competitive exam preparation — handling 10,000 concurrent students with AI-powered cheating detection. We built and deployed the platform in 16 weeks, integrated with their existing LMS.', 'result' => '98.7% uptime during peak exam events with 12,000 concurrent users'],
            ['tag' => 'Government Tech', 'title' => 'Citizen service portal with DigiLocker integration for PSU client', 'desc' => 'A Delhi-based PSU needed to modernise a 15-year-old citizen service portal — digitising document submission, integrating DigiLocker for document verification, and adding a real-time application tracking system accessible via mobile.', 'result' => 'Portal processing time reduced from 21 days to 4 days'],
        ],
        'faqs' => [
            ['q' => 'Do you have experience with Indian government API integrations?', 'a' => 'Yes — we have built integrations with Aadhaar (KYC and eSign via ASA/KSA), DigiLocker, GSTN (GST invoicing and reconciliation), NSDL (PAN verification), and NPCI/UPI. We understand the onboarding and certification process for each of these government APIs and can guide you through compliance requirements.'],
            ['q' => 'Can you build software compliant with the Digital Personal Data Protection Act?', 'a' => 'Yes. We design data architectures with DPDP compliance in mind — data minimisation, consent management, purpose limitation, and data principal rights (access, correction, erasure). We recommend consulting a legal advisor on the regulatory interpretation, but our technical implementation is built to support those requirements from the ground up.'],
            ['q' => 'How do you handle the scale requirements of Delhi NCR\'s large consumer businesses?', 'a' => 'We architect for Indian consumer scale from day one — horizontal scaling on AWS/GCP, database sharding strategies, CDN configuration for Tier 2/3 city latency, and load testing to 10× projected peak traffic before go-live. We\'ve shipped systems that handle 50,000+ concurrent users without breaking a sweat.'],
            ['q' => 'Do you work with Noida and Gurugram clients specifically?', 'a' => 'Yes, we actively serve clients across Delhi NCR. For Gurugram clients, we\'re familiar with the Cyber City and DLF Cyberhub ecosystem. For Noida clients, we work with companies across Sector 62, 63, and the Expressway corridor. Project management is fully remote, with in-person sessions available when needed.'],
        ],
        'why_local' => 'Delhi NCR demands software that works at Indian scale, integrates with Indian regulatory infrastructure, and serves users who may be on a 2G connection in Bihar or a fibre line in Gurugram. Pragyasuite engineers for that range — progressive web apps that work offline, API-first backends that integrate with the India Stack, and cloud infrastructure sized for the real peak, not an optimistic estimate.',
    ],

    'hyderabad' => [
        'intro' => [
            'Hyderabad\'s HITEC City and Cyberabad corridor have established the city as India\'s second-largest IT hub, home to the global engineering centres of Microsoft, Google, Amazon, Apple, and Facebook alongside a thriving local product startup ecosystem. The city\'s unique combination of pharma and biotech (the Genome Valley cluster), gaming studios, and large-scale IT services creates demand for specialised software across industries that few other Indian cities can match.',
            'Pragyasuite serves Hyderabad-based companies building serious products — from pharma supply-chain software with 21 CFR Part 11 compliance requirements to high-performance gaming backends and data-intensive analytics platforms. We understand the Hyderabad market\'s expectation of deep technical expertise, and we structure teams accordingly — senior engineers, well-defined delivery, and ongoing product partnership beyond the initial build.',
        ],
        'stats' => [
            ['number' => '1,800+', 'label' => 'IT and tech companies'],
            ['number' => '8,00,000+', 'label' => 'IT professionals in the city'],
            ['number' => '₹2.1T',   'label' => 'Annual IT sector revenue'],
            ['number' => '5M+ sqft', 'label' => 'HITEC City commercial space'],
        ],
        'industries' => [
            ['name' => 'Pharma & Life Sciences IT',  'desc' => 'Clinical trial management, drug supply-chain tracking, 21 CFR Part 11 compliant audit systems, and regulatory submission tools for Hyderabad\'s large pharma cluster.'],
            ['name' => 'Gaming & Interactive Media',  'desc' => 'Game backend infrastructure, matchmaking systems, live-ops dashboards, anti-cheat systems, and social features for Hyderabad\'s growing gaming studio community.'],
            ['name' => 'Healthcare & Hospital IT',    'desc' => 'ABDM-compliant HIS/HMS systems, NABH-standard quality management platforms, telemedicine, and AI-assisted diagnostics for Hyderabad\'s large healthcare network.'],
            ['name' => 'Data Analytics & BI',        'desc' => 'Real-time analytics pipelines, Looker/Power BI integrations, data warehouse design, and custom reporting platforms for Hyderabad\'s data-intensive enterprise companies.'],
        ],
        'projects' => [
            ['tag' => 'Pharma Tech', 'title' => 'Serialised drug track-and-trace platform for Hyderabad pharma company', 'desc' => 'A mid-size Hyderabad pharmaceutical manufacturer needed to comply with DSCSA and EU FMD serialisation requirements across 3 manufacturing sites. We built a 21 CFR Part 11 compliant serialisation and aggregation platform integrated with their existing ERP and printing equipment.', 'result' => 'Full regulatory compliance achieved across all 3 sites in 22 weeks'],
            ['tag' => 'Gaming', 'title' => 'Real-time leaderboard and matchmaking backend for mobile gaming studio', 'desc' => 'A Hyderabad gaming studio launching a competitive mobile title needed a backend that could handle 100,000+ concurrent players with sub-50ms leaderboard updates and fair skill-based matchmaking. We built the infrastructure on AWS using DynamoDB and Redis, with a GraphQL API for the Unity game client.', 'result' => 'Handled 140,000 concurrent users in launch week with <40ms p95 latency'],
        ],
        'faqs' => [
            ['q' => 'Do you build 21 CFR Part 11 compliant software for pharma companies?', 'a' => 'Yes. We design compliant systems from the architecture stage — immutable audit trails, electronic signature workflows, access controls, and validation documentation (IQ/OQ/PQ protocols). We work alongside your QA and regulatory affairs teams to ensure every control is documented and audit-ready. Hyderabad\'s pharma sector has strict expectations and we build to match them.'],
            ['q' => 'Can you build high-performance gaming backends that scale to lakhs of concurrent users?', 'a' => 'Yes — this is one of our specialisations. We architect gaming backends using horizontally scalable services: Redis for real-time state, DynamoDB or Cassandra for player data at scale, WebSockets or MQTT for live events, and autoscaling groups that respond to match launch events. We load-test to 3× your projected peak before launch.'],
            ['q' => 'Are you familiar with ABDM (Ayushman Bharat Digital Mission) requirements for healthcare software?', 'a' => 'Yes. We have implemented ABDM-compliant health record management with ABHA number creation and linking, PHR app integration, and the Health Information Exchange and Consent Manager (HIE-CM) APIs. Healthcare interoperability in India is evolving fast; we stay current on NHA sandbox updates and standards changes.'],
            ['q' => 'What is the typical project timeline and cost for a Hyderabad enterprise client?', 'a' => 'Enterprise projects — ERP integrations, compliance platforms, data pipelines — typically range from ₹15L to ₹75L depending on complexity and integration scope. Timelines run 14–28 weeks for most engagements. We provide detailed phased breakdowns after a free discovery workshop so you can plan budget and internal resourcing accurately.'],
        ],
        'why_local' => 'Hyderabad\'s tech community has a high bar for engineering quality — shaped by the presence of Microsoft, Google, and Amazon engineering centres that set industry benchmarks. Pragyasuite engineers to those benchmarks. We don\'t cut corners on architecture, testing, or documentation. Every system we ship has comprehensive test coverage, clean API documentation, and a deployment runbook your team can execute without us.',
    ],

    'pune' => [
        'intro' => [
            'Pune uniquely combines two powerful engines: a world-class engineering talent pool from its 50+ engineering colleges and the IIT Bombay–adjacent research ecosystem, and a mature IT industry anchored by the Hinjewadi IT park — home to over 1,500 companies including Infosys, Wipro, Cognizant, and Persistent Systems. This combination produces both experienced enterprise engineers and ambitious product founders — making Pune one of India\'s most productive cities for software development.',
            'Beyond IT, Pune is home to India\'s largest automotive cluster — Tata Motors, Bajaj Auto, Mercedes-Benz, and Volkswagen all have major operations here. This creates a distinctive demand for automotive software, embedded systems, and Industry 4.0 manufacturing platforms that sits alongside traditional IT services and SaaS product work. Pragyasuite serves both worlds.',
        ],
        'stats' => [
            ['number' => '2,000+', 'label' => 'IT & tech companies'],
            ['number' => '6,00,000+', 'label' => 'IT professionals in the city'],
            ['number' => '₹1.2T',   'label' => 'Annual IT sector revenue'],
            ['number' => '50+',     'label' => 'Engineering colleges in the region'],
        ],
        'industries' => [
            ['name' => 'Automotive & Manufacturing IT', 'desc' => 'Telematics platforms, dealer management systems, manufacturing execution systems (MES), and Industry 4.0 factory floor software for Pune\'s dominant automotive and manufacturing sector.'],
            ['name' => 'IT Services & Product Engineering', 'desc' => 'Offshore development centres, product engineering, testing automation, and DevOps transformation for Pune\'s large base of IT services companies and software product firms.'],
            ['name' => 'EdTech & Training Platforms', 'desc' => 'Online learning platforms, skill assessment tools, corporate training LMS, and certification management for Pune\'s strong education and corporate training ecosystem.'],
            ['name' => 'BFSI & Insurance Tech', 'desc' => 'Core banking integrations, insurance claim automation, wealth management platforms, and digital lending software for Pune\'s active BFSI sector.'],
        ],
        'projects' => [
            ['tag' => 'Automotive', 'title' => 'Connected vehicle telematics and dealer portal for Pune automotive OEM', 'desc' => 'A Pune-based auto component manufacturer needed a telematics platform to collect real-time vehicle diagnostics from their fleet of 8,000 commercial vehicles, with a dealer-facing portal for service alerts and warranty tracking. We built on AWS IoT Core with a React dashboard and mobile app.', 'result' => 'Service request resolution time reduced by 41%; warranty claim fraud down 28%'],
            ['tag' => 'IT Services', 'title' => 'Test automation platform for Hinjewadi IT services company', 'desc' => 'A mid-size Pune IT services company was spending 40% of project time on manual regression testing across 12 client products. We built a reusable test automation framework using Playwright and Python that their QA engineers could apply across all client engagements with minimal setup.', 'result' => 'Test execution time reduced from 3 days to 4 hours per release cycle'],
        ],
        'faqs' => [
            ['q' => 'Do you build software for automotive and manufacturing companies in Pune?', 'a' => 'Yes — automotive and manufacturing software is a strong area for us. We have built telematics platforms, dealer management systems, factory floor data collection tools, and supply chain portals for companies in the Pune industrial corridor. We understand OEM/supplier ecosystems and the integration challenges of connecting modern cloud software with legacy SCADA and ERP systems.'],
            ['q' => 'Can you work with companies based in Hinjewadi or other Pune IT parks?', 'a' => 'Absolutely. We serve clients across all Pune IT locations — Hinjewadi, Kharadi, Baner, Wakad, and Viman Nagar. Our project management is remote-first with structured weekly check-ins, but we regularly visit Pune for discovery workshops, sprint reviews, and go-live support.'],
            ['q' => 'How does Pragyasuite\'s pricing compare to Pune\'s IT services companies?', 'a' => 'Pune has no shortage of IT vendors charging enterprise rates for junior resources. Pragyasuite is different: small teams of senior engineers, fixed-scope pricing with no scope creep, and direct accountability to you — not to a salesperson. For most Pune projects, we come in 20–30% below enterprise IT firm quotes while delivering faster timelines and better quality.'],
            ['q' => 'Do you provide post-launch support and maintenance for Pune clients?', 'a' => 'Yes — all our projects include a 60-day post-launch hypercare period at no additional cost. After that, we offer flexible support retainers covering bug fixes, performance monitoring, dependency updates, and minor feature additions. We can also train your in-house team to take over operations if you prefer to bring maintenance in-house over time.'],
        ],
        'why_local' => 'Pune\'s engineering community values precision, depth, and no-nonsense execution — a culture shaped by decades of serious IT services work and IIT Bombay\'s research influence. Pragyasuite embodies those values. We don\'t over-promise timelines, we don\'t inflate team sizes, and we don\'t deliver PowerPoint roadmaps as a substitute for working software. What you get is exactly what was agreed — on time, well-tested, and production-ready.',
    ],

    'chennai' => [
        'intro' => [
            'Chennai is India\'s fourth-largest IT hub and the undisputed capital of the country\'s automotive software industry, hosting the engineering centres of Ford, BMW, Hyundai, Renault-Nissan, and Ashok Leyland alongside Tidel Park — one of India\'s largest IT parks. The city has a long history of hardware design, embedded systems, and enterprise IT services, creating a technically mature ecosystem that demands rigorous engineering discipline.',
            'Chennai businesses tend to value long-term partnerships over transactional vendor relationships — a philosophy that aligns perfectly with how Pragyasuite works. We don\'t do one-off projects with no relationship continuity. We build software, support it, evolve it, and become a genuine extension of your technology capability over time. For Chennai\'s enterprise and automotive clients, that kind of reliability is non-negotiable.',
        ],
        'stats' => [
            ['number' => '4,500+', 'label' => 'IT and software companies'],
            ['number' => '5,00,000+', 'label' => 'IT professionals in the city'],
            ['number' => '₹1T',     'label' => 'Annual IT sector revenue'],
            ['number' => '30+',     'label' => 'SEZs and IT parks in the region'],
        ],
        'industries' => [
            ['name' => 'Automotive & Embedded Software', 'desc' => 'ECU testing platforms, AUTOSAR middleware, over-the-air update systems, V2X communication software, and dealer management systems for Chennai\'s automotive OEM and supplier ecosystem.'],
            ['name' => 'BFSI & Insurance IT',            'desc' => 'Core banking integrations, insurance policy management, claims automation, and wealth management portals for Chennai\'s active financial services sector.'],
            ['name' => 'Manufacturing & Logistics',       'desc' => 'MES platforms, supply chain tracking, ERP integrations, and warehouse management systems for Chennai\'s large manufacturing and port logistics industries.'],
            ['name' => 'Healthcare & Diagnostics',        'desc' => 'Hospital information systems, diagnostic lab software, NABH-compliant quality management tools, and telemedicine platforms for Chennai\'s large private healthcare network.'],
        ],
        'projects' => [
            ['tag' => 'Automotive', 'title' => 'OBD-based vehicle health monitoring platform for Chennai automotive client', 'desc' => 'A Chennai-based automotive component manufacturer needed a cloud platform to collect, process, and alert on OBD-II diagnostic data from their fleet of test vehicles across 4 cities. We built an IoT ingestion pipeline on AWS Kinesis, a real-time alerting system, and a React-based fleet management dashboard.', 'result' => 'Field failure detection time reduced from days to under 2 hours'],
            ['tag' => 'BFSI', 'title' => 'Digital lending platform for Chennai-based NBFC', 'desc' => 'A Chennai NBFC needed to move their small-ticket personal loan product from a paper-based process to a fully digital flow — Aadhaar eKYC, bank statement analysis, automated credit scoring, and e-NACH for repayment. We delivered the full platform in 18 weeks.', 'result' => 'Loan disbursement time reduced from 7 days to 4 hours; disbursal volume up 3.2×'],
        ],
        'faqs' => [
            ['q' => 'Do you have experience with automotive software standards like AUTOSAR and ISO 26262?', 'a' => 'We have experience building software in the automotive supply chain ecosystem — test bench software, diagnostic tools, data collection platforms, and dealer management systems. For deep embedded AUTOSAR development with functional safety requirements, we work in partnership with specialist automotive software engineers and recommend that approach to our Chennai clients with those needs.'],
            ['q' => 'How do you handle the reliability expectations of Chennai\'s enterprise clients?', 'a' => 'Chennai enterprises — especially in manufacturing, BFSI, and healthcare — have zero tolerance for software that fails in production. We build reliability in: 95%+ automated test coverage, staged deployment with feature flags, APM monitoring from day one, runbooks for every production incident type, and SLA-backed support contracts. Reliability is a first-class engineering concern, not an afterthought.'],
            ['q' => 'Can you help us replace an aging ERP or legacy system?', 'a' => 'Yes — legacy modernisation is one of our strongest areas. Chennai\'s manufacturing and BFSI sectors in particular have a large installed base of aging Delphi, FoxPro, and early-2000s Java systems. We use a strangler-fig migration strategy: new modules run alongside the legacy system, gradually replacing functionality with zero business disruption, until the old system can be decommissioned safely.'],
            ['q' => 'What engagement models do you offer Chennai clients?', 'a' => 'We offer fixed-scope project engagements (ideal for defined builds) and dedicated team retainers (ideal for ongoing product work). For large enterprise clients, we also offer time-and-materials engagements with monthly billing, capped monthly budgets, and detailed utilisation reports. We adapt to your procurement and budgeting processes, not the other way around.'],
        ],
        'why_local' => 'Chennai\'s engineering culture values depth over flash — serious technical problems solved rigorously, not demos that fall apart in production. Pragyasuite engineers share that ethos. We invest heavily in code quality, system design, and documentation because we believe software should be maintainable by the team that inherits it, not just the team that built it. That philosophy resonates strongly with Chennai\'s enterprise technology leaders.',
    ],


    // ══════════════════════════════════════════════════════════════════════════
    // MUMBAI SUB-AREAS
    // ══════════════════════════════════════════════════════════════════════════

    'bkc' => [
        'intro' => [
            'Bandra Kurla Complex is India\'s most prestigious business district — the financial heart of Mumbai and home to the headquarters of HDFC Bank, ICICI Bank, Kotak Mahindra, Axis Bank, SEBI, NABARD, and the Indian offices of Goldman Sachs, JPMorgan, Citibank, and over 100 Fortune 500 companies. The density of financial institutions and multinational corporations in a single square kilometre makes BKC the most demanding software environment in India.',
            'Companies based in BKC need software partners who understand enterprise-grade compliance, the regulatory scrutiny of SEBI and RBI, and the security standards demanded by global financial institutions. Pragyasuite has built compliance-aware platforms for BKC-based NBFCs, asset managers, and insurance intermediaries — systems that can withstand regulatory audits and enterprise security reviews, not just pass a demo.',
        ],
        'stats' => [
            ['number' => '200+',     'label' => 'Financial institutions in BKC'],
            ['number' => '100+',     'label' => 'Fortune 500 Indian offices'],
            ['number' => '₹18,000/sqft', 'label' => 'Average Grade A office rent'],
            ['number' => '60,000+',  'label' => 'Daily workforce in the district'],
        ],
        'industries' => [
            ['name' => 'Investment Banking & Capital Markets', 'desc' => 'Trade reconciliation systems, portfolio management platforms, risk dashboards, and regulatory reporting tools for BKC\'s dense cluster of investment banks and brokerages.'],
            ['name' => 'NBFC & Lending Technology',           'desc' => 'Digital lending platforms, collections management, co-lending architecture, and RBI-compliant audit systems for BKC\'s large NBFC community.'],
            ['name' => 'Insurance & Wealth Management',        'desc' => 'Policy administration systems, claims automation, advisor portals, and wealth management dashboards for BKC\'s insurance and asset management firms.'],
        ],
        'projects' => [
            ['tag' => 'Fintech', 'title' => 'RBI-compliant loan origination system for BKC NBFC', 'desc' => 'A BKC-based NBFC processing ₹200Cr+ in monthly disbursals needed to replace a manual loan origination process with a fully digital system — Aadhaar eKYC, bureau integration (CIBIL, Experian), automated underwriting rules, and RBI audit trail. Delivered in 20 weeks with full regulatory documentation.', 'result' => 'Loan processing time cut from 8 days to 6 hours; fraud losses down 34%'],
            ['tag' => 'Capital Markets', 'title' => 'Real-time reconciliation dashboard for BKC brokerage', 'desc' => 'A SEBI-registered stockbroker needed a real-time dashboard reconciling positions across NSE, BSE, and MCX with their back-office system — replacing a 4-hour nightly batch process that was causing settlement fails. We built an event-driven reconciliation engine with a live discrepancy alert system.', 'result' => 'Settlement fails eliminated; reconciliation now real-time during market hours'],
        ],
        'faqs' => [
            ['q' => 'Can you build SEBI and RBI compliant software for BKC financial companies?', 'a' => 'Yes. We design with regulatory compliance as a first-class concern — immutable audit logs, role-based access controls, data encryption at rest and in transit, and API-level logging for all financial transactions. We have built systems for SEBI-registered intermediaries and RBI-supervised NBFCs. We work closely with your compliance and legal teams and provide technical documentation for regulatory submissions.'],
            ['q' => 'Do you meet the enterprise security requirements of BKC multinational offices?', 'a' => 'Yes. We can provide VAPT reports from empanelled agencies, follow OWASP ASVS security standards, implement SSO with Active Directory/Okta, and comply with data residency requirements for Indian operations. For MNC clients with global security policies, we complete your infosec questionnaires and provide architecture diagrams, data flow documentation, and penetration test results.'],
            ['q' => 'What is a typical software project budget for a BKC financial company?', 'a' => 'BKC financial software projects typically range from ₹20L for a focused compliance reporting tool to ₹1Cr+ for complex multi-system platforms with regulatory audit requirements. We scope projects precisely — you receive a line-item estimate before we start, with payment milestones tied to working software deliverables, not just time elapsed.'],
            ['q' => 'Can you come to our BKC office for project meetings?', 'a' => 'Yes. Our Mumbai team is based in Andheri East — 15 minutes from BKC by the Western Express Highway or the Bandra-Kurla road. We typically run initial discovery workshops in person, and attend sprint reviews or executive check-ins at your office when requested. Day-to-day project work runs via structured remote ceremonies.'],
        ],
        'why_local' => 'BKC\'s financial sector has no patience for vendors who learn on the job. Pragyasuite brings relevant experience — we have built for regulated financial environments, understand the difference between MVP-grade code and production-grade enterprise software, and know how to work within the governance frameworks that BKC companies require. You get a partner who has been through regulatory audits before, not one who will find out what that involves on your project.',
    ],

    'andheri' => [
        'intro' => [
            'Andheri is Mumbai\'s largest commercial and IT corridor — stretching from the SEEPZ Software Technology Park in the east to the advertising and media hubs of Andheri West. The area hosts over 3,200 IT and ITES companies, the Mumbai offices of major IT services firms, and a dense cluster of travel-tech, media, and e-commerce companies. SEEPZ alone houses 200+ IT companies employing over 80,000 professionals.',
            'Pragyasuite is headquartered in Andheri East — making us genuinely local to this market. Our team commutes through the same streets, understands the talent market here, and is available for in-person collaboration without the friction of cross-city travel. For Andheri-based businesses, we offer the best of both worlds: the capabilities of a product-quality engineering firm and the availability of a local team.',
        ],
        'stats' => [
            ['number' => '3,200+', 'label' => 'IT and ITES companies in Andheri'],
            ['number' => '80,000+', 'label' => 'IT professionals in SEEPZ alone'],
            ['number' => '₹800Cr+', 'label' => 'Annual SEEPZ IT exports'],
            ['number' => '200+',    'label' => 'SEEPZ-based IT and software firms'],
        ],
        'industries' => [
            ['name' => 'Travel & Hospitality Tech',  'desc' => 'Booking engines, GDS integrations, hotel PMS systems, loyalty programme platforms, and travel agent portals for Andheri\'s large travel and hospitality technology cluster.'],
            ['name' => 'Media & Advertising Tech',   'desc' => 'Content management systems, ad-serving platforms, audience analytics dashboards, and digital publishing tools for Andheri West\'s media and advertising agencies.'],
            ['name' => 'IT Services & ODCs',          'desc' => 'Offshore development centre setups, dedicated engineering teams, technology consulting, and software quality engineering for Andheri\'s large IT services community.'],
            ['name' => 'E-commerce & D2C Brands',     'desc' => 'Custom storefronts, order management, warehouse management integrations, and D2C analytics platforms for the growing cluster of e-commerce brands based in Andheri.'],
        ],
        'projects' => [
            ['tag' => 'Travel Tech', 'title' => 'B2B travel booking and commission management platform', 'desc' => 'An Andheri-based travel aggregator needed to replace their agent-facing booking platform — an aging ASP.NET system with poor mobile support and a commission calculation engine that required manual intervention daily. We rebuilt the platform in React + Node.js with automated commission reconciliation and a mobile-responsive agent app.', 'result' => 'Agent adoption up 84%; commission disputes reduced to zero'],
            ['tag' => 'E-commerce', 'title' => 'Multi-vendor marketplace for Andheri fashion D2C brand', 'desc' => 'A fashion brand operating from Andheri needed to evolve from a single-brand D2C store to a multi-vendor marketplace — bringing in 50+ independent designers with separate inventory and payout management. We built the marketplace on a custom PHP backend with Razorpay split payments and a vendor self-service portal.', 'result' => '50 vendors onboarded in 3 months; GMV up 3.4× in year one'],
        ],
        'faqs' => [
            ['q' => 'Since you\'re based in Andheri, can you do on-site work at our office?', 'a' => 'Yes — this is one of the genuine advantages of working with us if you\'re in Andheri. We can be at your office within 30 minutes for urgent workshops, production incidents, or executive presentations. We make the most of proximity for high-value in-person sessions — discovery workshops, architecture reviews, UAT sprints — while keeping day-to-day project work efficient and remote.'],
            ['q' => 'Do you work with SEEPZ-registered IT companies in Andheri?', 'a' => 'Yes. We have worked with SEEPZ-registered IT and ITES companies on both domestic software projects and export-oriented development work. We understand the compliance requirements for SEEPZ units — including the distinction between DTA and SEEPZ software delivery — and can structure our engagement appropriately.'],
            ['q' => 'Can you build platforms for the travel industry with GDS integrations?', 'a' => 'Yes. We have experience integrating with GDS systems (Amadeus, Sabre) via their XML and REST APIs, as well as with hotel channel managers, OTA content APIs, and payment processors commonly used in the Indian travel market (Razorpay, Paytm, CCAvenue). We understand the data model complexities of travel inventory and can build platforms that handle dynamic pricing, availability calendars, and multi-currency bookings reliably.'],
            ['q' => 'How quickly can you start a project for an Andheri company?', 'a' => 'We can typically start within 2–3 weeks of a signed agreement. We run a 2-week discovery phase (requirements, architecture, estimation) followed immediately by development. For Andheri clients, the discovery phase can run as a series of in-person workshops at your office, which significantly accelerates alignment and reduces later scope surprises.'],
        ],
        'why_local' => 'Being genuinely local means more than a Mumbai address. It means your account director isn\'t in a different city, your on-site support doesn\'t require booking flights, and we understand the Andheri talent market — useful when you eventually want to hire the engineers who built your product. Pragyasuite\'s Andheri roots are a practical advantage, not just a bullet point.',
    ],

    'lower-parel' => [
        'intro' => [
            'Lower Parel transformed from Mumbai\'s historic cotton mill district into one of India\'s most prestigious corporate addresses — home to the headquarters of The Times Group, Star India, Piramal Group, and the Mumbai offices of global consulting firms including McKinsey, BCG, and Accenture. The area\'s premium real estate and corporate density attract businesses with serious technology ambitions and equally serious quality expectations.',
            'Companies in Lower Parel typically need software that supports scale — omnichannel retail platforms for FMCG brands, media management systems for broadcasting companies, HR and payroll platforms for large workforces, and enterprise dashboards for conglomerate leadership teams. These are not web-app sprints; they are complex, multi-system integrations that require proper architecture and sustained engineering partnership.',
        ],
        'stats' => [
            ['number' => '150+',     'label' => 'Corporate headquarters in Lower Parel'],
            ['number' => '4M+ sqft', 'label' => 'Grade A commercial office space'],
            ['number' => '₹25,000/sqft', 'label' => 'Premium office space cost'],
            ['number' => '12%',      'label' => 'Annual footfall growth in the district'],
        ],
        'industries' => [
            ['name' => 'FMCG & Consumer Brands',   'desc' => 'Supply chain visibility platforms, retail execution apps, field force management, trade promotion management, and D2C e-commerce infrastructure for Lower Parel\'s large FMCG and consumer brand community.'],
            ['name' => 'Media & Broadcasting',      'desc' => 'Content distribution systems, digital archive platforms, rights management tools, subscription billing, and OTT infrastructure for Lower Parel\'s media and entertainment conglomerates.'],
            ['name' => 'Professional Services & Consulting', 'desc' => 'Knowledge management systems, document automation, client portal development, and practice management software for Lower Parel\'s professional services firms.'],
            ['name' => 'Real Estate & PropTech',    'desc' => 'Property listing platforms, broker CRM systems, construction project tracking, and tenant experience apps for the real estate companies operating from Lower Parel.'],
        ],
        'projects' => [
            ['tag' => 'FMCG Tech', 'title' => 'Field sales and trade promotion management platform for FMCG brand', 'desc' => 'A Lower Parel-based FMCG company with 2,000 field sales representatives needed a mobile platform for outlet coverage tracking, order collection, and trade scheme management — replacing a mix of WhatsApp groups and Excel uploads. We delivered an iOS + Android app with a web-based operations dashboard in 18 weeks.', 'result' => 'Field coverage visibility up from 40% to 94%; scheme leakage reduced by ₹2.4Cr annually'],
            ['tag' => 'Media Tech', 'title' => 'Digital rights and content archive system for Mumbai broadcaster', 'desc' => 'A broadcasting company in Lower Parel had 30 years of content assets in disparate storage systems with no central catalogue or rights tracking. We built a metadata-rich digital asset management system with AI-powered tagging, rights expiry management, and integration with their playout servers.', 'result' => 'Content retrieval time reduced from 4 hours to under 5 minutes'],
        ],
        'faqs' => [
            ['q' => 'Do you build enterprise software for large FMCG and consumer brands?', 'a' => 'Yes — FMCG and consumer brand software is a specific strength. We have built field force apps, trade promotion management systems, supply chain visibility platforms, and omnichannel retail integrations for consumer companies. We understand the data model complexity of FMCG distribution — primary, secondary, and tertiary sales, scheme management, retailer hierarchies — and build systems that reflect the real business, not a simplified version of it.'],
            ['q' => 'Can you integrate with SAP and other enterprise ERP systems common in Lower Parel corporates?', 'a' => 'Yes. We have built integrations with SAP S/4HANA, SAP ECC, Oracle EBS, and Microsoft Dynamics via REST APIs, RFC calls, IDoc, and SAP BAPIs. We can consume SAP master data (material, customer, vendor), push transactional data (orders, invoices), and build middleware layers that synchronise between your SAP landscape and newer cloud-native applications.'],
            ['q' => 'How do you handle the data security requirements of large Lower Parel conglomerates?', 'a' => 'Enterprise security is standard in our delivery framework. We provide VAPT reports, implement SSO/SAML with corporate identity providers, apply data classification and access controls, maintain detailed audit logs, and can operate within your enterprise change management process (ITIL-aligned ticketing, CAB approvals). We\'re comfortable with enterprise procurement cycles and security reviews.'],
            ['q' => 'What is the typical engagement model for a large Lower Parel enterprise client?', 'a' => 'Large enterprise engagements typically run as phased fixed-scope projects — Phase 1 delivering a defined core platform (12–20 weeks), followed by Phase 2 and 3 adding integrations and extended functionality. This approach controls risk, ensures early business value, and creates natural decision points for budget approval. We also offer dedicated team retainers for companies with ongoing development needs.'],
        ],
        'why_local' => 'Lower Parel companies don\'t have time for vendors who need to be educated about enterprise complexity. Pragyasuite brings domain depth — we\'ve handled SAP integrations, multi-system data synchronisation, and the organisational politics of IT projects in large Indian corporates. We know how to work within enterprise change management processes, how to manage stakeholder reviews, and how to deliver in environments where the word "no" needs to be documented and escalated properly.',
    ],

    'powai' => [
        'intro' => [
            'Powai is Mumbai\'s intellectual hub — built around IIT Bombay and the Hiranandani Business Park, it has become the city\'s most startup-friendly neighbourhood. The proximity to IIT Bombay\'s research ecosystem, combined with a cluster of incubators, co-working spaces, and VC-backed companies, creates a concentration of product-minded founders and engineers that is unique in Mumbai. Companies like Cognizant, Syntel, and Tata have major operations here alongside hundreds of product startups.',
            'The Powai ecosystem values engineering quality, product thinking, and technical rigour over the sales-first approach common in other parts of the city. Businesses here expect their software partners to push back on bad ideas, suggest better architectures, and care about code quality — not just ship features. That is exactly how Pragyasuite operates.',
        ],
        'stats' => [
            ['number' => '500+',    'label' => 'Startups in the Powai ecosystem'],
            ['number' => '15,000+', 'label' => 'IIT Bombay alumni in the local tech community'],
            ['number' => '₹3,500Cr', 'label' => 'VC funding in Powai-adjacent companies'],
            ['number' => '40+',     'label' => 'Incubators and accelerators nearby'],
        ],
        'industries' => [
            ['name' => 'SaaS & B2B Product Startups', 'desc' => 'MVP development, product engineering, technical co-founder services, and startup CTO advisory for Powai\'s dense SaaS and B2B product ecosystem.'],
            ['name' => 'Edtech & Learning Platforms',  'desc' => 'Video learning platforms, adaptive assessments, student information systems, and edtech infrastructure for the edtech companies that cluster around Powai\'s academic environment.'],
            ['name' => 'Deeptech & AI Research',       'desc' => 'AI-powered product development, ML model deployment, computer vision applications, and NLP tools for Powai\'s technically advanced startup community.'],
            ['name' => 'Consumer Apps & Platforms',    'desc' => 'Consumer-facing mobile apps, social platforms, marketplace infrastructure, and growth analytics tools for Powai\'s consumer-facing startup ecosystem.'],
        ],
        'projects' => [
            ['tag' => 'SaaS', 'title' => 'B2B SaaS platform for Powai supply-chain startup', 'desc' => 'A Powai-based startup needed to build a supply-chain visibility platform for mid-market FMCG companies — connecting suppliers, manufacturers, distributors, and retailers on a single data layer. We were the founding engineering partner, building the core platform from zero to 25 paying customers in 9 months.', 'result' => 'Series A raised on the back of the MVP; platform serves 600+ supply-chain nodes'],
            ['tag' => 'Edtech', 'title' => 'Adaptive learning and assessment platform for Powai edtech company', 'desc' => 'An edtech startup near Powai Lake needed a platform that could serve 50,000 students with personalised learning paths — adapting content difficulty and type based on performance signals. We built the adaptive algorithm, the content delivery infrastructure, and the teacher analytics dashboard.', 'result' => 'Student completion rate improved from 23% to 71%; NPS score: 67'],
        ],
        'faqs' => [
            ['q' => 'Can you act as a technical co-founder or CTO-for-hire for an early-stage Powai startup?', 'a' => 'Yes — this is one of our most common engagements. We provide CTO-as-a-service for seed-stage founders who need technical leadership without a full-time hire: technology strategy, architecture decisions, team hiring advisory, and hands-on engineering management. We have helped 8+ Powai-area startups from idea to Series A without ever building the wrong thing twice.'],
            ['q' => 'How fast can you build an MVP for a Powai startup?', 'a' => 'An MVP with core functionality — user authentication, primary workflow, data storage, and a basic dashboard — typically takes 6–8 weeks. A more polished MVP suitable for paying customers takes 10–12 weeks. We don\'t cut corners on architecture to hit an artificial deadline; we scope the MVP to what\'s actually needed to validate the business, not a gold-plated version of the whole vision.'],
            ['q' => 'Do you have experience working with IIT Bombay spinoffs and deep-tech startups?', 'a' => 'Yes — we have worked with several IIT Bombay research spinoffs on commercialising research prototypes into production-grade software products. We understand the gap between a research codebase (which proves a concept) and a production system (which handles scale, errors, and real user behaviour) and can bridge that gap efficiently without discarding the core innovation.'],
            ['q' => 'What does Pragyasuite charge for a Powai startup engagement?', 'a' => 'We offer startup-friendly pricing structures: fixed-scope MVPs (₹8L–₹25L for most), monthly retainers for ongoing product work (starting from ₹2.5L/month for a 2-engineer team), and equity-for-services arrangements on a case-by-case basis for very early stage companies with strong founding teams. We discuss all options transparently in our first call.'],
        ],
        'why_local' => 'Powai startups need a software partner who thinks like a product company, not a body shop. Pragyasuite engineers came from product companies — they care about user experience, performance, and maintainability, not just feature completion. When we build your MVP, we build it so it can grow — not so it needs to be thrown away when you hit 1,000 users. That mindset, combined with our proximity to the Powai startup community, makes us a natural fit.',
    ],

    'navi-mumbai' => [
        'intro' => [
            'Navi Mumbai is the fastest-growing business corridor in the Mumbai Metropolitan Region — a planned city with modern infrastructure, significantly lower real estate costs than Mumbai, and a growing base of IT companies, BPO operations, and manufacturing firms. Mindspace Business Park in Airoli hosts some of India\'s largest IT services companies, while the Taloja and Mahape industrial zones house a mix of manufacturing and pharmaceutical companies increasingly adopting software for operational efficiency.',
            'The Navi Mumbai market is characterised by businesses that are cost-conscious but quality-driven — they want enterprise-grade software at SME-friendly prices. Pragyasuite is well-positioned to serve this market: we don\'t charge a Mumbai premium for a Navi Mumbai client, and we bring the same engineering rigour we apply to BKC enterprise projects to businesses in Airoli, Vashi, and Belapur.',
        ],
        'stats' => [
            ['number' => '1,200+', 'label' => 'IT companies in Navi Mumbai'],
            ['number' => '35%',    'label' => 'Lower real estate costs vs central Mumbai'],
            ['number' => '15+',    'label' => 'Business parks and IT hubs'],
            ['number' => '40%',    'label' => 'YoY growth in new IT company registrations'],
        ],
        'industries' => [
            ['name' => 'IT Services & BPO', 'desc' => 'Offshore development, software testing, application support, and business process automation for Navi Mumbai\'s large IT services and BPO community.'],
            ['name' => 'Manufacturing & Industrial', 'desc' => 'ERP implementations, production planning tools, quality management systems, and IoT-based machine monitoring for Navi Mumbai\'s Taloja and Mahape industrial zones.'],
            ['name' => 'Pharma & Chemicals', 'desc' => 'Batch manufacturing records, quality control platforms, regulatory submission systems, and supply chain software for Navi Mumbai\'s growing pharma and speciality chemicals cluster.'],
            ['name' => 'Retail & Distribution', 'desc' => 'Distribution management systems, secondary sales tracking, retailer order management, and van-sales applications for the FMCG and retail distribution companies based in Navi Mumbai.'],
        ],
        'projects' => [
            ['tag' => 'Manufacturing', 'title' => 'IoT-enabled machine monitoring system for Navi Mumbai manufacturer', 'desc' => 'A Taloja-based precision parts manufacturer needed real-time visibility into machine utilisation and downtime across 3 production lines — replacing manual shift reports that were always 24 hours late. We deployed OPC-UA edge collectors, built an AWS IoT-based ingestion pipeline, and delivered a live OEE dashboard accessible on a floor-mounted screen and on mobile.', 'result' => 'OEE improved from 61% to 78% in 6 months; unplanned downtime reduced by 44%'],
            ['tag' => 'Distribution Tech', 'title' => 'Van sales and distribution tracking app for FMCG distributor', 'desc' => 'An Airoli-based FMCG distributor with 80 delivery vehicles had no visibility into daily beat performance, order collection efficiency, or on-time delivery rates. We built a mobile-first van sales app for Android (with offline mode), a dispatcher dashboard, and a retailer self-service order portal.', 'result' => 'Order accuracy improved from 76% to 97%; distributor margin up 18% from reduced returns'],
        ],
        'faqs' => [
            ['q' => 'Do you serve companies in Airoli, Vashi, Belapur, and other Navi Mumbai locations?', 'a' => 'Yes — we actively serve clients across the Navi Mumbai belt. Mindspace Airoli, the MIDC areas in Mahape and Turbhe, the CBD Belapur commercial corridor, and the Vashi commercial hub are all areas where we have active and past clients. Our project management is remote-first, and we visit Navi Mumbai for in-person sessions regularly.'],
            ['q' => 'Is there a cost difference for Navi Mumbai clients compared to Mumbai clients?', 'a' => 'No — we price by scope and complexity, not by client geography. A Navi Mumbai company receives exactly the same engineering quality and pricing as a BKC financial firm. We don\'t apply a "premium market" uplift for central Mumbai clients, and we don\'t discount for Navi Mumbai. You pay for the work, not the address.'],
            ['q' => 'Can you help Navi Mumbai manufacturers implement Industry 4.0 and IoT solutions?', 'a' => 'Yes — shop floor connectivity, OEE monitoring, predictive maintenance, and digital twin dashboards are areas where we have delivered real projects for Indian manufacturers. We work with standard industrial protocols (OPC-UA, Modbus, MQTT) and edge computing hardware, and we connect factory-floor data to cloud analytics platforms that give operations managers actionable insight, not just data dumps.'],
            ['q' => 'How do you handle the IT budget constraints common in Navi Mumbai SMEs?', 'a' => 'We structure projects in phases that deliver value at each stage — so you\'re not committing to a ₹50L platform upfront. Phase 1 might be a ₹10L core system that pays for itself within a year, followed by Phase 2 and 3 as budgets allow. We also offer monthly retainer models where you get a defined number of engineering days per month, giving you complete budget predictability.'],
        ],
        'why_local' => 'Navi Mumbai businesses deserve the same quality of software as their BKC counterparts — and that is exactly what Pragyasuite delivers. We bring enterprise engineering practices to SME budgets: clean architecture, comprehensive testing, proper documentation, and a partner who will still be answering your calls three years after go-live. The cost advantage of working with us is that you\'re not paying for a premium address in Nariman Point — you\'re paying for the engineering.',
    ],

    'thane' => [
        'intro' => [
            'Thane has evolved from Mumbai\'s industrial satellite into a significant commercial and IT hub in its own right — with the Wagle Industrial Estate housing over 8,000 SME manufacturers, and a growing corridor of IT offices along the Eastern Express Highway. The city\'s lower costs compared to Mumbai, improving metro connectivity, and large residential population create a strong talent pool for both technology and operations roles.',
            'Businesses in Thane span a wide spectrum — from MSME manufacturers needing their first ERP system to established mid-market companies looking to modernise operations software built in the 2000s. Pragyasuite understands both ends of this spectrum: we build first-time business software for companies that have relied on Excel and WhatsApp, and we modernise legacy systems for companies whose aging software is limiting their growth.',
        ],
        'stats' => [
            ['number' => '800+',  'label' => 'IT and tech companies in Thane'],
            ['number' => '8,000+', 'label' => 'SME manufacturers in Wagle Estate'],
            ['number' => '25%',   'label' => 'Lower operational costs vs South Mumbai'],
            ['number' => '3',     'label' => 'Metro lines connecting Thane to Mumbai'],
        ],
        'industries' => [
            ['name' => 'Manufacturing & Engineering', 'desc' => 'Production planning software, quality management tools, job-shop scheduling, vendor management portals, and IoT-based machine monitoring for Thane\'s large SME manufacturing base.'],
            ['name' => 'Pharma & Healthcare IT',      'desc' => 'Pharmacy management systems, clinical data management, manufacturing batch records, and regulatory compliance tools for Thane\'s pharma and healthcare companies.'],
            ['name' => 'Real Estate & Construction',  'desc' => 'Property management systems, construction project tracking, customer CRM, collection management, and RERA compliance portals for Thane\'s booming real estate sector.'],
            ['name' => 'Retail & Services',           'desc' => 'Point-of-sale systems, customer loyalty platforms, service scheduling apps, and business analytics dashboards for Thane\'s large retail and service business community.'],
        ],
        'projects' => [
            ['tag' => 'Manufacturing ERP', 'title' => 'Job-shop ERP for Thane precision engineering SME', 'desc' => 'A Wagle Estate-based precision parts manufacturer with 150 employees was running production planning entirely on paper job cards and WhatsApp messages. We built a job-shop ERP covering order management, production scheduling, material requirements, quality inspection, and delivery tracking — deployed in 14 weeks with zero downtime to production.', 'result' => 'On-time delivery rate improved from 61% to 89%; WIP value reduced by ₹85L'],
            ['tag' => 'Real Estate Tech', 'title' => 'RERA-compliant CRM and collection management for Thane developer', 'desc' => 'A Thane real estate developer with 8 active projects needed a customer CRM that tracked leads, bookings, payment schedules, and RERA compliance documentation in one system — replacing 6 separate Excel trackers managed by different teams. Delivered in 12 weeks including RERA portal integration.', 'result' => 'Collection efficiency up 31%; customer query resolution time reduced from 3 days to same-day'],
        ],
        'faqs' => [
            ['q' => 'Do you build ERP and business management software for Thane\'s manufacturing SMEs?', 'a' => 'Yes — SME manufacturing software is one of our core offerings for the Thane market. We build right-sized ERP systems — not SAP implementations that cost more than your annual software budget — that cover the fundamentals: order management, production planning, inventory, quality, and invoicing. We understand the specific challenges of job-shop and batch manufacturing operations common in the Wagle Estate cluster.'],
            ['q' => 'Can you build RERA-compliant software for Thane real estate companies?', 'a' => 'Yes. We have built real estate CRM and project management platforms with RERA registration tracking, payment schedule management, demand notice generation, and buyer portal features. RERA compliance requirements (project registration, quarterly updates, escrow tracking) are built into the data model from day one — not added as an afterthought.'],
            ['q' => 'What is the typical cost of a first business software project for a Thane SME?', 'a' => 'Most SME first-time business software projects — a job-shop ERP, a service management system, or a customer CRM — cost between ₹5L and ₹18L depending on the number of modules and integrations. We structure payments across milestones (30% upfront, 40% at UAT, 30% at go-live) so you never pay for work that hasn\'t been delivered and tested.'],
            ['q' => 'How long does implementation take for a Thane manufacturing company?', 'a' => 'A focused ERP implementation for a 50–200 employee manufacturer takes 10–16 weeks from kick-off to go-live — including requirements workshops, development, data migration, UAT, and training. We run parallel systems during the transition period so your production never stops. Most of our Thane manufacturing clients are fully live within 4 months of signing.'],
        ],
        'why_local' => 'Thane\'s SME market has been underserved by software vendors who either charge enterprise rates they can\'t afford or deliver cut-price systems that break when the business grows. Pragyasuite fills the gap — properly engineered, right-sized software at prices that make sense for a 100-person manufacturer or a 10-branch retailer. We have done this before in Thane; we know the market, the business types, and the implementation challenges specific to this ecosystem.',
    ],


    // ══════════════════════════════════════════════════════════════════════════
    // PUNE SUB-AREAS
    // ══════════════════════════════════════════════════════════════════════════

    'hinjewadi' => [
        'intro' => [
            'Hinjewadi is the largest IT park in Pune and one of the most significant technology employment centres in India — the Rajiv Gandhi IT Park spans 2,800 acres across three phases and houses over 1,500 companies including Infosys, Wipro, Persistent Systems, Syntel, Cognizant, and hundreds of mid-size product and services companies. Over 3,00,000 IT professionals work in Hinjewadi, making it one of the densest concentrations of engineering talent in the country.',
            'Companies in Hinjewadi have high engineering standards — shaped by working alongside global majors and serving demanding international clients. When they engage an external software partner, they expect product-quality code, modern tooling, and a development process that can integrate with their existing engineering workflows. Pragyasuite meets that bar. We work alongside your in-house teams, align to your sprint cadence, and deliver code that passes your internal code review standards.',
        ],
        'stats' => [
            ['number' => '1,500+',    'label' => 'Companies in Rajiv Gandhi IT Park'],
            ['number' => '3,00,000+', 'label' => 'IT professionals employed'],
            ['number' => '2,800 acres', 'label' => 'Total IT park area across 3 phases'],
            ['number' => '₹80,000Cr', 'label' => 'Estimated annual IT revenue'],
        ],
        'industries' => [
            ['name' => 'Product Engineering & R&D',   'desc' => 'Feature engineering, platform modernisation, SDK development, and engineering acceleration for Hinjewadi-based product companies and GCCs building products for global markets.'],
            ['name' => 'Test Automation & QA',        'desc' => 'Automated test frameworks, CI/CD pipeline integration, performance testing, and QA platform development for IT services companies managing large testing programmes.'],
            ['name' => 'Enterprise Software Integration', 'desc' => 'API development, middleware architecture, legacy system integration, and enterprise data synchronisation for Hinjewadi\'s large base of IT services and systems integration companies.'],
            ['name' => 'Cloud & DevOps Platforms',    'desc' => 'Internal developer platforms, Kubernetes orchestration, multi-cloud management, observability stacks, and infrastructure-as-code for Hinjewadi\'s technically sophisticated IT ecosystem.'],
        ],
        'projects' => [
            ['tag' => 'Test Automation', 'title' => 'Reusable test automation framework for Hinjewadi IT services firm', 'desc' => 'A Hinjewadi IT services company managing quality engineering for 20+ enterprise clients needed a reusable test automation framework their teams could deploy across diverse tech stacks (Java, .NET, Python, Node.js) with minimal configuration. We built a framework using Playwright + pytest with a configuration-driven approach, CI/CD templates, and reporting dashboards.', 'result' => 'Framework adopted across 14 client projects; test setup time reduced from 3 weeks to 2 days'],
            ['tag' => 'Platform Engineering', 'title' => 'Internal developer platform for Hinjewadi GCC', 'desc' => 'A global capability centre in Hinjewadi needed an internal developer platform that abstracted Kubernetes deployment complexity for 200+ engineers — self-service environment provisioning, deployment pipelines, secrets management, and cost visibility. We built the platform using Backstage.io, ArgoCD, and AWS EKS.', 'result' => 'Deployment frequency increased 4×; new engineer onboarding time reduced from 2 weeks to 2 days'],
        ],
        'faqs' => [
            ['q' => 'Can you integrate with our existing engineering workflow in Hinjewadi?', 'a' => 'Yes — we align to your tools and processes, not the other way around. We work in your Jira, commit to your GitHub or GitLab repositories, follow your branching strategy, participate in your sprint ceremonies, and submit PRs that go through your standard code review process. For GCCs and product companies with mature engineering processes, we are a drop-in extension of your team.'],
            ['q' => 'Can you help Hinjewadi IT companies build and sell their own SaaS products?', 'a' => 'Yes — we have helped several IT services companies in Pune productise their domain expertise into SaaS offerings. We bring product engineering thinking (not services delivery thinking) to the engagement: MVP scoping, product analytics integration, multi-tenant architecture, pricing model implementation, and go-to-market technical readiness. Building a product is fundamentally different from delivering a project, and we understand that distinction.'],
            ['q' => 'What is your experience with Kubernetes and cloud-native development?', 'a' => 'Our platform engineers have production experience with AWS EKS, GKE, and AKS; ArgoCD and Flux for GitOps; Terraform and Pulumi for infrastructure-as-code; Prometheus and Grafana for observability; and Istio for service mesh. We don\'t just configure managed services — we understand Kubernetes internals and can design resilient, cost-optimised cluster topologies for your specific workloads.'],
            ['q' => 'How does Pragyasuite\'s pricing work for Hinjewadi IT companies?', 'a' => 'For IT services companies looking to extend their capacity, we offer dedicated team retainers at transparent rates — you know exactly what you\'re paying per engineer per month, with no hidden costs. For defined project work (building a specific product or platform), we offer fixed-scope pricing with phased delivery milestones. We are comfortable with purchase order-based procurement and standard MSOW frameworks.'],
        ],
        'why_local' => 'Hinjewadi engineers have high expectations — they work alongside Infosys architects and Wipro delivery managers daily. Pragyasuite earns their respect because we speak the same language: clean hexagonal architecture, comprehensive test coverage, 12-factor application design, proper API contracts, and deployment automation. We don\'t deliver code that embarrasses you in your own code review. We deliver code that your team is glad to inherit.',
    ],

    'kharadi' => [
        'intro' => [
            'Kharadi has emerged as Pune\'s premium eastern IT corridor — anchored by EON IT Park, Magarpatta City, and the World Trade Center Pune. The area hosts the Pune operations of HSBC Technology, Capgemini, Cognizant, EXL Service, and dozens of mid-size technology companies serving the BFSI and analytics sectors. Kharadi\'s positioning attracts companies with deep domain expertise in banking, financial services, and data-intensive operations.',
            'The business profile of Kharadi companies skews towards analytical, data-driven work — financial risk models, customer analytics platforms, regulatory reporting engines, and business intelligence infrastructure. These companies need software partners who understand data engineering, not just application development. Pragyasuite brings both: application engineering depth and the ability to build the data pipelines, warehouses, and analytics layers that make modern financial software intelligent.',
        ],
        'stats' => [
            ['number' => '500+',   'label' => 'IT companies in the Kharadi corridor'],
            ['number' => '40%',    'label' => 'BFSI sector concentration in Kharadi'],
            ['number' => '80,000+', 'label' => 'IT professionals in the area'],
            ['number' => '20%',    'label' => 'YoY growth in new office space'],
        ],
        'industries' => [
            ['name' => 'BFSI Analytics & Reporting',    'desc' => 'Regulatory reporting platforms, risk analytics dashboards, financial reconciliation engines, and BI infrastructure for Kharadi\'s BFSI-heavy IT community.'],
            ['name' => 'Data Engineering & Analytics',  'desc' => 'Data warehouse design, ETL pipeline development, real-time streaming analytics, and Looker/Power BI implementations for data-intensive Kharadi companies.'],
            ['name' => 'Enterprise Application Services', 'desc' => 'Custom enterprise applications, legacy modernisation, API development, and systems integration for the large IT services companies in the Kharadi cluster.'],
            ['name' => 'InsurTech & Claims Processing',  'desc' => 'Insurance policy administration, automated claims processing, fraud detection platforms, and regulatory compliance tools for EXL and similar insurance-focused companies.'],
        ],
        'projects' => [
            ['tag' => 'BFSI Analytics', 'title' => 'Regulatory reporting automation for BFSI-focused IT company', 'desc' => 'A Kharadi IT company providing managed services to Indian banks needed to automate the preparation of RBI regulatory returns (Basel III, CRAR, SLR/CRR reports) — replacing a manual process that consumed 200+ analyst hours per month. We built an automated data extraction, validation, and report generation platform integrated with core banking APIs.', 'result' => 'Monthly regulatory reporting effort reduced from 200 hours to 12 hours; error rate dropped to zero'],
            ['tag' => 'Data Engineering', 'title' => 'Real-time customer analytics platform for Kharadi analytics firm', 'desc' => 'A Kharadi-based analytics company needed to build a real-time customer 360 platform for a large Indian bank — consolidating data from 12 source systems (core banking, CRM, mobile app, internet banking, call centre) into a unified customer view with real-time event streaming. We architected and delivered the Kafka-based streaming pipeline and a dbt-modelled data warehouse on Snowflake.', 'result' => 'Customer data latency reduced from T+1 day to under 90 seconds across all source systems'],
        ],
        'faqs' => [
            ['q' => 'Do you have experience with financial data engineering and BFSI analytics?', 'a' => 'Yes — BFSI data engineering is a specialisation. We have built reconciliation engines, regulatory reporting platforms, customer analytics pipelines, and risk dashboards for banks, NBFCs, and insurance companies. We understand the data quality challenges of financial systems — duplicate records, format inconsistencies across CBS and legacy systems — and build robust validation layers that catch errors before they reach reports.'],
            ['q' => 'Can you build on Snowflake, Databricks, or AWS Redshift?', 'a' => 'Yes — we work with all major cloud data warehouses. For BFSI workloads, Snowflake is our most common recommendation due to its data sharing capabilities and strong cost controls, but we architect on the platform that best fits your existing cloud footprint and governance requirements. We also build dbt models for transformation, Airflow pipelines for orchestration, and Grafana or Metabase layers for business user access.'],
            ['q' => 'How do you handle PII and financial data sensitivity in your work?', 'a' => 'Data security is non-negotiable on financial projects. We implement data classification from schema design, apply column-level encryption for PII and financial identifiers, enforce role-based access controls on all data access, maintain comprehensive query audit logs, and comply with RBI and SEBI data localisation requirements. We do not process Indian financial data on servers outside India without explicit regulatory approval.'],
            ['q' => 'Do you work with Kharadi companies on a time-and-materials basis?', 'a' => 'Yes — for ongoing analytics and data engineering work where the scope evolves with business needs, we offer T&M engagements with monthly reporting. You receive a detailed utilisation report each month showing work done, time spent, and outcomes delivered. We cap monthly costs to your approved budget and flag scope changes before committing engineering time.'],
        ],
        'why_local' => 'Kharadi companies live and die by data quality and analytical accuracy. In financial services, a wrong number in a regulatory report has consequences — fines, reputational damage, regulatory scrutiny. Pragyasuite engineers with that in mind: we over-invest in data validation, lineage documentation, and testing on financial data pipelines because we understand the stakes. We have never delivered a data product that failed in a regulatory audit, and we intend to keep that record.',
    ],

    'baner' => [
        'intro' => [
            'Baner has become Pune\'s most desirable neighbourhood for tech startups and mid-size product companies — a combination of premium office supply, a dense concentration of senior engineering talent, and proximity to Hinjewadi creates an ecosystem where product companies can hire well, move fast, and access the talent they need without paying South Mumbai rents. The area attracts SaaS founders, healthtech companies, and B2B product teams who want Pune quality of life without sacrificing access to talent.',
            'Companies in Baner tend to be product-minded — they are building IP, not just delivering services. They need software partners who understand product lifecycle, can contribute to architecture decisions, and write code that their engineering team will be proud to maintain. Pragyasuite has been a founding engineering partner to several Baner-based product companies, from pre-seed to post-Series A.',
        ],
        'stats' => [
            ['number' => '300+',    'label' => 'Startups and product companies in Baner'],
            ['number' => '25,000+', 'label' => 'Senior tech professionals in the area'],
            ['number' => '15+',     'label' => 'Coworking and incubation spaces'],
            ['number' => '4',       'label' => 'Top engineering colleges within 10km'],
        ],
        'industries' => [
            ['name' => 'B2B SaaS & Developer Tools',  'desc' => 'SaaS platform engineering, API-first product development, billing and subscription systems, and developer tooling for Baner\'s product-led growth companies.'],
            ['name' => 'Healthtech & Wellness',        'desc' => 'Telemedicine platforms, wellness apps, clinic management systems, health analytics, and ABDM-compliant health records for Baner\'s growing healthtech cluster.'],
            ['name' => 'HR Tech & WorkTech',           'desc' => 'HRMS platforms, applicant tracking systems, workforce analytics, employee experience apps, and payroll integrations for the HR and work technology startups based in Baner.'],
            ['name' => 'Fintech for SMBs',             'desc' => 'Accounting software, invoicing tools, GST automation, cash flow management, and lending platforms targeting the SMB segment — a niche where several Baner startups have found strong product-market fit.'],
        ],
        'projects' => [
            ['tag' => 'Healthtech', 'title' => 'Telemedicine and chronic care management platform for Baner startup', 'desc' => 'A Baner healthtech startup needed a telemedicine platform with a differentiating feature: structured chronic disease management protocols (diabetes, hypertension, COPD) with automated care plan generation, medication tracking, and care coordinator workflows. We built and launched the platform in 12 weeks, including video consultation (Daily.co) and ABDM health record integration.', 'result' => '12,000 patients on chronic care management within 6 months of launch; 91% protocol adherence'],
            ['tag' => 'HRTech', 'title' => 'AI-powered resume screening and interview scheduling platform for Baner HRtech startup', 'desc' => 'An HR technology startup in Baner was building a recruitment platform for mid-market Indian companies — differentiated by AI-assisted resume screening and automated interview scheduling with calendar sync. We built the core platform in 14 weeks, including the LLM-based resume parsing and scoring engine.', 'result' => 'Time-to-shortlist reduced by 73% for beta clients; seed funding closed post-MVP'],
        ],
        'faqs' => [
            ['q' => 'Can you help a Baner startup build a scalable SaaS platform from scratch?', 'a' => 'Yes — building SaaS platforms from zero is our most common engagement type. We design multi-tenant architectures, implement subscription billing (Stripe/Razorpay), build usage metering, and create the admin dashboards that SaaS businesses need from day one. We also handle the plumbing that founders forget — email notification systems, webhook infrastructure, audit logs, and user permission frameworks — so you\'re not rebuilding basics in 6 months.'],
            ['q' => 'Do you integrate with ABDM and Indian health records infrastructure?', 'a' => 'Yes. We have implemented ABDM Health ID creation and linking, PHR app integrations, and Health Information Exchange APIs for telemedicine and clinic management platforms. We stay current with NHA sandbox updates and standards evolution. India\'s digital health infrastructure is developing rapidly; we advise clients on which standards to implement now and which to plan for in future phases.'],
            ['q' => 'What stack do you use for Baner product company engagements?', 'a' => 'We choose the stack that fits the product, not the one we\'re most comfortable with. For most B2B SaaS products in 2025, that means React or Next.js on the frontend, Node.js or Python (FastAPI) on the backend, PostgreSQL as the primary database, Redis for caching and queues, and AWS or GCP for infrastructure. We are also comfortable with Go, Django, and .NET for specific requirements. We document our stack recommendations with tradeoffs so founders can make informed decisions.'],
            ['q' => 'Can Pragyasuite help with technical due diligence for a Baner startup raising funding?', 'a' => 'Yes — we conduct technical due diligence for founders preparing for seed or Series A rounds. We review architecture, code quality, security posture, scalability headroom, technical debt inventory, and team process maturity. We provide a clear report that founders can share with investors and address the concerns that commonly kill rounds: "can this scale?", "is the code a mess?", "does the CTO know what they\'re doing?" We can also respond directly to investor technical advisors.'],
        ],
        'why_local' => 'Baner\'s product community values engineers who think like founders — who understand that every architectural decision has a business implication, that code quality is a competitive advantage, and that the real measure of success is customer outcomes, not sprint velocity. Pragyasuite engineers think that way. When we propose an architecture, we explain the business tradeoffs. When we push back on a feature, we explain the opportunity cost. We are partners in your product, not just executors of your roadmap.',
    ],

    'wakad' => [
        'intro' => [
            'Wakad sits at the intersection of Hinjewadi\'s IT corridor and Pimpri-Chinchwad\'s industrial base — making it one of Pune\'s most cost-effective technology locations with strong access to both IT talent and the manufacturing sector. The area has seen rapid commercial development, attracting mid-size IT services companies, manufacturing firm back-offices, and digital transformation projects from the automotive and engineering companies in the PCMC belt.',
            'Businesses in Wakad are typically efficiency-driven — they are looking for technology that reduces costs, automates manual work, and gives them better visibility into operations. Pragyasuite specialises in exactly this kind of practical, ROI-focused software: ERP implementations for manufacturers, automation tools for IT services companies, and operational dashboards for businesses that have been running on Excel for too long.',
        ],
        'stats' => [
            ['number' => '200+',  'label' => 'IT and tech companies in Wakad'],
            ['number' => '30%',   'label' => 'Lower office costs vs Hinjewadi'],
            ['number' => '15,000+', 'label' => 'IT professionals in the locality'],
            ['number' => '45%',   'label' => 'YoY growth in new commercial developments'],
        ],
        'industries' => [
            ['name' => 'Manufacturing & Automotive IT', 'desc' => 'ERP systems, quality management tools, production scheduling software, and supplier portal development for the manufacturing and automotive component companies in the PCMC corridor.'],
            ['name' => 'IT Services & Staffing',        'desc' => 'Internal tools, project management platforms, resource allocation systems, and client portal development for Wakad\'s IT services and staffing companies.'],
            ['name' => 'SME Digital Transformation',    'desc' => 'First-time business software — CRM, invoicing, inventory management, and workflow automation — for growing SMEs in Wakad that are outgrowing manual and Excel-based processes.'],
            ['name' => 'Logistics & Supply Chain',      'desc' => 'Fleet management, route optimisation, warehouse management systems, and last-mile delivery tracking for logistics companies serving the PCMC industrial belt.'],
        ],
        'projects' => [
            ['tag' => 'Manufacturing', 'title' => 'Supplier quality management portal for Wakad auto component manufacturer', 'desc' => 'A Wakad-based auto component company supplying to major OEMs needed a digital supplier quality management system — replacing a paper-based PPAP and 8D corrective action process that was creating delays in OEM approvals. We built a web portal with mobile inspection forms, automated PPAP checklist management, and OEM-ready quality reports.', 'result' => 'OEM qualification time reduced by 35%; supplier audit findings reduced by 58%'],
            ['tag' => 'SME Tech', 'title' => 'Integrated CRM and service management platform for Wakad industrial services company', 'desc' => 'An industrial equipment service company in Wakad with 80 field engineers had no centralised system for service call management, engineer dispatch, spare parts inventory, or customer billing. We built an integrated platform with a mobile app for field engineers and a web dashboard for operations.', 'result' => 'First-time fix rate improved from 54% to 82%; billing cycle reduced from 30 days to same-day'],
        ],
        'faqs' => [
            ['q' => 'Do you serve manufacturing companies in the Pimpri-Chinchwad (PCMC) area near Wakad?', 'a' => 'Yes — the PCMC industrial belt (Pimpri, Chinchwad, Bhosari, Talegaon) is one of our active markets for manufacturing software. We have built supplier portals, quality management systems, production planning tools, and IoT-based machine monitoring for auto component manufacturers, engineering companies, and process manufacturers in this area. We understand the OEM-supplier relationship and the quality documentation standards (IATF 16949, VDA 6.3) that Tier 1 and Tier 2 suppliers must meet.'],
            ['q' => 'How affordable is working with Pragyasuite for a Wakad SME?', 'a' => 'We structure project pricing to fit SME cash flow — smaller upfront payments, milestone-based releases, and phased scope that delivers value before the full investment is made. A focused SME tool — a service management platform, a supplier portal, or a sales CRM — typically costs between ₹4L and ₹15L depending on complexity. We provide a detailed written estimate with line-item breakdown so there are no surprises.'],
            ['q' => 'Do you provide training and handover for Wakad SME clients who don\'t have IT teams?', 'a' => 'Yes — for SME clients without dedicated IT staff, we include comprehensive user training (video guides + live sessions), administrator training, system documentation, and a 60-day post-launch support period in every project. After go-live, we offer monthly support retainers covering bug fixes, minor changes, and user helpdesk for businesses that prefer managed support over in-house IT.'],
            ['q' => 'Can you integrate our new software with Tally, Busy, or other SME accounting packages?', 'a' => 'Yes. Tally and Busy integration is a common requirement for Wakad SME projects. We integrate via Tally XML, TDL extensions, or Tally Prime APIs depending on your version and integration needs. For Busy Accounting, we use their API connector. These integrations sync customer and vendor masters, purchase orders, sales invoices, and payment entries — so your accounts team doesn\'t maintain two systems.'],
        ],
        'why_local' => 'Wakad businesses are practical — they want software that actually gets used, delivers measurable results, and doesn\'t require a PhD to maintain. Pragyasuite builds for that reality. Our projects come with user training, good documentation, and a support system that keeps your team confident long after go-live. We measure success by adoption rates and business outcomes — not by how impressive the architecture diagram looks on paper.',
    ],

    'viman-nagar' => [
        'intro' => [
            'Viman Nagar is Pune\'s corporate gateway — positioned between the international airport and the city\'s main tech corridors, it hosts a concentrated mix of corporate offices, BPO operations, travel and hospitality companies, and professional services firms. The area\'s proximity to the airport makes it particularly popular for companies with frequent client visits or international operations, and its premium commercial infrastructure has attracted financial services, consulting, and service industry headquarters.',
            'The Viman Nagar business community is cosmopolitan and internationally oriented — many companies here serve global clients or have international parent organisations. This creates demand for software that meets global standards, integrates with international systems, and is built by partners who can communicate clearly in English and align to global project management expectations. Pragyasuite has extensive experience working with internationally-oriented Viman Nagar companies.',
        ],
        'stats' => [
            ['number' => '150+',   'label' => 'IT and corporate offices in Viman Nagar'],
            ['number' => '3',      'label' => 'Major business parks in the area'],
            ['number' => '20,000+', 'label' => 'Professionals employed locally'],
            ['number' => '5 min',  'label' => 'Drive to Pune International Airport'],
        ],
        'industries' => [
            ['name' => 'Travel, Tourism & Hospitality', 'desc' => 'Online booking platforms, GDS integrations, hotel management systems, loyalty programme platforms, and travel analytics for the travel companies that cluster near Pune Airport.'],
            ['name' => 'BPO & Shared Services',         'desc' => 'Workflow automation, case management systems, robotic process automation, quality monitoring platforms, and knowledge management tools for Viman Nagar\'s BPO and shared services operations.'],
            ['name' => 'Professional & Financial Services', 'desc' => 'Client portals, document automation, practice management software, compliance tracking, and business intelligence dashboards for consulting and financial services firms.'],
            ['name' => 'Corporate Enterprise Applications', 'desc' => 'Intranet portals, HR self-service platforms, expense management systems, procurement portals, and internal communication tools for large corporate offices based in Viman Nagar.'],
        ],
        'projects' => [
            ['tag' => 'Travel Tech', 'title' => 'Corporate travel management platform for Viman Nagar travel services company', 'desc' => 'A Viman Nagar-based corporate travel management company needed to replace their manual booking workflow — account managers processing requests by email and phone — with a self-service portal for corporate clients. We built a platform with GDS search integration (Amadeus API), policy engine, multi-level approval workflows, and automated expense reconciliation.', 'result' => 'Booking-to-confirmation time reduced from 4 hours to 12 minutes; client retention up 28%'],
            ['tag' => 'BPO Tech', 'title' => 'Intelligent case management system for Viman Nagar BPO operation', 'desc' => 'A BPO company in Viman Nagar processing insurance claims for a US client needed to move from a vendor-provided legacy system (with $40,000/year licence fees) to a custom case management platform that they owned. We built the platform with AI-assisted document classification, SLA tracking, and quality monitoring in 16 weeks.', 'result' => 'Licence cost eliminated; processing throughput improved 22%; quality score up from 93% to 97.4%'],
        ],
        'faqs' => [
            ['q' => 'Do you work with companies in Viman Nagar that serve international clients?', 'a' => 'Yes — many of our Viman Nagar clients serve the US, UK, or EU markets. We understand the delivery expectations of international clients: clear written communication, detailed sprint reports, demo videos for each release, and project management tools that your overseas stakeholders can access in real time. We have no language barriers and are comfortable with time-zone-bridging communication patterns.'],
            ['q' => 'Can you help Viman Nagar BPO companies build their own software to replace vendor licences?', 'a' => 'Absolutely — this is a strong business case we hear regularly from Viman Nagar BPOs. When your operation is large enough, replacing a vendor licence with a custom-built tool almost always delivers positive ROI within 18–24 months. We help you make the build-vs-buy calculation honestly, and if build is the right answer, we deliver a system that outperforms the vendor tool in your specific workflows.'],
            ['q' => 'Can you build systems that integrate with international platforms like Salesforce, ServiceNow, or SAP?', 'a' => 'Yes — we integrate with Salesforce (REST/Bulk API, platform events, custom objects), ServiceNow (REST API, MID server, custom tables), and SAP (REST, RFC, IDoc, OData). For companies with parent organisations using these systems, we build the integration layer that connects your Indian operations to the global platform while preserving data governance and access control requirements.'],
            ['q' => 'What is the typical project size and pricing for a Viman Nagar corporate client?', 'a' => 'Corporate enterprise projects from Viman Nagar typically run ₹15L–₹60L depending on integration complexity and user scale. We are comfortable with formal procurement processes, MSA and SoW frameworks, and vendor onboarding requirements. We provide insurance certificates, ISO compliance documentation, and security questionnaire responses as standard for enterprise procurement requirements.'],
        ],
        'why_local' => 'Viman Nagar companies operate at the intersection of Indian execution and global standards — and so does Pragyasuite. We maintain the documentation rigour, communication standards, and quality controls expected by international parent organisations while delivering with the speed and cost-effectiveness only possible with an experienced Indian team. For companies that need global quality at Indian economics, that combination is exactly what they are looking for.',
    ],

];
