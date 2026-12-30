<?php
declare(strict_types=1);

/**
 * Rich, original, honest CMS content definitions for Routes 30–39 (Infrastructure & Engineering)
 * Zero fabricated awards, concessions, contracts, or track-record claims.
 */
return [
    'business/infrastructure' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Infrastructure',
        'sections' => [
            ['overview', 'intro', 'Integrated Civil Infrastructure & Engineering', 'Argal\'s Infrastructure & Engineering vertical covers linear transport corridors, hydraulic and water-management assets, industrial/institutional buildings, and multidisciplinary engineering design. Every sub-sector is structured for transparent collaboration with public agencies, developers, and Tier-1 contractors.'],
            ['lifecycle', 'process_flow', 'Typical Infrastructure Delivery Stages', "01 Survey & DPR|Geotechnical, hydrology & traffic feasibility\n02 Detailed Design|IS/IRC structural & BIM engineering\n03 Procurement|Materials, packages & vendor QAP\n04 Execution|Civil works, HSE & QA/QC checks\n05 Handover|Testing, as-builts & O&M readiness"],
            ['capabilities', 'feature_grid', 'Nine Specialized Sub-Verticals', "Roads, Highways & Expressways — Earthworks, pavement, drainage, and ITS readiness.\nBridges, Flyovers & Tunnels — Multi-span structures, ROBs, and underground corridors.\nRailway & Metro Infrastructure — Viaducts, stations, track beds, and depot buildings.\nDams, Barrages & Irrigation — Hydraulic structures, spillways, and command areas.\nCanals, Water Supply & Pipelines — Lining, lift irrigation, bulk mains, and pumping stations.\nBuildings & Engineering Consultancy — Industrial/commercial buildings, structural & electrical design."],
            ['safety', 'content', 'Honesty & Governance Note', 'No completed highway lengths, bridge spans, or awarded PPP concessions are claimed unless verified documentation is entered through the Admin CMS.'],
        ],
    ],
    'business/infrastructure/roads-highways-expressways' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Infrastructure',
        'sections' => [
            ['overview', 'intro', 'Roads, Highways & Expressways', 'Linear road infrastructure connects agricultural, industrial, and urban economies. Highway engineering balances alignment geometry, geotechnical stability, pavement durability, drainage resilience, and road-user safety.'],
            ['lifecycle', 'process_flow', 'Corridor Delivery Stages', "01 Alignment|Topography & RoW survey\n02 Geotech|Soil CBR & embankment design\n03 Earthworks|Subgrade & drainage culverts\n04 Pavement|GSB, WMM, flexible/rigid layers\n05 Finishing|Signage, lighting & safety audit"],
            ['capabilities', 'feature_grid', 'Typical Scope & Stakeholders', "Stakeholders — Highway authorities, state PWDs, municipal corporations, and PPP concessionaires.\nPavement Engineering — Flexible bituminous and rigid PQC pavement evaluation per IRC codes.\nCross-Drainage & Safety — Box culverts, retaining walls, crash barriers, and junction geometry.\nDigital Readiness — Alignment with Argal InfraTech for drone survey and BIM coordination."],
            ['safety', 'content', 'HSE & Traffic Management', 'Work-zone diversion signage, night-time visibility controls, dust suppression, and borrow-area environmental restoration are central to road construction frameworks.'],
        ],
    ],
    'business/infrastructure/bridges-flyovers-tunnels' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Infrastructure',
        'sections' => [
            ['overview', 'intro', 'Bridges, Flyovers & Tunnels', 'Major crossings, urban flyovers, road-over-bridges (ROBs), and tunnels remove geographical and congestion bottlenecks while demanding rigorous geotechnical investigation and structural engineering precision.'],
            ['lifecycle', 'process_flow', 'Structural Execution Flow', "01 Geotech|Deep boring & seismic zone study\n02 Foundations|Pile, well or open footings\n03 Substructure|Piers, abutments & bearings\n04 Superstructure|PSC/steel girders & decks\n05 Load Test|Expansion joints & NDT checks"],
            ['capabilities', 'feature_grid', 'Structural Typologies & Considerations', "River & Valley Bridges — Hydrological scour checks, well/pile foundations, and launching girders.\nUrban Flyovers & ROBs — Segmental/box-girder erection with minimal live-traffic disruption.\nTunneling Frameworks — Geological face mapping, lining, ventilation, and fire-egress provisions.\nCodes & Quality — Structural design aligned with applicable IRC, IS, and railway bridge codes."],
            ['safety', 'content', 'Working-at-Height & Excavation Safety', 'Strict falsework/formwork stability certification, crane lifting plans, cofferdam dewatering controls, and confined-space gas monitoring for tunnel headings.'],
        ],
    ],
    'business/infrastructure/railway-metro' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Infrastructure',
        'sections' => [
            ['overview', 'intro', 'Railway & Metro Infrastructure', 'Mass transit and freight rail corridors require tight civil tolerances, seamless systems interfaces (track, signaling, OHE electrification), and disciplined safety governance within dense urban or active-corridor environments.'],
            ['lifecycle', 'process_flow', 'Rail/Metro Package Stages', "01 Survey|Utility shifting & corridor mapping\n02 Civil Works|Viaducts, earthwork & bridges\n03 Stations|Architectural & MEP shells\n04 Interfaces|OHE, track bed & S&T coordination\n05 Trials|Clearance & safety verification"],
            ['capabilities', 'feature_grid', 'Typical Scope & Interfaces', "Elevated Viaducts & Piers — Urban piling, pier caps, and precast segment erection.\nStations & Depots — Structural shells, passenger circulation, drainage, and ancillary buildings.\nFormation & Track-Bed — Embankment compaction, blanketing layers, and ballast/ballastless beds.\nPower Interface — Synergy with Argal\'s electrical and substation engineering capabilities."],
            ['safety', 'content', 'Corridor & Public Safety', 'Barricading around active roads/tracks, statutory block approvals, utility-strike prevention, and strict NDT/concrete QA documentation.'],
        ],
    ],
    'business/infrastructure/dams-barrages-irrigation' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Infrastructure',
        'sections' => [
            ['overview', 'intro', 'Dams, Barrages & Irrigation Projects', 'Hydraulic structures regulate river flows, mitigate flood risk, store water for agriculture and communities, and enable synergistic hydroelectric, pumped-storage, and floating-solar opportunities.'],
            ['lifecycle', 'process_flow', 'Hydraulic Project Lifecycle', "01 Hydrology|Inflow, flood & sediment study\n02 Geotech|Foundation rock & seepage design\n03 Diversion|Cofferdam & river routing\n04 Structure|Spillway, gates & embankments\n05 Impounding|Monitoring & safety checks"],
            ['capabilities', 'feature_grid', 'Scope & Synergies', "Concrete & Earthen Dams — Stability analysis, energy dissipation, and grouting curtains.\nBarrages & Headworks — Radial gates, silt excluders, and canal intake regulators.\nCommand-Area Irrigation — Distributaries, minors, and automated flow-control gates.\nClean Energy Synergy — Natural interface with Pumped Storage (PSP) and Floating Solar (FPV)."],
            ['safety', 'content', 'Dam Safety & Environmental Stewardship', 'Instrumentation/piezometer monitoring concepts, downstream ecological flow considerations, and resettlement/watershed screening per statutory norms.'],
        ],
    ],
    'business/infrastructure/canals-water-infrastructure' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Infrastructure',
        'sections' => [
            ['overview', 'intro', 'Canals & Water Infrastructure', 'Modern canal networks, lift-irrigation systems, and urban stormwater drainage protect water security by minimizing seepage losses and ensuring reliable conveyance across agricultural and industrial zones.'],
            ['lifecycle', 'process_flow', 'Water Conveyance Flow', "01 Survey|Command area & contour mapping\n02 Hydraulics|Section sizing & velocity checks\n03 Lining|Concrete/geomembrane seepage control\n04 Cross-Drainage|Aqueducts, syphons & falls\n05 Telemetry|Smart gate & flow monitoring"],
            ['capabilities', 'feature_grid', 'Core Capabilities', "Canal Earthwork & Lining — Reducing conveyance losses in main and branch canals.\nCross-Drainage Works — Aqueducts, super-passages, culverts, and escape structures.\nLift Irrigation — Pump houses, rising mains, and electrical substation tie-ins.\nDigital Integration — Conceptual pairing with Argal Water Intelligence for flow analytics."],
            ['safety', 'content', 'Water Quality & Safety', 'Safe dewatering during rehabilitation, embankment erosion control, and slope-stability verification during seasonal inflows.'],
        ],
    ],
    'business/infrastructure/water-supply-pipelines' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Infrastructure',
        'sections' => [
            ['overview', 'intro', 'Water Supply & Pipeline Projects', 'Bulk water transmission mains, treatment interfaces, pumping stations, and municipal distribution grids deliver potable and industrial water safely over long distances.'],
            ['lifecycle', 'process_flow', 'Pipeline Delivery Stages', "01 Network Design|Hydraulic modeling & pressure zones\n02 Trenching|Excavation, bedding & utility checks\n03 Pipe Laying|DI / HDPE / MS welding & joints\n04 Hydrotest|Pressure testing & disinfection\n05 Commissioning|SCADA flow & leak monitoring"],
            ['capabilities', 'feature_grid', 'Typical Scope', "Bulk Transmission — Large-diameter MS/DI/HDPE pipelines, air valves, and thrust blocks.\nStorage & Pumping — Overhead tanks (OHTs), sumps, clear-water reservoirs, and pump houses.\nDistribution Networks — District Metered Areas (DMAs) to reduce non-revenue water (NRW).\nSmart Telemetry — Pressure/flow sensors integrated with Argal Water Intelligence concepts."],
            ['safety', 'content', 'Excavation & Hydrotest Safety', 'Trench shoring in deep cuts, confined-space chamber entry permits, pipe-lifting rigging plans, and controlled pressure-release protocols during hydrotesting.'],
        ],
    ],
    'business/infrastructure/industrial-commercial-institutional-buildings' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Infrastructure',
        'sections' => [
            ['overview', 'intro', 'Industrial, Commercial & Institutional Buildings', 'Delivering modern factories, substation control buildings, corporate campuses, hospitals, and educational facilities requires coordinated civil, structural, architectural, and MEP execution.'],
            ['lifecycle', 'process_flow', 'Building Execution Flow', "01 Master Plan|Zoning, FSI & energy modeling\n02 Design|RCC / PEB structural & MEP drawings\n03 Superstructure|Foundations, framing & envelope\n04 MEP Fit-Out|HVAC, electrical, fire & BMS\n05 Handover|Testing, safety NOC & O&M manuals"],
            ['capabilities', 'feature_grid', 'Building Segments & Green Synergy', "Industrial Facilities — PEB sheds, heavy machine foundations, warehouses, and utility blocks.\nControl & Substation Buildings — GIS/AIS halls, SCADA rooms, and battery/inverter enclosures.\nCommercial & Institutional — Offices, training centers, campus blocks, and civic buildings.\nClean Energy Integration — Ready for C&I rooftop solar, rainwater harvesting, and EV charging."],
            ['safety', 'content', 'Life Safety & Code Compliance', 'Alignment with applicable National Building Code (NBC) fire egress, seismic structural detailing, accessibility standards, and site QA/QC checklists.'],
        ],
    ],
    'business/infrastructure/civil-structural-electrical-engineering' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Infrastructure',
        'sections' => [
            ['overview', 'intro', 'Civil, Structural & Electrical Engineering', 'Sound engineering design underpins safety, constructability, and lifecycle cost efficiency across both renewable energy assets and heavy civil infrastructure.'],
            ['lifecycle', 'process_flow', 'Engineering Design Gate Process', "01 Basis|Design basis report & codes\n02 Concept|Sizing, layouts & alternatives\n03 Detailed|AFC drawings, BOQs & BIM\n04 Peer Review|Independent structural/grid checks\n05 As-Built|Site revisions & handover dossier"],
            ['capabilities', 'feature_grid', 'Core Design Disciplines', "Civil & Geotechnical — Site grading, drainage, hydrology, soil mechanics, and foundations.\nStructural Engineering — RCC, prestressed concrete, steel/PEB, and seismic analysis.\nElectrical & Protection — Single-line diagrams, cable sizing, earthing, relay coordination, and lighting.\nDigital & BIM — Clash detection, 3D modeling, and Argal InfraTech integration concepts."],
            ['safety', 'content', 'Engineering Standards Note', 'Designs are structured to comply with project-specific IS, IRC, CEA, IEC, and IEEE standards subject to formal client and statutory approval.'],
        ],
    ],
    'business/infrastructure/development-consultancy' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Infrastructure',
        'sections' => [
            ['overview', 'intro', 'Infrastructure Development & Consultancy', 'Before capital is committed, rigorous feasibility studies, Detailed Project Reports (DPRs), and master planning reduce technical, regulatory, and commercial uncertainty for public and private sponsors.'],
            ['lifecycle', 'process_flow', 'Advisory Lifecycle', "01 Screening|Opportunity & site pre-feasibility\n02 Feasibility|Technical, env & demand study\n03 DPR|Detailed design, BOQ & cost model\n04 Structuring|Delivery model & bid documents\n05 Oversight|Owner\'s engineer & review"],
            ['capabilities', 'feature_grid', 'Advisory Services', "Pre-Feasibility & DPRs — Technical evaluations, resource assessments, and capex/opex estimates.\nMaster Planning — Industrial estates, solar parks, water corridors, and civic utilities.\nTransaction & Bid Advisory — Structuring tender scopes, risk matrices, and evaluation criteria.\nOwner\'s Engineer — Independent review of contractor designs, schedules, and quality tests."],
            ['safety', 'content', 'Disclaimer', 'Advisory frameworks are educational and project-specific; they do not constitute independent legal, tax, or investment advice.'],
        ],
    ],
];
