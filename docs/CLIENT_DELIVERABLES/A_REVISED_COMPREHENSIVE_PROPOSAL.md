# Deliverable A — Revised Comprehensive Development Proposal

**Client:** Argal Renewable Energy & Infrastructure Development Pvt. Ltd.  
**Attention:** Anil Argal, Founder, Chairman & Managing Director  
**Prepared By:** VivekTech Team  
**Target Domain:** `argalrenewableenergy.com` *(confirmation & registrar access pending)*

---

## 1. Executive Summary
This proposal consolidates all requirements from the Final Master Website Scope into a single, internationally competitive, scalable corporate digital platform covering **70 primary public pages**, dynamic CMS-driven detail templates, **22 secure Admin CMS modules**, **8 routed enquiry/registration flows**, and **English/Hindi multilingual support** with future expansion readiness.

## 2. Scope Classification (Included vs. Optional vs. Future)

### A. Included in Initial Package (`Built & Verified Locally`)
- Complete **70-page corporate website** spanning Corporate/Identity (`10`), Renewable Energy & Power (`18`), Civil Infrastructure & Engineering (`10`), Project Development & Business Models (`12`), Proposed AI & Technology Divisions (`8`), Projects (`1`), Government/PSU & Tenders (`2`), Investors (`1`), Global Presence (`1`), Partnerships/Vendors (`2`), Careers (`1`), News/Media (`1`), Resources (`1`), Contact (`1`), and Home (`1`).
- **Dynamic detail & system routes:** `/projects/[slug]`, `/news/[slug]`, `/careers/[slug]`, `/tenders/[slug]`, `/legal/[slug]`, `/search`, `/404`, dynamic published-only `/sitemap.xml`.
- **Secure CMS / Admin Panel (`22` modules, `7` RBAC roles):** Independent updates, draft→review→approve→publish workflow, revision history/restore, media library (public/private), live DB dashboard, audit logs.
- **8 Separate Enquiry & Lead Management Flows** with validation, CSRF, honeypot, math anti-spam, rate limiting, consent, private file uploads, and unique `ARG-XXXXXXXX` reference IDs.
- **Responsive Design:** Desktop (`1440px`), Laptop (`1280px`), Tablet (`768px`), Mobile (`390px` & `360px`) with Midnight Slate + Solar Amber Gold theme, WebGL interactive hero (with fallback & reduced-motion support), and D3/TopoJSON world map.
- **Multilingual Launch Foundation:** English (`/en/...`) and Hindi (`/hi/...`) with `hreflang`, self-referencing canonicals, and RTL CSS scaffolding for future Arabic (`ar`).
- **SEO, Security & Backup Foundation:** Meta tags, JSON-LD, `.htaccess` hardening, `database/backup.php` dump script, and `30` days post-launch bug-fix support (per Deliverable H).

### B. Optional Paid Add-Ons (`[Confirm in Deliverable F]`)
- Increasing scope from baseline **40-page allowance to 70 pages** (`+30` pages delta — quote in Deliverable F).
- Full human-reviewed Hindi body translation of all 70 pages (and future AR, FR, SW translation packs).
- Licensed stock photography / custom 3D renders / corporate video production.
- Annual Maintenance Contract (AMC) after the initial 30-day bug-fix support period.
- Paid third-party email workspace (5 mailboxes), domain registration, and managed VPS/cloud hosting renewals.

### C. Future Development Possibilities (`Architecture Ready — Not Active Yet`)
Reserved cleanly inside `integration_endpoints` (`is_enabled = 0`) and RBAC roles so they can be added **without rebuilding the public website**:
1. Investor Login & Secure Data Room Portal.
2. Vendor & Contractor Self-Service Portal.
3. Project Monitoring Dashboard & Project Management System (PMS).
4. Tender & Procurement Management Workflow.
5. CRM & ERP Integration Adapters / Webhooks.
6. AI-Based Business & Project Management Assistant.
7. Advanced Project Analytics & Reporting.
8. Online Document Submission, Review & Verification Workflow.
