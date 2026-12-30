<?php
declare(strict_types=1);

/**
 * Rich, honest CMS content definitions for Routes 52–59
 * (AI, Technology & Innovation Overview + all 7 Proposed Divisions)
 * STRICTLY labelled Concept / Proposed Division. Zero invented software, clients, or results.
 */
return [
    'technology' => [
        'status' => 'draft',
        'verification' => 'concept',
        'schema' => 'WebPage',
        'project_filter' => 'All',
        'sections' => [
            ['overview', 'intro', 'AI, Technology & Innovation Divisions (Proposed Framework)', 'Argal is structuring seven dedicated technology and innovation divisions designed to complement utility-scale renewable energy, power grid, water, and civil infrastructure development. Each division is currently presented as a Proposed Division / Concept pending formal product roadmaps, partnerships, and approved operational status.'],
            ['roadmap', 'process_flow', 'Division Maturity Framework', "Concept|Problem framing & use-case definition\nResearch|Architecture & partner evaluation\nPilot|Controlled testing on verified site\nValidation|Independent performance audit\nDeployment|Approved commercial offering"],
            ['capabilities', 'feature_grid', 'Seven Proposed Divisions', "Argal Intelligence — Analytics & predictive operations framework for energy/infra assets.\nArgal Energy 24x7 — Dispatch & forecasting concept for RTC, FDRE, hybrid & BESS.\nArgal Circular — Circular economy & equipment lifecycle recovery concept.\nArgal Water Intelligence — Smart telemetry & flow-analytics concept for water systems.\nArgal InfraTech — BIM, geospatial survey & digital construction engineering concept.\nArgal Rural Transformation — Decentralized clean energy & rural infra concept.\nArgal Risk Intelligence — Structured project risk & governance analytics concept."],
            ['safety', 'content', 'Status Transparency Notice', 'None of the seven divisions currently claim deployed commercial SaaS products, active user bases, proprietary AI models, client logos, or proven savings metrics. Updates will be published via the CMS only when verified evidence exists.'],
        ],
    ],
    'technology/argal-intelligence' => [
        'status' => 'draft',
        'verification' => 'concept',
        'schema' => 'WebPage',
        'project_filter' => 'Solar',
        'sections' => [
            ['overview', 'intro', 'Argal Intelligence — Proposed Division (Concept)', 'Argal Intelligence is envisioned as a data analytics and decision-support division exploring how telemetry, anomaly detection, and structured reporting can support solar, wind, BESS, substation, and civil infrastructure operations.'],
            ['capabilities', 'feature_grid', 'Problem Areas & Proposed Capabilities', "Intended Problem Areas — Manual fault triage, fragmented SCADA logs, reactive maintenance planning.\nProposed Solutions — Unified monitoring dashboards, maintenance scheduling alerts, KPI reporting.\nIndustry Use Cases — Solar string diagnostics, inverter health tracking, substation event logging.\nPartnership Options — Collaboration with OEMs, SCADA vendors, and applied research institutions."],
            ['roadmap', 'process_flow', 'Development Status: Concept', "Concept|Current stage: scope definition\nPartnering|Evaluate SCADA & AI partners\nPilot|Future site validation\nApproved|Information pending sign-off"],
            ['safety', 'content', 'No Unverified Software Claims', 'Argal Intelligence is a Proposed Division. No deployed proprietary AI platform, live client count, or automated savings guarantee is claimed.'],
        ],
    ],
    'technology/argal-energy-24x7' => [
        'status' => 'draft',
        'verification' => 'concept',
        'schema' => 'WebPage',
        'project_filter' => 'Hybrid',
        'sections' => [
            ['overview', 'intro', 'Argal Energy 24x7 — Proposed Division (Concept)', 'Argal Energy 24x7 is conceptualized to focus on clean-power scheduling, demand-matching simulation, and storage dispatch concepts supporting hybrid, RTC, and FDRE renewable energy portfolios.'],
            ['capabilities', 'feature_grid', 'Intended Applications & Potential Services', "Problem Areas — Intermittency of solar/wind and peak-hour grid balancing requirements.\nProposed Solutions — Load-shape modeling, BESS sizing frameworks, hybrid dispatch simulation.\nIndustry Use Cases — DISCOM FDRE tenders, data centers, steel/cement/C&I decarbonization.\nPartnership Options — Energy-modeling consultancies, EMS/PCS OEMs, and IPP developers."],
            ['roadmap', 'process_flow', 'Development Status: Concept', "Concept|Current stage: framing\nModeling|Simulation tool evaluation\nPilot|Future hybrid/BESS trial\nApproved|Commercial readiness pending"],
            ['safety', 'content', 'No Unverified Performance Claims', 'Dispatch optimization remains in Concept stage; no operational CUF improvements or grid-trading software deployments are claimed.'],
        ],
    ],
    'technology/argal-circular' => [
        'status' => 'draft',
        'verification' => 'concept',
        'schema' => 'WebPage',
        'project_filter' => 'All',
        'sections' => [
            ['overview', 'intro', 'Argal Circular — Proposed Division (Concept)', 'Argal Circular is conceived to address material stewardship, end-of-life renewable equipment recovery, construction waste reduction, and circular-economy planning across energy and civil projects.'],
            ['capabilities', 'feature_grid', 'Problem Areas & Proposed Focus', "Problem Areas — Long-term PV module, battery, and construction-debris waste management.\nProposed Solutions — Lifecycle traceability concepts, recycling-partner coordination, reuse guides.\nIndustry Use Cases — Solar park repowering, LFP battery decommissioning, recycled aggregates.\nPartnership Options — Certified e-waste recyclers, industrial ESG teams, and material scientists."],
            ['roadmap', 'process_flow', 'Development Status: Concept', "Concept|Current stage: policy framing\nEcosystem|Recycling partner discovery\nPilot|Waste-audit framework trial\nApproved|Operational status pending"],
            ['safety', 'content', 'Transparency Note', 'All recycling volumes, landfill-diversion percentages, and carbon-credit claims are strictly omitted until independently audited and verified.'],
        ],
    ],
    'technology/argal-water-intelligence' => [
        'status' => 'draft',
        'verification' => 'concept',
        'schema' => 'WebPage',
        'project_filter' => 'Infrastructure',
        'sections' => [
            ['overview', 'intro', 'Argal Water Intelligence — Proposed Division (Concept)', 'Argal Water Intelligence is a proposed division exploring telemetry, hydraulic flow analytics, and leak-detection concepts to strengthen canal networks, irrigation efficiency, and bulk water supply pipelines.'],
            ['capabilities', 'feature_grid', 'Intended Applications & Potential Solutions', "Problem Areas — Non-revenue water (NRW), seepage loss, delayed pump-fault detection.\nProposed Solutions — Flow/pressure sensor integration concepts, DMA monitoring, alert dashboards.\nIndustry Use Cases — Municipal water boards, command-area canals, industrial water utilities.\nPartnership Options — Instrumentation OEMs, municipal agencies, and water-tech startups."],
            ['roadmap', 'process_flow', 'Development Status: Concept', "Concept|Current stage: use-case scoping\nHardware|Sensor & RTU vendor review\nPilot|Future DMA/canal pilot\nApproved|Information pending approval"],
            ['safety', 'content', 'Status Note', 'Presented as a Proposed Division / Concept. No active municipal telemetry deployments or water-loss reduction statistics are claimed.'],
        ],
    ],
    'technology/argal-infratech' => [
        'status' => 'draft',
        'verification' => 'concept',
        'schema' => 'WebPage',
        'project_filter' => 'Infrastructure',
        'sections' => [
            ['overview', 'intro', 'Argal InfraTech — Proposed Division (Concept)', 'Argal InfraTech is proposed to explore digital civil engineering workflows—including Building Information Modeling (BIM), geospatial survey concepts, drone inspection, and modern construction planning.'],
            ['capabilities', 'feature_grid', 'Intended Capabilities & Use Cases', "Problem Areas — Design clashes, survey bottlenecks, fragmented site-progress visibility.\nProposed Solutions — 3D BIM coordination concepts, GIS corridor mapping, progress photo logs.\nIndustry Use Cases — Highways, bridges, metro viaducts, substations, and industrial buildings.\nPartnership Options — CAD/BIM software vendors, survey specialists, and EPC contractors."],
            ['roadmap', 'process_flow', 'Development Status: Concept', "Concept|Current stage: workflow design\nStandards|BIM/CDE protocol selection\nPilot|Future corridor trial\nApproved|Operational status pending"],
            ['safety', 'content', 'Status Note', 'Proposed Division only; no proprietary digital-twin software platform or verified schedule-compression metrics are claimed.'],
        ],
    ],
    'technology/argal-rural-transformation' => [
        'status' => 'draft',
        'verification' => 'concept',
        'schema' => 'WebPage',
        'project_filter' => 'Solar',
        'sections' => [
            ['overview', 'intro', 'Argal Rural Transformation — Proposed Division (Concept)', 'Argal Rural Transformation is envisioned to align decentralized clean energy, agricultural water efficiency, and foundational rural infrastructure with long-term community stewardship goals.'],
            ['capabilities', 'feature_grid', 'Intended Focus Areas', "Problem Areas — Energy access reliability, irrigation pumping costs, rural connectivity gaps.\nProposed Solutions — Solar microgrid/agri-PV concepts, clean water pumping, rural roads linkage.\nIndustry Use Cases — Village energy hubs, farmer cooperatives, public rural development schemes.\nPartnership Options — State rural agencies, DFIs, CSR foundations, and community organizations."],
            ['roadmap', 'process_flow', 'Development Status: Concept', "Concept|Current stage: framework\nOutreach|Stakeholder & agency dialogue\nPilot|Future community demo site\nApproved|Verified metrics pending"],
            ['safety', 'content', 'Honesty Note', 'No beneficiary counts, village totals, or completed rural projects are claimed unless verified documentation is approved in the CMS.'],
        ],
    ],
    'technology/argal-risk-intelligence' => [
        'status' => 'draft',
        'verification' => 'concept',
        'schema' => 'WebPage',
        'project_filter' => 'All',
        'sections' => [
            ['overview', 'intro', 'Argal Risk Intelligence — Proposed Division (Concept)', 'Argal Risk Intelligence is proposed to structure risk identification, permitting trackers, schedule monitoring, and governance analytics across capital-intensive energy and civil projects.'],
            ['capabilities', 'feature_grid', 'Risk Domains & Proposed Services', "Risk Domains — Technical, geotechnical, supply-chain, permitting, climate, and schedule risks.\nProposed Solutions — Standardized risk registers, mitigation checklists, executive review packs.\nIndustry Use Cases — PMC engagements, lender due-diligence readiness, SPV board reporting.\nPartnership Options — Independent engineers, insurance advisors, and project-controls firms."],
            ['roadmap', 'process_flow', 'Development Status: Concept', "Concept|Current stage: risk taxonomy\nTemplates|Register & KPI templates\nPilot|Future SPV governance trial\nApproved|Commercial status pending"],
            ['safety', 'content', 'Disclaimer', 'Framework concepts only; does not replace licensed actuarial, legal, financial, or engineering risk certifications.'],
        ],
    ],
];
