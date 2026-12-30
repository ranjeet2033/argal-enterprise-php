# Deliverable C — Detailed Page-Wise Feature & Functionality List

Full 70-row field-level CSV matrix: [PAGE_CONTENT_MATRIX.csv](file:///C:/xampp/htdocs/argal-enterprise-php/docs/PAGE_CONTENT_MATRIX.csv)

## Shared Platform Features (All 70 Pages)
- Sticky dark-slate header with organized mega-menus (`About`, `Business Verticals`, `Technology`, `Projects`, `Corporate`), Search Overlay, `EN/हि` switcher, and collapsible accordion mobile drawer.
- Breadcrumbs with `BreadcrumbList` JSON-LD, distinct sector hero banner (`corporate`, `energy`, `grid`, `infra`, `tech`, `institutional`), sibling section sub-nav, related-pages strip, CTA banner, and 5-column grouped footer.
- Unique `<title>`, `<meta name="description">`, `hreflang`, self-referencing `canonical`, Open Graph tags, and HTTP `404` for nonexistent URLs.

## Module-Specific Features
| Module / Routes | Interactive Features | CMS Controls |
|---|---|---|
| Home (`/`) | WebGL 3D cross-fade hero (4 scenes, Dusk/Day toggle, reduced-motion fallback), Proposed 250 MW card, 4 core pillars, institutional strip | `/admin/pages`, `/admin/media` |
| About & Governance (`02–11`) | Quote/message block (CMD), leadership directory slots, governance/HSE/QA-QC/ESG/SPV structured sections | `/admin/pages` (Draft → Approve → Publish) |
| Renewable, Power & Grid (`12–29`) | Sector hero imagery, capability grids, solar/wind/BESS/hybrid/RTC-FDRE/PSP/H2/NH3/grid scopes, project-filter deep links | `/admin/pages`, `/admin/services` |
| Civil Infra & Models (`30–51`) | Lifecycle `process_flow` diagrams, stakeholder/risk/contractual educational sections (no unverified award claims) | `/admin/pages`, `/admin/services` |
| Technology Divisions (`52–59`) | `Proposed Division · Concept` hero badge, maturity roadmap, use-case grids, partnership CTA | `/admin/technology-divisions` |
| Projects (`60` + `/projects/[slug]`) | Multi-facet filters (Status, Category, Country, Technology), clearable chip, honest empty state, Proposed vs. Awarded separation | `/admin/projects` (explicit evidence checkbox) |
| Gov / PSU & Tenders (`61–62` + `/tenders/[slug]`) | Searchable tender listing (`tender`/`eoi`/`rfq`/`rfp`/`prequalification`), honest empty state | `/admin/tenders` |
| Investors & Global (`63–64`) | Validated investor form, D3/TopoJSON interactive world map (India + target corridors, no fake offices) | `/admin/investors`, `/admin/pages` |
| Partnerships & Vendors (`65–66`) | Validated vendor/supplier/contractor registration form with private document upload | `/admin/partners`, `/admin/vendors` |
| Careers (`67` + `/careers/[slug]`) | Published non-demo job openings only, empty state, resume upload (`storage/private_uploads/`), HR status workflow | `/admin/careers`, `/admin/applications` |
| News & Resources (`68–69` + `/news/[slug]`) | Searchable press releases/announcements, downloads library with pending-upload badges | `/admin/news`, `/admin/resources` |
| Contact & Legal (`70` + `/legal/[slug]`) | Conditional verified email/phone (`tel:`)/WhatsApp/social links, 8 routed enquiry forms, Privacy/Terms/Disclaimer/Cookie drafts | `/admin/enquiries`, `/admin/settings` |
