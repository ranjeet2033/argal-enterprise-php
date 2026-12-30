# Performance & Accessibility Report — Baseline & Recommendations

**Date:** 2026-12-30  
**Environment:** Local XAMPP Apache (PHP 8.2.12, HTTP/1.1)

## Baseline Observations (Verified)
- **Hero Media & 3D WebGL:** `hero3d.js` and `three.min.js` are loaded with `defer`, reducing render-blocking JS on `/`. Automatic fallback to static `<img>` when WebGL is unavailable or `prefers-reduced-motion: reduce` is enabled.
- **Image Sizing:** All `5` hero/vertical JPGs are `1280×720` (`16:9`, `173–252 KB`), matching the shader aspect ratio cleanly. Below-the-fold images use `loading="lazy"`.
- **Route Efficiency:** All `70` public routes are server-side rendered PHP with lightweight HTML and zero SPA hydration lag; D3/TopoJSON loads **only** on `/global-presence`.
- **Accessibility Baseline:** Skip-to-content link, semantic `<header>`/`<nav>`/`<main>`/`<footer>`, single `<h1>` per page (verified across all `70/70` routes), explicit form `<label>` elements, `aria-expanded`/`aria-controls` on mega-menus & mobile drawer (reset on outside click), `Escape` dismiss, `dir` support for future RTL, zero horizontal overflow at `1440px`, `768px`, and `375px`.

## Recommended Production Optimizations (Next Pass)
- [ ] **Compile Tailwind CSS locally** via CLI (`assets/css/app.min.css`) to remove `cdn.tailwindcss.com` runtime JS parsing (~120 KB+) and enable strict CSP.
- [ ] **Generate WebP/AVIF variants** and responsive `srcset` (`640w`, `960w`, `1280w`) for all images once final photography is approved.
- [ ] **Enable Apache `mod_deflate` (gzip/brotli)** and `Cache-Control` immutable headers for versioned CSS/JS/images (never cache `/admin`, `/api`, or CSRF-bearing pages).
- [ ] **Run Lighthouse (Mobile & Desktop)** on the live HTTPS production domain after final images and compiled CSS are deployed; record LCP, CLS, INP, and Accessibility scores.
