# Risks & Open Questions — Argal Corporate Website

**Date:** 2026-12-30  
**Purpose:** Track technical/security risks and all verified company details required from the client before launch. **No facts have been invented or assumed.**

---

## 1. Technical & Security Risks

| ID | Risk | Severity | Impact | Mitigation |
|---|---|---|---|---|
| **R1** | Default admin password fallback (`argal-setup-change-me`) when `.env` lacks `ADMIN_PASSWORD_HASH` | **High** | Unauthorized CMS access if deployed without `.env` | Remove fallback immediately in Milestone 2; fail closed and require hashed password in DB/`.env`. |
| **R2** | No Git repository / backup currently initialized | **High** | Risk of losing working theme or assets during refactor | Initialize Git + baseline commit (or ZIP backup) before Milestone 1 edits. |
| **R3** | Flat JSON CMS (`data/cms_store.json`) concurrency & scale limits | **Medium** | Data corruption or slow writes with 70+ pages and multiple admins | Migrate to MySQL/MariaDB via PDO with transactions in Milestone 2. |
| **R4** | File upload validation relies only on extension + size | **Medium** | Potential malicious file upload or spoofing | Add `finfo` MIME validation, `is_uploaded_file()`, safe filenames, and non-public download route. |
| **R5** | Subdirectory clean-URL routing fails under `/argal-enterprise-php/` | **Medium** | Clean URLs silently serve Home with HTTP `200` (SEO duplicate content) | Strip dynamic base path in router and return HTTP `404` for unknown slugs. |
| **R6** | Mobile/tablet header navigation missing & `हिन्दी` clipped at `375px` | **Medium** | Poor mobile UX and inaccessible navigation | Implement responsive drawer menu and compact mobile brand header in Milestone 1. |
| **R7** | Runtime Tailwind Play CDN (`cdn.tailwindcss.com`) | **Low–Med** | Extra JS execution, FOUC risk, blocks strict CSP | Compile Tailwind CSS locally into static minified stylesheet. |
| **R8** | Outbound email uses `@mail()` without SMTP auth | **Medium** | Form notifications silently fail on XAMPP/most hosts | Integrate PHPMailer with SMTP settings in `.env` and keep DB inbox as source of truth. |
| **R9** | External CDN dependencies (Three.js, D3, TopoJSON, world-atlas JSON, Google Fonts) | **Low** | Slow or blocked loads in restricted networks | Keep graceful fallbacks (already built in `hero3d.js` & `global-presence.php`) and optionally self-host vendor assets. |

---

## 2. Open Questions Requiring Client / Company Confirmation

These items **must be supplied or approved** by Argal Renewable Energy & Infrastructure Development Pvt. Ltd. before placeholder badges are removed:

### A. Corporate & Legal Identity
1. Exact **CIN** (Corporate Identification Number), **incorporation date**, and **registered office address** (plus branch/regional offices if any).
2. Verified **official phone number(s)** and department emails (general, investor relations, procurement/vendor, HR/careers, media).
3. Official **vector logo** (`.svg` / transparent `.png` in light & dark variants), **favicon**, and **brand guidelines** (if different from the current theme).
4. Approved **Chairman & Managing Director's message**, **Board of Directors**, and **key leadership profiles/photos** (no biographies will be invented).
5. **Social media links** (LinkedIn, X/Twitter, YouTube, etc.), if active.
6. Legal review & final approved copy for **Privacy Policy**, **Terms of Use**, **Cookie Policy**, and **Disclaimer**.

### B. Projects & Technical Claims
7. **250 MW Utility-Scale Solar Project:** confirm whether it should remain strictly labelled **PROPOSED**, and confirm approved site state/region, indicative capacity/off-take structure, and timeline (if shareable).
8. Any **completed, ongoing, or awarded** projects, certifications (**ISO 9001/14001/45001**), empanelements (PSU/DISCOM/MNRE/NHAI), or financial metrics to display.
9. Approved **photography** or stock-license confirmation for additional vertical/project pages beyond the existing 5 images (`campus.jpg`, `solar_wind.jpg`, `bess.jpg`, `bridge.jpg`, `substation.jpg`).

### C. Operations, Languages & Integrations
10. **SMTP provider details** for outbound form notifications (e.g., Google Workspace SMTP, Zoho, Amazon SES, or cPanel mail).
11. **Target production domain** confirmation (`argalrenewableenergy.com` is currently in `robots.txt` and `sitemap.xml`) and hosting environment (cPanel shared hosting vs VPS, root domain vs subdirectory).
12. **Languages required at launch:** full **EN + HI** only, or also **AR (RTL), FR, SW** in Phase 1?
13. **Analytics & compliance:** GA4 / Matomo / Search Console IDs, cookie consent requirement, and whether reCAPTCHA/Cloudflare Turnstile is preferred over the built-in math challenge.
14. **Admin users & roles:** who needs CMS access (Super Admin, Content Editor, HR Manager) and password/2FA policy.
15. **Careers:** initial verified job openings to publish (locations, department, type, application deadline).
