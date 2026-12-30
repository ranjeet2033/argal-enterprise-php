# Navigation Architecture & Internal Linking Strategy

**Companion Documents:** [SITEMAP_70_PAGES.md](file:///C:/xampp/htdocs/argal-enterprise-php/docs/SITEMAP_70_PAGES.md) · [PAGE_CONTENT_MATRIX.csv](file:///C:/xampp/htdocs/argal-enterprise-php/docs/PAGE_CONTENT_MATRIX.csv)

---

## 1. Design Goal

Provide effortless access to all **70 primary public-facing routes** without crowding the top bar. Preserve the existing dark-navy (`#071321`) sticky header, emerald (`#13B98D`) accent, and `Plus Jakarta Sans` / `Inter` typography while adding an accessible mobile/tablet drawer and global search.

---

## 2. Top-Level Desktop Header Structure

Keep the primary desktop header clean and scannable (**no 70-link dump**):

### Primary Row
| Slot | Label | Type | Opens / Targets |
|---|---|---|---|
| Brand | `ARGAL` | Link | `/` |
| 1 | `About` | Mega-menu | Routes `02–11` (2 columns: Overview/Leadership + Governance/HSE/QA/ESG/SPV) |
| 2 | `Business Verticals` | Mega-menu | Routes `12–39` (3 columns: Renewable Energy `12–26`, Power & Grid `27–29`, Civil Infrastructure `30–39`) |
| 3 | `Development Models` | Mega-menu | Routes `40–51` (Hub + 2 columns covering all 11 delivery/financing models) |
| 4 | `Technology` | Mega-menu | Routes `52–59` (Hub + 7 AI/Technology/Innovation divisions) |
| 5 | `Projects` | Direct link | `/projects` (Route `60`) |
| 6 | `More ▾` *(or Utility Sub-row / Secondary Menu)* | Dropdown | Government & PSU (`61–62`), Investors (`63`), Global Presence (`64`), Partnerships (`65`), Partners & Vendors (`66`), Careers (`67`), News & Media (`68`), Resources (`69`) |
| Utility | Search Icon (`🔍`) | Button/Modal | Opens quick search bar → submits to `/search?q=...` |
| Utility | `EN` / `हिन्दी` | Toggle | Preserves current route & query parameters |
| CTA | `Contact` | Emerald button | `/contact` (Route `70`) |

> Note: The `CMS` link currently in the public header should move to the **Footer Governance column** (or stay subtle as an icon/link) before production launch so public corporate chrome stays executive-grade.

### Mobile (`375px`) & Tablet (`768px`) Drawer
- Compact brand mark (`ARGAL`) on the left so `🔍`, `EN/हिन्दी`, and `☰` hamburger **never clip** at `375px`.
- Slide-over dark-navy drawer containing expandable accordions for:
  - About (`02–11`)
  - Business Verticals (`12–39`)
  - Project Development Models (`40–51`)
  - Technology Divisions (`52–59`)
  - Projects (`60`)
  - Government & PSU (`61–62`)
  - Investors (`63`)
  - Global Presence (`64`)
  - Partnerships & Vendors (`65–66`)
  - Careers (`67`), News & Media (`68`), Resources (`69`), Contact (`70`)
- Keyboard accessible (`Escape` closes, `aria-expanded` / `aria-controls`, outside-click dismiss).

---

## 3. Section-Level Navigation (Zero Orphan Guarantee)

Every route inside a multi-page section renders:
1. **Breadcrumbs** (`Home / Business Verticals / Solar Energy / Floating Solar`) with `BreadcrumbList` JSON-LD.
2. **Active Sidebar / Horizontal Sub-Nav** on hub and child pages listing sibling routes in that parent section (e.g., all 7 divisions on `/technology/*`, all 10 About pages on `/about/*`, all 11 models on `/business/models/*`).
3. **Related Capabilities / Next-Step Strip** (3–4 curated cross-vertical cards defined in `PAGE_CONTENT_MATRIX.csv`).
4. **Contextual CTA Band** pointing to `/contact`, `/partners-vendors`, `/investors`, or `/projects`.

---

## 4. Footer Sitemap Groups (5 Columns)

| Column | Links Included |
|---|---|
| **Brand & Contact** | Logo, full legal name, official email (`argalrenewableenergy@gmail.com`), phone/address placeholders, social slots |
| **About & Governance** | Overview, CMD Message, Vision & Mission, Board & Leadership, Governance, Strengths, HSE, QA/QC, ESG, Group/SPV |
| **Business & Models** | Renewable Energy Hub, Solar, Wind, BESS, Hybrid, RTC/FDRE, Pumped Storage, Green H2/NH3, Transmission, Substations, Infrastructure Hub, Development Models Hub |
| **Technology & Global** | Technology Hub, Argal Intelligence, Energy 24x7, Circular, Water Intelligence, InfraTech, Rural Transformation, Risk Intelligence, Global Presence, Partnerships |
| **Institutional & Corporate** | Projects, Government & PSU, Tenders & EOI, Investors, Partners & Vendors, Careers, News & Media, Resources, Contact, Legal (`/legal/privacy-policy`, `terms-conditions`, `disclaimer`, `cookie-policy`), Admin CMS |

---

## 5. Cross-Vertical Internal Linking Map (Key Clusters)

| Source Cluster | Links To (Bidirectional) |
|---|---|
| Solar / Wind / Hybrid / BESS / RTC-FDRE | `Argal Energy 24x7`, `IPP & PPA`, `EPC & Turnkey`, `Substations & Switchyards`, `Projects` |
| Floating Solar / Pumped Storage | `Dams, Barrages & Irrigation`, `Canals & Water Infrastructure`, `Argal Water Intelligence` |
| Green Hydrogen / Green Ammonia | `Carbon Management`, `Argal Circular`, `Global Presence`, `Partnerships` |
| Roads / Bridges / Rail / Buildings | `Civil, Structural & Electrical Engineering`, `Argal InfraTech`, `DBFOT / PPP`, `QA/QC`, `HSE` |
| Water / Canals / Pipelines | `Argal Water Intelligence`, `Dams & Barrages`, `Argal Rural Transformation` |
| PMC / Consultancy / Government | `Argal Risk Intelligence`, `Tenders & Pre-qualification`, `Joint Ventures & Consortium` |
| Investors / Group SPV | `Investment & Project Financing`, `IPP & PPA`, `ESG & Sustainability`, `Resources` |

---

## 6. Global Search Specification (`/search?q=...`)

- Indexes all **70 primary pages**, plus published `/projects/[slug]`, `/news/[slug]`, `/careers/[slug]`, and `/tenders/[slug]`.
- Matches title, slug, summary/meta description, section tags, and body content (weighted: title > headings > keywords > body).
- Returns grouped results with section badge, snippet highlight, and breadcrumb URL.
- Marks `/search` as `noindex, follow`.
- Shows helpful zero-results state linking to `/projects`, `/business/renewable-energy`, and `/contact`.
