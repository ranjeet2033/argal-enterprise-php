<?php
declare(strict_types=1);

/**
 * Rich, honest CMS content definitions for Routes 61–70
 * Zero invented tenders, financials, ROI, fake offices, fictional jobs, news, or PDFs.
 */
return [
    'government-institutional' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'WebPage',
        'project_filter' => 'All',
        'sections' => [
            ['overview', 'intro', 'Government, PSU & Institutional Business', 'Argal Renewable Energy & Infrastructure Development Pvt. Ltd. is structured to collaborate with central and state government departments, public sector undertakings (PSUs), utilities, and infrastructure authorities across renewable energy, grid evacuation, and civil works.'],
            ['capabilities', 'feature_grid', 'Institutional Counterparty Segments', "Government Departments — Central and state energy, water resources, and public-works ministries.\nCentral & State PSUs — Power generation, transmission, EPC, and industrial public enterprises.\nRenewable Energy Agencies — State nodal agencies and clean-energy tendering bodies.\nPower Utilities & DISCOMs — Grid connectivity, pooling, substation, and distribution frameworks.\nCPWD, PWD & Infrastructure Authorities — Highways, bridges, civic buildings, and water corridors.\nRailway & Metro Agencies — Civil viaducts, station structures, and electrical interfaces."],
            ['safety', 'content', 'Empanelment & Credentials Note', 'No government empanelment, PSU approval, or awarded public contract is claimed unless verified documentation is uploaded and approved inside the Admin CMS.'],
        ],
    ],
    'government/tenders-prequalification' => [
        'status' => 'draft',
        'verification' => 'placeholder',
        'schema' => 'CollectionPage',
        'project_filter' => 'All',
        'sections' => [
            ['overview', 'intro', 'Tender Opportunities, EOI, RFQ, RFP & Pre-Qualification', 'Centralized CMS-managed hub for verified tender collaboration notices, EOIs, RFQs, RFPs, and pre-qualification checklists. No fictional tenders, tender numbers, issuing authorities, or deadlines are published.'],
            ['capabilities', 'feature_grid', 'Collaboration Categories & Readiness', "EOI / RFQ / RFP — Structured notices published only when confirmed via official sources.\nPre-Qualification Checklist — Technical scope, HSE/QA documentation, and financial criteria.\nJoint Bidding / Consortium — Partner coordination framework for large public tenders."],
        ],
    ],
    'investors' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'WebPage',
        'project_filter' => 'All',
        'sections' => [
            ['overview', 'intro', 'Investor Relations, Investment Opportunities & Financing', 'Argal engages with strategic and financial investors, development finance institutions (DFIs), banks, and institutional partners exploring renewable energy, storage, grid, and infrastructure SPV opportunities.'],
            ['capabilities', 'feature_grid', 'Financing & Partnership Pathways', "Strategic & Financial Investors — Long-term capital partners for platform or SPV growth.\nDebt & Equity Financing — Structured capital stacks aligned with bankable project lifecycles.\nFDI & International Investment — Cross-border institutional participation subject to compliance.\nBanking & Financial Institutions — Project-finance lending, working capital, and trade lines.\nProject SPVs & Consortia — Ring-fenced special purpose vehicles for transparent governance."],
            ['safety', 'content', 'Important Financial Disclosure', 'No financial statements, returns, ROI, IRR, guaranteed yields, or securities offerings are published on this website. All discussions are strictly subject to NDA, formal due diligence, and applicable regulatory approvals.'],
        ],
    ],
    'global-presence' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'WebPage',
        'project_filter' => 'International',
        'sections' => [
            ['overview', 'intro', 'International Business & Target Markets', 'India is Argal\'s primary home market. Target corridors across Africa, the Middle East, and Asia represent markets under strategic evaluation for partnerships, EPC consortia, and clean-energy development—not confirmed operating offices or completed projects.'],
        ],
    ],
    'partnerships' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'WebPage',
        'project_filter' => 'International',
        'sections' => [
            ['overview', 'intro', 'Global EPC, Technology & Strategic Partnerships', 'We welcome structured dialogue with global EPC contractors, OEMs, technology licensors, engineering firms, and regional developers to pursue domestic and international clean-energy and infrastructure opportunities.'],
            ['capabilities', 'feature_grid', 'Collaboration Formats', "EPC Partnerships — Joint bidding and turnkey package execution across energy and civil assets.\nTechnology Partnerships — OEM equipment supply, BESS/EMS integration, and H2/grid solutions.\nJoint Ventures & Alliances — Equity or non-equity alliances combining local and global strengths.\nConsortium Opportunities — Coordinated participation in multi-package public and utility tenders."],
            ['safety', 'content', 'Partner Logo Policy', 'No third-party brand logos, MoUs, or strategic partnerships are displayed unless formally executed and approved for public citation.'],
        ],
    ],
    'partners-vendors' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'WebPage',
        'project_filter' => 'All',
        'sections' => [
            ['overview', 'intro', 'Partners, Vendors, Suppliers, Contractors & Registration', 'Register your organization for future empanelment consideration across renewable energy equipment, electrical balance-of-plant, civil construction, logistics, and technical consultancy packages. Submissions are reviewed internally via the Admin CMS.'],
            ['capabilities', 'feature_grid', 'Registration Categories', "Vendors & Suppliers — PV modules, inverters, transformers, steel, cables, and BESS equipment.\nEPC & Technology Partners — Specialized turnkey contractors and engineering licensors.\nContractors & Subcontractors — Civil, piling, erection, stringing, and mechanical crews.\nBusiness Associates — Regional development and project-facilitation partners."],
        ],
    ],
    'careers' => [
        'status' => 'draft',
        'verification' => 'placeholder',
        'schema' => 'CollectionPage',
        'project_filter' => 'All',
        'sections' => [
            ['overview', 'intro', 'Careers, Recruitment & Job Openings', 'Build a career across utility-scale renewable energy, power transmission, civil infrastructure, engineering, HSE/QA-QC, and project finance. Only verified, approved job openings are published publicly; speculative applications may be submitted below with consent.'],
        ],
    ],
    'news-media' => [
        'status' => 'draft',
        'verification' => 'placeholder',
        'schema' => 'CollectionPage',
        'project_filter' => 'All',
        'sections' => [
            ['overview', 'intro', 'News, Press Releases, Announcements & Media', 'Official announcements, press releases, approved milestones, and media resources from Argal Renewable Energy & Infrastructure Development Pvt. Ltd. No fabricated news stories are published.'],
        ],
    ],
    'resources' => [
        'status' => 'draft',
        'verification' => 'placeholder',
        'schema' => 'CollectionPage',
        'project_filter' => 'All',
        'sections' => [
            ['overview', 'intro', 'Corporate Resources & Approved Downloads', 'Central library for approved company profiles, corporate brochures, capability presentations, project credentials, and policy documents. Placeholder slots remain marked pending final PDF uploads via the Admin CMS.'],
        ],
    ],
    'contact' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'ContactPage',
        'project_filter' => 'All',
        'sections' => [
            ['overview', 'intro', 'Contact, Corporate & Business Enquiries', 'Connect with Argal Renewable Energy & Infrastructure Development Pvt. Ltd. via our official email or routed enquiry form. Phone, WhatsApp, office address, Google Maps, and social links appear only once verified values are entered in the Admin CMS.'],
        ],
    ],
];
