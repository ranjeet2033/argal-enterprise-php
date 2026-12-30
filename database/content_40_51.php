<?php
declare(strict_types=1);

/**
 * Rich, educational, honest CMS content definitions for Routes 40–51
 * (Project Development & Business Models)
 * No legal/financial/performance guarantees. Zero unverified award claims.
 */
return [
    'business/project-development-models' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'All',
        'sections' => [
            ['overview', 'intro', 'Project Development & Business Models Overview', 'Energy and civil infrastructure projects use distinct contractual, ownership, and financing structures depending on asset life, off-take certainty, public-sector involvement, and risk appetite. This hub outlines eleven standard industry delivery models in educational terms.'],
            ['lifecycle', 'process_flow', 'Typical Structuring Decision Flow', "01 Mandate|Define asset, demand & budget\n02 Risk Map|Allocate construction & market risk\n03 Model|Select EPC, IPP, BOO/BOOT or PPP\n04 Finance|Structure equity, debt & security\n05 Govern|Execute contracts & monitor KPIs"],
            ['capabilities', 'feature_grid', 'Core Delivery & Partnership Models', "Ownership & Off-Take — IPP & PPA, BOO / BOOT, and DBFOT / PPP concessions.\nDelivery & Execution — Turnkey EPC, Subcontracting & Package Execution, and O&M.\nAdvisory & Oversight — PMC, Engineering & Technical Consultancy, and Co-Development.\nCapital & Collaboration — Joint Ventures/Consortia and Investment & Project Financing."],
            ['safety', 'content', 'Important Notice (Educational Overview)', 'Descriptions on these model pages explain typical industry frameworks only and do not constitute legal, financial, or performance guarantees. Argal does not claim any secured PPA, PPP, BOO/BOOT, DBFOT, or EPC award unless verified evidence is entered in the CMS.'],
        ],
    ],
    'business/models/ipp-ppa' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Solar',
        'sections' => [
            ['overview', 'intro', 'Independent Power Producer (IPP) & Power Purchase Agreements (PPA)', 'Under an IPP model, a project SPV develops, finances, owns, and operates a power generation asset and sells electricity to one or more buyers under a long-term Power Purchase Agreement (PPA).'],
            ['lifecycle', 'process_flow', 'Typical IPP / PPA Stages', "01 Origination|Resource, land & grid bay\n02 Off-Take|PPA bidding or C&I negotiation\n03 Closure|Debt/equity financial close\n04 Build|EPC execution & grid sync\n05 Operate|Long-term generation & billing"],
            ['capabilities', 'feature_grid', 'Stakeholders, Responsibilities & Commercial Considerations', "Key Stakeholders — Project SPV/sponsors, off-taker (DISCOM or C&I), lenders, EPC/O&M contractors.\nPPA Variants — Utility competitive-bid PPA, captive, group captive, and open-access corporate PPA.\nKey Terms — Tariff structure, curtailment/deemed-generation clauses, force majeure, termination payment.\nBankability Factors — Off-taker creditworthiness, grid-evacuation readiness, and regulatory stability."],
            ['safety', 'content', 'No Award or Return Guarantee', 'No PPA execution or guaranteed tariff/IRR is claimed here. All commercial terms require project-specific legal, regulatory, and financial due diligence.'],
        ],
    ],
    'business/models/epc-turnkey' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'All',
        'sections' => [
            ['overview', 'intro', 'Engineering, Procurement & Construction (EPC) & Turnkey Projects', 'A turnkey EPC contract assigns single-point responsibility to an EPC contractor to design, procure equipment, construct, test, and commission an asset to agreed specifications and handover milestones.'],
            ['lifecycle', 'process_flow', 'Six-Stage EPC Lifecycle', "01 Concept|Scope & site baseline\n02 Engineering|Detailed AFC design\n03 Procurement|OEMs, QAP & logistics\n04 Construction|Civil, mech & electrical\n05 Commissioning|Testing & grid sync\n06 Handover|Warranty & O&M transition"],
            ['capabilities', 'feature_grid', 'Stakeholders & Contractual Considerations', "Owner / Employer — Provides site, statutory clearances (as scoped), and milestone payments.\nEPC Contractor — Manages design, supply chain, site HSE/QA-QC, and commissioning tests.\nCommercial Mechanics — Lump-sum/fixed-price vs. unit-rate BOQ, performance securities, defect liability.\nRisk Allocation — Schedule milestones, equipment warranty pass-through, and force majeure definitions."],
            ['safety', 'content', 'Disclaimer', 'This page describes standard EPC industry structures and does not claim any secured EPC award without verified CMS documentation.'],
        ],
    ],
    'business/models/boo-boot' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'All',
        'sections' => [
            ['overview', 'intro', 'Build, Own & Operate (BOO) / Build, Own, Operate & Transfer (BOOT)', 'BOO and BOOT models shift long-term financing, construction, and operating duties to a private developer/SPV. Under BOO the developer retains asset ownership; under BOOT ownership transfers back to the public or host authority after a defined concession period.'],
            ['lifecycle', 'process_flow', 'BOO / BOOT Concession Flow', "01 Tender|Concession & tariff bidding\n02 SPV & Close|Equity/debt financing\n03 Build|Engineering & construction\n04 Operate|Service delivery & revenue\n05 Transfer|Handback (BOOT only)"],
            ['capabilities', 'feature_grid', 'Comparison & Contractual Considerations', "BOO — Developer owns asset permanently; suited to private power or industrial utilities.\nBOOT — Time-bound concession (typically 15–30 yrs) followed by asset handback in agreed condition.\nKey Risks — Demand/volume risk, tariff indexation, handback standards, and change-in-law clauses.\nTypical Sectors — Renewable generation, water treatment, industrial steam/utilities, and bulk storage."],
            ['safety', 'content', 'Disclaimer', 'Educational overview only; no BOO/BOOT award or concession is claimed unless verified in the CMS.'],
        ],
    ],
    'business/models/dbfot-ppp' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Infrastructure',
        'sections' => [
            ['overview', 'intro', 'Design, Build, Finance, Operate & Transfer (DBFOT) / PPP', 'Public-Private Partnerships (PPP) such as DBFOT combine public-sector mandate and land/regulatory facilitation with private-sector design innovation, capital mobilization, and lifecycle operating efficiency.'],
            ['lifecycle', 'process_flow', 'Typical PPP / DBFOT Stages', "01 Policy|Public need & feasibility\n02 Procurement|RFQ / RFP bidding\n03 Concession|Agreement & financial close\n04 Delivery|Design & construction\n05 O&M|KPI-linked concession ops"],
            ['capabilities', 'feature_grid', 'Key Stakeholders & Considerations', "Public Authority — Defines output specifications, facilitates RoW, monitors KPIs/service levels.\nConcessionaire (SPV) — Integrates design, build, finance, and operations across the concession term.\nRevenue Options — User-fee/toll, availability/annuity payments, or hybrid viability-gap support.\nGovernance — Independent engineer oversight, escrow waterfalls, and step-in/termination protections."],
            ['safety', 'content', 'Disclaimer', 'Educational model overview only. No PPP or DBFOT concession award is claimed unless supported by verified CMS records.'],
        ],
    ],
    'business/models/joint-ventures-consortium-alliances' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'International',
        'sections' => [
            ['overview', 'intro', 'Joint Ventures, Consortium & Strategic Alliances', 'Large energy, transmission, and civil infrastructure opportunities frequently require combining complementary strengths—such as local execution readiness, balance-sheet capacity, specialized OEM technology, and regional market access.'],
            ['lifecycle', 'process_flow', 'Partnership Structuring Flow', "01 Alignment|Complementary capability fit\n02 MoU / NDA|Confidentiality & scoping\n03 Structure|JV entity vs. bidding consortium\n04 Governance|Board rights, IP & liability\n05 Execute|Joint bid or SPV delivery"],
            ['capabilities', 'feature_grid', 'Common Collaboration Formats', "Incorporated JV — Shared equity vehicle with formal shareholder agreement and board governance.\nUnincorporated Consortium — Project-specific bidding alliance allocating package scopes and liability.\nTechnical / OEM Alliance — Non-equity collaboration pairing engineering or equipment expertise.\nKey Considerations — Exit clauses, deadlock resolution, IP ownership, and joint-and-several exposure."],
            ['safety', 'content', 'Disclaimer', 'No third-party JV partner, MoU, or consortium award is claimed on this page unless formally approved and verified.'],
        ],
    ],
    'business/models/project-management-consultancy' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'All',
        'sections' => [
            ['overview', 'intro', 'Project Management Consultancy (PMC)', 'A PMC firm acts as an independent owner\'s representative—coordinating multiple contractors, monitoring schedule and budget health, verifying quality and safety compliance, and supporting informed decision-making throughout project delivery.'],
            ['lifecycle', 'process_flow', 'PMC Control Cycle', "01 Plan|WBS, baseline schedule & KPIs\n02 Procure|Bid eval & contract setup\n03 Monitor|Site progress, cost & risks\n04 Assure|QA/QC, HSE & billing checks\n05 Closeout|Punch list & handover"],
            ['capabilities', 'feature_grid', 'Stakeholders & Responsibilities', "Primary Client — Public agencies, IPPs, developers, and lenders seeking independent oversight.\nControls Scope — Critical-path scheduling, earned-value tracking, change-order review, and risk logs.\nSite Supervision — Inspection witnessing, HSE audits, and material reconciliation.\nDigital Readiness — Conceptually paired with Argal Risk Intelligence reporting workflows."],
            ['safety', 'content', 'Disclaimer', 'PMC engagements depend on specific contract mandates and do not guarantee contractor cost/schedule outcomes.'],
        ],
    ],
    'business/models/operations-maintenance' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Solar',
        'sections' => [
            ['overview', 'intro', 'Operations & Maintenance (O&M)', 'Lifecycle O&M protects asset availability, safety, and long-term performance after commissioning across solar plants, wind turbines, BESS facilities, substations, and civil/water infrastructure.'],
            ['lifecycle', 'process_flow', 'O&M Continuous Cycle', "01 Monitor|SCADA & condition telemetry\n02 Prevent|Scheduled inspections & PM\n03 Correct|Fault response & spares\n04 Optimize|Cleaning, tuning & analytics\n05 Report|Availability & HSE logs"],
            ['capabilities', 'feature_grid', 'Service Scope & Considerations', "Preventive & Corrective — Routine thermography, switchgear servicing, torque checks, and rapid repairs.\nPredictive Analytics — Conceptually linked to Argal Intelligence for early anomaly detection.\nSpares & Warranty — Critical-spare inventory planning and OEM warranty-claim coordination.\nContractual Terms — SLA response times, availability definitions, exclusions, and annual escalation."],
            ['safety', 'content', 'Performance Guarantee Note', 'Specific availability or PR guarantees are strictly contract-dependent and are never promised generically on this website.'],
        ],
    ],
    'business/models/subcontracting-package-execution' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'All',
        'sections' => [
            ['overview', 'intro', 'Subcontracting & Package Execution', 'Complex infrastructure projects are often split into focused work packages—civil foundations, structural steel, MMS installation, electrical cabling, or substation bays—executed under a principal EPC contractor.'],
            ['lifecycle', 'process_flow', 'Package Execution Stages', "01 Pre-Qual|Technical & HSE vetting\n02 Award|BOQ scope & interface matrix\n03 Mobilize|Crew, plant & site induction\n04 Execute|Work completion & QA sign-off\n05 Certify|Measurement & closeout"],
            ['capabilities', 'feature_grid', 'Key Package Considerations', "Interface Clarity — Clear boundaries between free-issue materials, crane access, and utility tie-ins.\nCompliance — Strict adherence to principal contractor HSE rules, labor laws, and QA/QC plans.\nCommercial Terms — Unit-rate vs. lump-sum billing, retention, back-to-back warranty alignment.\nRegistration — Qualified contractors and suppliers may register via the Partners & Vendors portal."],
            ['safety', 'content', 'Disclaimer', 'Subcontracting opportunities are subject to project award, pre-qualification, and formal tendering.'],
        ],
    ],
    'business/models/project-development-codevelopment' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Solar',
        'sections' => [
            ['overview', 'intro', 'Project Development & Co-development', 'Early-stage project development bridges the gap between raw site/resource opportunity and a shovel-ready, bankable SPV. Co-development pairs local origination strength with strategic equity partners.'],
            ['lifecycle', 'process_flow', 'Development Value Curve', "01 Originate|Site & resource screening\n02 Validate|Land title & grid study\n03 Permit|Statutory & env approvals\n04 Structure|Off-take & SPV documentation\n05 Hand-Off|Financial close / NTP"],
            ['capabilities', 'feature_grid', 'Roles & Commercial Considerations', "Early-Stage Developer — Leads origination, community/land screening, studies, and approvals.\nCo-Development Partner — Contributes development capital, technical review, or off-take access.\nValue Sharing — Development fee, milestone-linked buyout, or carried/equity participation.\nKey Risks — Permitting delays, grid-queue reallocation, land disputes, and tariff shifts."],
            ['safety', 'content', 'Disclaimer', 'All development-stage opportunities (including Proposed 250 MW Solar) carry inherent approval and execution risks and are not guaranteed to reach financial close.'],
        ],
    ],
    'business/models/investment-project-financing' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'All',
        'sections' => [
            ['overview', 'intro', 'Investment & Project Financing', 'Utility-scale energy and infrastructure projects are typically financed through non-recourse or limited-recourse project finance—blending sponsor/institutional equity with long-tenor senior debt secured against SPV contracts and cash flows.'],
            ['lifecycle', 'process_flow', 'Project Finance Readiness Flow', "01 Feasibility|Technical & market model\n02 Due Diligence|Legal, tax, tech & ESG\n03 Term Sheet|Debt sizing, DSCR & covenants\n04 Close|Security & escrow accounts\n05 Drawdown|Milestone-linked disbursement"],
            ['capabilities', 'feature_grid', 'Capital Stack & Bankability Elements', "Typical Sources — Sponsor equity, PE/infrastructure funds, DFIs, commercial banks, green bonds.\nKey Ratios/Metrics — Debt-service coverage, tenor vs. PPA life, reserve accounts (DSRA).\nDiligence Streams — Lender\'s independent engineer (LIE), legal counsel, insurance, and ESG audit.\nRisk Mitigants — Currency/interest hedging, step-in rights, and verified counterparty credit."],
            ['safety', 'content', 'Regulatory & Financial Disclaimer', 'This page is strictly informational and does not constitute a securities offering, solicitation, investment advice, or guarantee of returns.'],
        ],
    ],
    'business/models/engineering-technical-consultancy' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'All',
        'sections' => [
            ['overview', 'intro', 'Engineering & Technical Consultancy', 'Independent technical consultancy supports developers, lenders, utilities, and EPC firms with objective engineering audits, grid studies, value engineering, and peer reviews before and during project execution.'],
            ['lifecycle', 'process_flow', 'Consultancy Engagement Flow', "01 Scope|Questions, data & standards\n02 Analyze|Modeling & simulations\n03 Audit|Design/site verification\n04 Recommend|Value engineering options\n05 Report|Formal technical dossier"],
            ['capabilities', 'feature_grid', 'Core Technical Study Domains', "Resource & Yield Reviews — Independent solar/wind energy yield checks and P50/P90 frameworks.\nGrid & Power Systems — Load-flow, short-circuit, harmonic, and protection-coordination studies.\nCivil & Structural Audits — Peer review of foundations, bridges, hydraulics, and steel designs.\nValue Engineering — Material optimization, constructability improvements, and lifecycle cost review."],
            ['safety', 'content', 'Scope Note', 'Consultancy opinions depend strictly on verified input data, field surveys, and agreed terms of reference.'],
        ],
    ],
];
