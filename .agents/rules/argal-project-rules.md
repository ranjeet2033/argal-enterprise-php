# Argal Renewable Energy Corporate Website — Project Rules

These rules apply to all tasks in `c:\xampp\htdocs\argal-enterprise-php`.

## 1. Preserve the Existing Theme & Brand Identity
- Do **not** redesign the prepared visual identity or delete existing assets in `assets/images/`, `assets/css/`, or `assets/js/` without explicit approval.
- Keep the established design tokens:
  - Navy primary `#071321`, Navy secondary `#0C1B2A`, Deep blue `#142B40`
  - Emerald accent `#13B98D`, Cyan accent `#25BCD0`
  - White `#F7F9FC`, Light background `#F3F6F8`, Muted `#A5B2BF`
  - Fonts: `Plus Jakarta Sans` (display/headings) and `Inter` (body)
- Preserve the interactive Three.js WebGL hero (`assets/js/hero3d.js`) and its reduced-motion/image fallback, plus the D3/TopoJSON world map.

## 2. Zero Fabricated Company Facts
- Never invent project counts, MW capacities, revenues, awards, ISO certifications, client names, partner logos, executive biographies, office addresses, phone numbers, or commissioning dates.
- Clearly mark unverified or proposed items using the `.placeholder-pill` badge (e.g., `PROPOSED`, `Editable Placeholder — Pending Verification`).
- Keep the 250 MW Utility-Scale Solar Project strictly labelled **PROPOSED** unless the user supplies verified documentation.

## 3. Architecture & Reusable Components
- Use clean, strict PHP (`declare(strict_types=1);`) and escape all rendered output with `h()`.
- Build new pages from shared, reusable components/templates instead of duplicating markup across 70+ files.
- Route all external form submissions through server-side validation, CSRF verification, and spam protection.
- Support both clean URLs and query routing cleanly; never silently serve the Home page for unknown routes (return HTTP `404`).

## 4. Security & Data Hygiene
- Never commit or hardcode secrets, API keys, SMTP passwords, or fallback admin passwords.
- Never allow direct public execution in `uploads/` or direct HTTP reads of `data/` or `.env`.
- Use prepared statements (PDO) once migrated to MySQL. Validate uploaded files by MIME type, extension allowlist, and size limit.

## 5. Responsive, Accessible & Multilingual by Default
- Every new layout or navigation change must work cleanly at Desktop (`1440px`), Tablet (`768px`), and Mobile (`375px`) with zero horizontal overflow or clipped controls.
- Keep user-facing text in the translation dictionaries (EN/HI minimum; RTL-ready CSS utilities for future AR support).
- Use semantic HTML, `<label>` elements on form inputs, keyboard-accessible menus, and `alt` text on images.

## 6. Verification Before Completing Any Task
- Run `C:\xampp\php\php.exe -l` on every modified or added PHP file.
- Verify affected pages render with HTTP `200` and zero PHP warnings/notices or browser console errors.
- Make minimal, scoped changes and update relevant docs when architecture or routes change.
