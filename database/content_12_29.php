<?php
declare(strict_types=1);

/**
 * Rich, original, honest CMS content definitions for Routes 12–29 (Renewable Energy & Power)
 * Zero fabricated track records, installed MW claims, certifications, or client names.
 */
return [
    'business/renewable-energy' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Solar',
        'sections' => [
            ['overview', 'intro', 'Integrated Renewable Energy & Power Platform', 'Argal\'s Renewable Energy & Power vertical covers utility-scale generation, energy storage, hybrid and dispatchable clean power, green molecules, and high-voltage power evacuation. Each sub-sector is structured to support utilities, DISCOMs, industrial off-takers, IPPs, and institutional investors.'],
            ['capabilities', 'feature_grid', 'Portfolio of Clean Energy Solutions', "Solar Energy — Utility ground-mounted, C&I rooftop, floating solar, and solar park development.\nWind & Hybrid — Onshore wind EPC/development and co-located solar-wind hybrid optimization.\nStorage & Dispatchable Power — Grid-scale BESS, RTC/FDRE portfolios, and pumped hydro storage.\nGreen Molecules & Transition — Green hydrogen, green ammonia, and industrial carbon management.\nPower & Grid — HV/EHV transmission lines, AIS/GIS substations, and power evacuation infrastructure."],
            ['applications', 'content', 'Typical Project Scope', 'Site & resource feasibility, land and grid-connectivity evaluation, detailed engineering, turnkey EPC coordination, pooling substation integration, testing/commissioning, and long-term O&M planning.'],
            ['delivery', 'content', 'Proposed Opportunity Reference', 'The 250 MW Utility-Scale Solar Power Project in the Project Portfolio is strictly labelled PROPOSED pending formal verification, site confirmation, and off-take structuring.'],
            ['safety', 'content', 'Quality, Safety & Grid Compliance', 'All renewable generation frameworks emphasize CEA/IEC grid-code readiness, electrical/HV safety controls, and environmental screening.'],
        ],
    ],
    'business/solar-energy' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Solar',
        'sections' => [
            ['overview', 'intro', 'Comprehensive Solar Energy Solutions', 'Photovoltaic solar generation provides scalable, modular clean electricity across utility, commercial, industrial, and water-body applications. Argal structures solar solutions spanning utility ground-mounted plants, rooftop installations, floating PV systems, and shared solar parks.'],
            ['capabilities', 'feature_grid', 'Four Solar Sub-Verticals', "Utility-Scale & Ground-Mounted Solar — Multi-MW grid-connected PV plants with HV pooling.\nRooftop Solar Projects — Industrial, commercial, and institutional self-consumption systems.\nFloating Solar Projects — Reservoir, dam, and canal-mounted PV engineered for marine durability.\nSolar Parks & Project Development — Common infrastructure, land feasibility, and evacuation planning."],
            ['applications', 'content', 'Engineering & Technology Considerations', 'Irradiance modeling, bifacial module and single-axis tracker evaluation, central vs. string inverter architecture, soiling/O&M access roads, SCADA telemetry, and grid-interconnection harmonics compliance.'],
            ['delivery', 'content', 'Commercial & Delivery Options', 'Adaptable across turnkey EPC, IPP/PPA structuring, co-development, PMC, and lifecycle O&M depending on client mandate and bankability requirements.'],
            ['safety', 'content', 'HSE & Sustainability Focus', 'DC arc-flash prevention, safe module handling, working-at-height protocols on rooftops, drainage protection, and end-of-life recycling planning.'],
        ],
    ],
    'business/solar-energy/utility-ground-mounted' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Solar',
        'sections' => [
            ['overview', 'intro', 'Utility-Scale & Ground-Mounted Solar PV', 'Ground-mounted utility solar projects form the backbone of large-scale grid decarbonization, delivering predictable daytime energy for DISCOMs, state/central nodal tenders, and large industrial consumers via ISTS or STU evacuation.'],
            ['capabilities', 'feature_grid', 'Typical Project Scope', "Feasibility & Yield Study — PVsyst modeling, topography, geotechnical pull-out tests, and shading layout.\nCivil & Structural BoP — Site grading, drainage, module mounting structures (MMS), roads, and fencing.\nElectrical & Pooling — DC arrays, inverter stations, IDT/MV cabling, pooling substation, and SCADA.\nGrid Sync & O&M — Relay coordination, CEA/utility commissioning tests, and preventive maintenance."],
            ['applications', 'content', 'Engineering Considerations', 'Bifacial PV modules, fixed-tilt vs. single-axis tracker trade-offs, flood-zone clearance, lightning protection, dry-cleaning robotics readiness, and reactive power capability at the point of common coupling (PCC).'],
            ['delivery', 'content', 'Proposed Reference Brief', 'Inspect the Proposed 250 MW Utility-Scale Solar Power Project in the Portfolio — strictly labelled PROPOSED pending formal verification and approvals.'],
            ['safety', 'content', 'Safety, Quality & Ecology', 'Trenching safety, HV switching permit-to-work, module EL/flash-test QA verification, and minimal soil disturbance/vegetation planning.'],
        ],
    ],
    'business/solar-energy/rooftop' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Solar',
        'sections' => [
            ['overview', 'intro', 'Commercial, Industrial & Institutional Rooftop Solar', 'Rooftop solar enables factories, warehouses, commercial complexes, hospitals, and educational campuses to reduce grid electricity exposure and Scope 2 emissions using unutilized roof area.'],
            ['capabilities', 'feature_grid', 'Typical Applications & Scope', "Industrial Sheds (PEB/Metal Roofs) — Non-penetrating clamp mounting aligned to purlin capacity.\nRCC Flat Roofs — Ballasted or anchored tilt structures with waterproofing protection.\nStructural & Electrical Design — Roof load audit, string layout, net/gross metering, and LT/HT sync.\nPerformance Monitoring — Cloud SCADA dashboards, fault alerting, and scheduled cleaning plans."],
            ['applications', 'content', 'Engagement Models', 'Suitable for CAPEX turnkey EPC ownership or OPEX/PPA frameworks subject to credit review, rooftop tenure, and state net-metering regulations.'],
            ['safety', 'content', 'Rooftop Safety & Fire Protection', 'Edge guardrails, certified lifelines, rapid-shutdown/DC isolator compliance, cable-tray earthing, and safe walkway planning for ongoing maintenance.'],
        ],
    ],
    'business/solar-energy/floating' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Solar',
        'sections' => [
            ['overview', 'intro', 'Floating Solar Photovoltaic (FPV) Projects', 'Floating solar deploys PV arrays on reservoirs, dams, canals, and industrial water bodies — conserving agricultural land while benefiting from natural evaporative cooling effects on module performance.'],
            ['capabilities', 'feature_grid', 'Typical FPV Engineering Scope', "Bathymetry & Hydrological Study — Water-level variation, wave height, wind load, and bed profile.\nFloats & Mooring Systems — UV-stabilized HDPE pontoons, bank/bottom anchoring, and flexible joints.\nMarine-Grade Electricals — Waterproof combiners, floating inverter platforms, and submarine/armored cabling.\nGrid Integration — Shore-side substation tie-in, SCADA monitoring, and bird/debris mitigation."],
            ['applications', 'content', 'Target Water Bodies', 'Irrigation reservoirs, hydroelectric dam forebays (paired with pumped storage or existing grid lines), raw-water storage ponds, and municipal water utility sites.'],
            ['safety', 'content', 'Environmental & Aquatic Safety', 'Water-quality preservation, safe boat/flotation work protocols, electrical leakage/GFCI protection, and ecological screening prior to deployment.'],
        ],
    ],
    'business/solar-energy/solar-parks-development' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Solar',
        'sections' => [
            ['overview', 'intro', 'Solar Parks & Utility Project Development', 'Solar parks aggregate land, internal roads, water drainage, pooling substations, and high-voltage evacuation corridors into shovel-ready zones that lower development risk and accelerate multi-developer deployment.'],
            ['capabilities', 'feature_grid', 'Park Development Lifecycle', "Site Identification & Feasibility — Irradiance, terrain, land-title screening, and proximity to ISTS/STU.\nMaster Planning — Plot demarcation, internal 33kV/66kV networks, and central pooling switchyards.\nApprovals & Connectivity — Statutory coordination, environmental screening, and grid-bay applications.\nCommon Infrastructure EPC — Approach roads, boundary security, drainage, and central SCADA rooms."],
            ['applications', 'content', 'Co-Development Partnerships', 'Structured to collaborate with state nodal agencies, private landowners, IPPs, and institutional funds seeking bankable, pre-engineered solar development hubs.'],
            ['safety', 'content', 'Social & Land Stewardship', 'Transparent stakeholder engagement, fair land-assessment processes, and ecological buffer planning within park master plans.'],
        ],
    ],
    'business/wind-energy' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Wind',
        'sections' => [
            ['overview', 'intro', 'Wind Energy Solutions', 'Onshore wind energy complements daytime solar generation with evening, nighttime, and monsoon output — making it essential for utility-scale hybrid, RTC, and FDRE renewable energy portfolios.'],
            ['capabilities', 'feature_grid', 'Wind Vertical Scope', "Wind Resource Assessment — Met-mast/LiDAR campaigns, wind-rose analysis, and wake modeling.\nOnshore Wind Development — Micrositing, land/RoW assessment, and statutory permitting coordination.\nBalance of Plant (BoP) EPC — Heavy-duty crane pads, access roads, WTG foundations, and internal grid.\nHybrid Integration — Co-located wind-solar pooling and shared substation optimization."],
            ['applications', 'content', 'Engineering Considerations', 'Complex terrain road gradients, rotor-diameter spacing, geotechnical rock-anchor foundations, low-voltage ride-through (LVRT) grid compliance, and seasonal crane logistics.'],
            ['safety', 'content', 'Safety & Environmental Standards', 'Strict heavy-lift rigging plans, nacelle working-at-height certification, lightning protection, and acoustic/avian environmental screening.'],
        ],
    ],
    'business/wind-energy/onshore-epc-development' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Wind',
        'sections' => [
            ['overview', 'intro', 'Onshore Wind EPC & Project Development', 'Delivering onshore wind projects requires coordinated civil, mechanical, heavy-transport, and electrical execution alongside OEM wind turbine generator (WTG) suppliers.'],
            ['capabilities', 'feature_grid', 'Execution Phases', "Micrositing & Soil Investigation — Optimal WTG coordinates, bearing capacity, and flood checks.\nCivil BoP Works — Approach roads for blade trailers, crane hardstands, and RCC gravity/pile foundations.\nElectrical BoP & Evacuation — Unit substations, 33kV internal lines/cables, and central EHV pooling.\nErection & Commissioning — Tower/nacelle/blade hoisting coordination, SCADA integration, and grid sync."],
            ['applications', 'content', 'Target Customers', 'IPPs, captive industrial consumers, hybrid tender winners, and wind OEM partners seeking disciplined BoP package or turnkey execution.'],
            ['safety', 'content', 'QA/QC & Lifting Governance', 'Concrete batching QA, anchor-bolt tension verification, wind-speed cut-offs for hoisting, and documented commissioning test sheets.'],
        ],
    ],
    'business/battery-energy-storage' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'BESS',
        'sections' => [
            ['overview', 'intro', 'Battery Energy Storage Systems (BESS)', 'Utility-scale and standalone BESS transform intermittent solar and wind output into dispatchable, grid-supporting power capable of peak shifting, frequency regulation, voltage support, and firming renewable supply.'],
            ['capabilities', 'feature_grid', 'Core BESS Architecture & Services', "System Sizing & Feasibility — Duration modeling (2–4+ hr), degradation curves, and cycling profiles.\nContainerized LFP Enclosures — Liquid-cooled racks, BMS, thermal management, and fire suppression.\nPCS & EMS Integration — Bi-directional inverters, power-plant controllers, and dispatch telemetry.\nGrid & Safety Compliance — HV interconnection, UL 9540A / IEC safety alignment, and O&M planning."],
            ['applications', 'content', 'Key Grid & C&I Use Cases', 'Co-located Solar+BESS, standalone ancillary-services storage, peak-demand shaving for heavy industry/data centers, transmission-deferral support, and FDRE tender portfolios.'],
            ['safety', 'content', 'Thermal Safety & Lifecycle Circularity', 'Deflagration venting, gas detection, emergency-response coordination with local fire authorities, and future battery recycling alignment via Argal Circular.'],
        ],
    ],
    'business/hybrid-energy' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Hybrid',
        'sections' => [
            ['overview', 'intro', 'Solar-Wind Hybrid & Renewable Energy Hybrid Projects', 'Combining solar and wind generation at a shared interconnection point increases capacity utilization factor (CUF), smooths diurnal and seasonal generation volatility, and maximizes existing transmission corridor efficiency.'],
            ['capabilities', 'feature_grid', 'Hybrid Configurations', "Co-Located Wind-Solar — Shared land corridors, roads, pooling switchyard, and HV evacuation bay.\nVirtual / Multi-Site Hybrid — Geographically diverse solar and wind assets aggregated via ISTS.\nStorage-Coupled Hybrid — Adding BESS to capture curtailment/excess generation for evening peaks.\nUnified Hybrid SCADA — Single point-of-control dispatch and forecasting interface."],
            ['applications', 'content', 'Engineering Considerations', 'Curtailment vs. transformer oversizing studies, reactive power control across mixed inverter types, dynamic scheduling/deviation-settlement alignment, and phased commissioning sequencing.'],
            ['delivery', 'content', 'Synergy with Argal Energy 24x7', 'Conceptually integrated with Argal Energy 24x7 forecasting and dispatch analytics to optimize multi-technology renewable portfolios.'],
        ],
    ],
    'business/rtc-fdre' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Hybrid',
        'sections' => [
            ['overview', 'intro', 'Round-the-Clock (RTC) & Firm/Dispatchable Renewable Energy (FDRE)', 'RTC and FDRE supply structures answer the defining challenge of the clean energy transition: delivering predictable, demand-matched renewable power across morning, midday, evening peak, and overnight hours.'],
            ['capabilities', 'feature_grid', 'Portfolio Building Blocks', "Oversized Solar + Wind Mix — Complementary diurnal and seasonal resource profiles.\nBESS & Pumped Storage — Short-duration (2–4 hr) and long-duration (6–8+ hr) shifting.\nDemand-Profile Matching — Hourly load-shape simulation for DISCOMs and 24×7 industrial loads.\nCommercial & PPA Structuring — Assured peak supply, availability frameworks, and risk allocation."],
            ['applications', 'content', 'Target Off-Takers', 'State DISCOMs, central renewable tendering agencies, data centers, green steel/cement producers, aluminum smelters, and green hydrogen electrolyzers requiring continuous clean electricity.'],
            ['safety', 'content', 'Transparency Note', 'All FDRE/RTC portfolio figures are evaluated on a project-specific basis during DPR and bid modeling; no unverified operational CUF claims are displayed.'],
        ],
    ],
    'business/pumped-storage' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Infrastructure',
        'sections' => [
            ['overview', 'intro', 'Pumped Storage Projects (PSP)', 'Pumped hydro storage provides proven, long-duration, grid-scale energy storage capable of storing surplus daytime renewable generation and dispatching multi-hour evening and peak power with strong inertia and black-start support.'],
            ['capabilities', 'feature_grid', 'PSP Development & Engineering Scope', "Closed-Loop & Off-Stream Screening — Topographical head evaluation and minimal river impact.\nHydraulic & Civil Works — Upper/lower reservoirs, dams/embankments, intake, tunnels, and surge shafts.\nElectromechanical Interface — Reversible pump-turbine units, powerhouse caverns, and GIS switchyards.\nEvacuation & Grid Studies — Dynamic stability, ramping duty, and transmission corridor tie-ins."],
            ['applications', 'content', 'Synergy With Civil & Floating Solar Verticals', 'Leverages Argal\'s dam, barrage, tunnel, and structural engineering frameworks alongside optional floating solar deployment on reservoir surfaces where feasible.'],
            ['safety', 'content', 'Environmental & Geological Discipline', 'Comprehensive geological/seismic mapping, tunneling safety controls, biodiversity screening, and statutory environmental/forest clearance compliance.'],
        ],
    ],
    'business/green-hydrogen' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Hybrid',
        'sections' => [
            ['overview', 'intro', 'Green Hydrogen Solutions', 'Green hydrogen produced via water electrolysis powered by dedicated renewable energy offers a decarbonization pathway for hard-to-abate sectors including fertilizers, refining, steel, heavy mobility, and chemical feedstocks.'],
            ['capabilities', 'feature_grid', 'Value Chain Scope (Framework)', "Dedicated RE Power Supply — Hybrid solar/wind/storage sizing for high electrolyzer utilization.\nWater Treatment & Utilities — Demineralized water plant, cooling towers, and balance-of-plant (BoP).\nElectrolysis Integration — Alkaline vs. PEM technology evaluation and rectifier/DC power design.\nCompression & Storage — Gaseous compression, buffer tanks, loading bays, and hazard zoning."],
            ['applications', 'content', 'Target Industrial Hubs', 'Fertilizer complexes, petroleum refineries, industrial corridors, port-adjacent export hubs, and captive chemical manufacturing clusters.'],
            ['safety', 'content', 'Hydrogen Process Safety', 'HAZOP/SIL risk reviews, ATEX/IEC hazardous-area classification, leak detection, ventilation, and safe flare/vent engineering.'],
        ],
    ],
    'business/green-ammonia' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Hybrid',
        'sections' => [
            ['overview', 'intro', 'Green Ammonia Solutions', 'Green ammonia integrates renewable-powered electrolysis and air-separation nitrogen with catalytic Haber-Bosch synthesis — serving both as a low-carbon fertilizer feedstock and an energy-dense hydrogen carrier for maritime fuel and global export.'],
            ['capabilities', 'feature_grid', 'Concept-to-Export Framework', "Feedstock Integration — Linking dedicated RTC renewable power, water, and green hydrogen.\nSynthesis & Utilities — Coordination with licensed technology OEMs for synthesis loops and ASUs.\nCryogenic Storage & Logistics — Refrigerated tank farms, pipeline corridors, and port jetty interfaces.\nExport Hub Structuring — Long-term off-take, certification readiness, and DFI-aligned financing."],
            ['applications', 'content', 'Primary Applications', 'Low-carbon nitrogenous fertilizers, power-plant co-firing trials, zero-carbon maritime bunker fuel, and international clean-energy trade corridors.'],
            ['safety', 'content', 'Process & Environmental Safeguards', 'Ammonia toxicity dispersion modeling, double-walled refrigerated storage integrity, emergency scrubbers, and strict occupational safety training.'],
        ],
    ],
    'business/carbon-management-energy-transition' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'All',
        'sections' => [
            ['overview', 'intro', 'Carbon Management & Energy Transition', 'Industrial enterprises face increasing commercial, export, and regulatory pressure to decarbonize electricity, process heat, and supply chains. Argal provides structured energy-transition advisory and renewable deployment frameworks.'],
            ['capabilities', 'feature_grid', 'Transition Pathways', "Baseline Energy Audits — Understanding electrical/thermal demand profiles and emissions sources.\nRenewable Procurement Roadmaps — On-site rooftop, open-access solar/wind, hybrid, and RTC options.\nElectrification & Green Fuels — Feasibility evaluation for process electrification, BESS, and green H2.\nCircularity & Verification Readiness — Linking resource recovery (Argal Circular) and auditable reporting."],
            ['applications', 'content', 'Target Industries', 'Manufacturing estates, steel, cement, textiles, chemicals, logistics parks, data centers, and export-oriented corporates preparing for carbon-border reporting regimes.'],
            ['safety', 'content', 'Honest Claims Principle', 'Carbon offsets, emission reductions, and ESG ratings are never assumed or invented; calculations require project-specific metering and recognized verification standards.'],
        ],
    ],
    'business/transmission-lines' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Infrastructure',
        'sections' => [
            ['overview', 'intro', 'HV / EHV Power Transmission Lines', 'High-voltage and extra-high-voltage transmission lines are the arteries connecting remote renewable generation zones to load centers, industrial hubs, and national power grids.'],
            ['capabilities', 'feature_grid', 'Typical Transmission Scope (66kV – 400kV+ Indicative)', "Route Survey & Optimization — Drone/LiDAR corridor mapping, forest/rail/road crossings, and RoW.\nTower Design & Foundations — Lattice steel structures, geotechnical testing, and pile/open foundations.\nErection & Stringing — Tension stringing of ACSR/AL59/HTLS conductors, OPGW fiber, and earthing.\nTesting & Energization — Clearance verification, continuity/insulation checks, and utility hand-over."],
            ['applications', 'content', 'Target Clients', 'Central/state transmission utilities (CTU/STU), renewable energy park developers, IPPs building dedicated evacuation lines, and heavy industrial consumers.'],
            ['safety', 'content', 'Line Construction Safety', 'Induced-voltage grounding, fall-arrest systems on towers, statutory highway/railway block permits, and strict public safety barricading.'],
        ],
    ],
    'business/substations-switchyards' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Infrastructure',
        'sections' => [
            ['overview', 'intro', 'AIS / GIS Substations & Pooling Switchyards', 'Substations and pooling switchyards transform voltage levels, protect critical electrical assets, manage fault isolation, and ensure stable grid synchronization for power generation and distribution networks.'],
            ['capabilities', 'feature_grid', 'Substation Engineering & Execution', "AIS & GIS Configurations — Space-optimized Gas-Insulated (GIS) and Air-Insulated (AIS) bays.\nPrimary Equipment — Power transformers, circuit breakers, CTs/PTs, surge arresters, and busbars.\nCivil & Control Buildings — Transformer foundations, fire walls, cable trenches, and control rooms.\nProtection & Digital Automation — Numerical relays, SAS/SCADA, and IEC 61850 compatibility."],
            ['applications', 'content', 'Typical Voltage Classes', '33kV/132kV/220kV/400kV indicative pooling substations, bay extensions at existing grid substations, and industrial captive receiving stations.'],
            ['safety', 'content', 'Commissioning & Testing Rigor', 'Oil filtration/BDV checks, tan-delta/SFRA tests, relay secondary injection, interlocking verification, and energized bay clearance protocols.'],
        ],
    ],
    'business/power-evacuation-distribution-grid' => [
        'status' => 'draft',
        'verification' => 'draft_copy',
        'schema' => 'Service',
        'project_filter' => 'Infrastructure',
        'sections' => [
            ['overview', 'intro', 'Power Evacuation, Distribution & Grid Infrastructure', 'Reliable grid integration requires end-to-end evacuation engineering alongside modern distribution networks capable of handling bidirectional renewable power flows, EV charging loads, and industrial growth.'],
            ['capabilities', 'feature_grid', 'Grid & Distribution Scope', "Evacuation Planning & Grid Studies — Load-flow, short-circuit, harmonic, and transient stability checks.\nISTS / STU Connectivity Support — Technical dossiers for bay allocation and metering compliance.\nDistribution Modernization — Underground XLPE cabling, RMUs, smart feeders, and loss reduction.\nGrid Automation & Telemetry — RTU/SCADA integration, fault indicators, and outage monitoring."],
            ['applications', 'content', 'Target Stakeholders', 'DISCOMs, smart-city authorities, SEZs and industrial estates, renewable park operators, and microgrid developers.'],
            ['safety', 'content', 'Grid Resilience & Safety', 'Protection coordination, earthing-grid touch/step potential verification, underground cable marking, and safe outage-restoration SOPs.'],
        ],
    ],
];
