<?php
/** @var string $route */
/** @var string $pageTitle */
/** @var string $CURRENT_LANG */
$metaDesc = $pageMetaDesc ?? 'Argal Renewable Energy & Infrastructure Development Pvt. Ltd. delivers integrated renewable energy, power transmission, EPC, engineering and infrastructure development solutions.';
$cleanRouteSuffix = $route === '/' ? '' : '/' . ltrim($route, '/');
$hrefEn = site_url('/en' . $cleanRouteSuffix);
$hrefHi = site_url('/hi' . $cleanRouteSuffix);
// Self-referencing canonical respects active locale (/en/... or /hi/...)
if ($route === '/404') {
    $canonicalUrl = site_url('/');
} elseif (($CURRENT_LANG ?? 'en') === 'hi') {
    $canonicalUrl = $hrefHi;
} elseif (($CURRENT_LANG ?? 'en') === 'en' && str_starts_with(trim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/'), 'argal-enterprise-php/en')) {
    $canonicalUrl = $hrefEn;
} else {
    $canonicalUrl = site_url($route);
}
$robotsContent = ($route === '/404' || $route === '/search') ? 'noindex,follow' : 'index,follow';
$htmlDir = class_exists('Argal\\I18n') ? Argal\I18n::dir($CURRENT_LANG) : 'ltr';
$ogLocale = $CURRENT_LANG === 'hi' ? 'hi_IN' : 'en_US';
?>
<!DOCTYPE html>
<html lang="<?= h($CURRENT_LANG) ?>" dir="<?= h($htmlDir) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= h($pageTitle) ?></title>
  <link rel="icon" type="image/svg+xml" href="<?= h(site_url('assets/images/favicon.svg')) ?>">
  <meta name="description" content="<?= h($metaDesc) ?>">
  <meta name="keywords" content="Argal Renewable Energy, solar energy EPC, wind energy, BESS storage, green hydrogen, power transmission, GIS substation, civil infrastructure, highways, bridges, India">
  <meta name="robots" content="<?= h($robotsContent) ?>">
  <meta name="author" content="Argal Renewable Energy & Infrastructure Development Pvt. Ltd.">
  <link rel="canonical" href="<?= h($canonicalUrl) ?>">
  <?php if ($route !== '/404' && $route !== '/search'): ?>
    <link rel="alternate" hreflang="en" href="<?= h($hrefEn) ?>">
    <link rel="alternate" hreflang="hi" href="<?= h($hrefHi) ?>">
    <link rel="alternate" hreflang="x-default" href="<?= h($canonicalUrl) ?>">
  <?php endif; ?>
  <meta property="og:site_name" content="Argal Renewable Energy & Infrastructure Development Pvt. Ltd.">
  <meta property="og:locale" content="<?= h($ogLocale) ?>">
  <meta property="og:url" content="<?= h($canonicalUrl) ?>">
  <meta property="og:title" content="<?= h($pageTitle) ?>">
  <meta property="og:description" content="<?= h($metaDesc) ?>">
  <meta property="og:type" content="website">
  <meta property="og:image" content="<?= h(site_url($pageMeta['image'] ?? 'assets/images/campus.jpg')) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= h($pageTitle) ?>">
  <meta name="twitter:description" content="<?= h($metaDesc) ?>">
  <meta name="twitter:image" content="<?= h(site_url($pageMeta['image'] ?? 'assets/images/campus.jpg')) ?>">
  <link rel="dns-prefetch" href="//fonts.googleapis.com">
  <link rel="dns-prefetch" href="//fonts.gstatic.com">
  <link rel="dns-prefetch" href="//cdn.tailwindcss.com">
  <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <?php if ($route === '/'): ?>
    <link rel="preload" as="image" href="<?= h(site_url('assets/images/campus.jpg')) ?>">
  <?php endif; ?>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <link rel="stylesheet" href="<?= h(site_url('assets/css/style.css')) ?>">
  <script>window.ARGAL_BASE_URL = <?= json_encode(rtrim(BASE_URL, '/')) ?>;</script>
  <?php if ($route === '/'): ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js" defer></script>
  <?php elseif ($route === '/global-presence'): ?>
    <script src="https://cdn.jsdelivr.net/npm/d3@7.9.0/dist/d3.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/topojson-client@3.1.0/dist/topojson-client.min.js"></script>
  <?php endif; ?>
  <script type="application/ld+json">
  <?= json_encode([
      '@context' => 'https://schema.org',
      '@type' => 'Organization',
      'name' => 'Argal Renewable Energy & Infrastructure Development Pvt. Ltd.',
      'slogan' => 'Innovate · Build · Transform',
      'url' => site_url('/'),
      'logo' => site_url('assets/images/argal-logo.jpg'),
      'email' => 'argalrenewableenergy@gmail.com',
      'telephone' => '+91-7580800036',
      'identifier' => [
          '@type' => 'PropertyValue',
          'propertyID' => 'CIN',
          'value' => 'U42201MP2026PTC088807',
      ],
      'address' => [
          '@type' => 'PostalAddress',
          'streetAddress' => 'Madanu, Vijaypur, Sichai Colony, Vijaypur',
          'addressLocality' => 'Sheopur',
          'addressRegion' => 'Madhya Pradesh',
          'postalCode' => '476332',
          'addressCountry' => 'IN',
      ],
  ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
  </script>
</head>
<body class="min-h-screen flex flex-col">
<a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 bg-[#F59E0B] text-slate-950 px-4 py-2 rounded font-semibold text-xs">Skip to main content</a>

<header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/90 text-slate-800 shadow-sm">
  <div class="max-w-7xl mx-auto px-3 sm:px-6 h-16 flex items-center justify-between gap-2 sm:gap-4">
    <a href="<?= h(site_url('/')) ?>" class="flex items-center gap-2.5 sm:gap-3 shrink-0 min-w-0">
      <img src="<?= h(site_url('assets/images/argal-emblem.png')) ?>" alt="Argal Renewable Energy & Infrastructure Development Pvt. Ltd. logo" class="w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-white p-0.5 object-contain border border-[#F59E0B] shrink-0 shadow-sm" decoding="async">
      <div class="min-w-0 leading-tight">
        <div class="font-display font-extrabold text-[13px] sm:text-sm tracking-wide text-[#1E3A5F] leading-tight whitespace-nowrap">
          <span class="sm:hidden">ARGAL</span>
          <span class="hidden sm:inline">ARGAL RENEWABLE ENERGY</span>
        </div>
        <div class="text-[9px] sm:text-[10px] font-semibold text-amber-700 tracking-wide leading-tight mt-0.5 whitespace-nowrap">
          <span class="sm:hidden">Renewable Energy &amp; Infra</span>
          <span class="hidden sm:inline">&amp; INFRASTRUCTURE DEVELOPMENT PVT. LTD.</span>
        </div>
      </div>
    </a>

    <nav class="hidden lg:flex items-center gap-0.5 text-xs font-medium" aria-label="Primary">
      <div class="nav-dropdown relative">
        <button type="button" class="nav-dd-btn px-2.5 py-2 rounded-lg text-slate-700 hover:bg-slate-100 hover:text-[#1E3A5F] flex items-center gap-1 transition" aria-expanded="false"><span><?= h(t('navAbout')) ?></span><span class="text-[10px]">▾</span></button>
        <div class="nav-dropdown-panel absolute left-0 top-full pt-1.5 w-[440px]">
          <div class="bg-white border border-slate-200 rounded-xl shadow-xl p-4 grid grid-cols-2 gap-3">
            <div class="space-y-1">
              <div class="px-2 text-[10px] font-bold uppercase tracking-widest text-amber-700">Corporate</div>
              <a href="<?= h(site_url('/about')) ?>" class="block px-2 py-1.5 rounded hover:bg-slate-100 text-[#1E3A5F] font-semibold">About Overview</a>
              <a href="<?= h(site_url('/about/chairman-message')) ?>" class="block px-2 py-1.5 rounded hover:bg-slate-100 text-slate-700">CMD Message</a>
              <a href="<?= h(site_url('/about/vision-mission-values')) ?>" class="block px-2 py-1.5 rounded hover:bg-slate-100 text-slate-700">Vision, Mission &amp; Values</a>
              <a href="<?= h(site_url('/about/board-leadership')) ?>" class="block px-2 py-1.5 rounded hover:bg-slate-100 text-slate-700">Board &amp; Leadership</a>
              <a href="<?= h(site_url('/about/strengths-capabilities')) ?>" class="block px-2 py-1.5 rounded hover:bg-slate-100 text-slate-700">Strengths &amp; Capabilities</a>
            </div>
            <div class="space-y-1">
              <div class="px-2 text-[10px] font-bold uppercase tracking-widest text-teal-700">Governance</div>
              <a href="<?= h(site_url('/about/governance-management')) ?>" class="block px-2 py-1.5 rounded hover:bg-slate-100 text-slate-700">Governance Structure</a>
              <a href="<?= h(site_url('/about/health-safety-environment')) ?>" class="block px-2 py-1.5 rounded hover:bg-slate-100 text-slate-700">Health, Safety &amp; Env (HSE)</a>
              <a href="<?= h(site_url('/about/quality-assurance')) ?>" class="block px-2 py-1.5 rounded hover:bg-slate-100 text-slate-700">QA/QC Standards</a>
              <a href="<?= h(site_url('/about/esg-sustainability')) ?>" class="block px-2 py-1.5 rounded hover:bg-slate-100 text-slate-700">ESG &amp; Sustainability</a>
              <a href="<?= h(site_url('/about/group-structure-spv')) ?>" class="block px-2 py-1.5 rounded hover:bg-slate-100 text-slate-700">Group &amp; SPV Structure</a>
            </div>
          </div>
        </div>
      </div>

      <div class="nav-dropdown relative">
        <button type="button" class="nav-dd-btn px-2.5 py-2 rounded-lg text-slate-700 hover:bg-slate-100 hover:text-[#1E3A5F] flex items-center gap-1 transition" aria-expanded="false"><span><?= h(t('navBusiness')) ?></span><span class="text-[10px]">▾</span></button>
        <div class="nav-dropdown-panel absolute -left-24 top-full pt-1.5 w-[640px]">
          <div class="bg-white border border-slate-200 rounded-xl shadow-xl p-4 grid grid-cols-3 gap-4">
            <div class="space-y-1">
              <div class="px-2 text-[10px] font-bold uppercase tracking-widest text-amber-700">Renewable Energy</div>
              <a href="<?= h(site_url('/business/renewable-energy')) ?>" class="block px-2 py-1 rounded hover:bg-slate-100 font-semibold text-[#1E3A5F]">Overview Hub</a>
              <a href="<?= h(site_url('/business/solar-energy')) ?>" class="block px-2 py-1 rounded hover:bg-slate-100 text-slate-700">Solar Energy</a>
              <a href="<?= h(site_url('/business/wind-energy')) ?>" class="block px-2 py-1 rounded hover:bg-slate-100 text-slate-700">Wind Energy</a>
              <a href="<?= h(site_url('/business/battery-energy-storage')) ?>" class="block px-2 py-1 rounded hover:bg-slate-100 text-slate-700">BESS Storage</a>
              <a href="<?= h(site_url('/business/hybrid-energy')) ?>" class="block px-2 py-1 rounded hover:bg-slate-100 text-slate-700">Hybrid Projects</a>
              <a href="<?= h(site_url('/business/rtc-fdre')) ?>" class="block px-2 py-1 rounded hover:bg-slate-100 text-slate-700">RTC &amp; FDRE</a>
              <a href="<?= h(site_url('/business/pumped-storage')) ?>" class="block px-2 py-1 rounded hover:bg-slate-100 text-slate-700">Pumped Storage</a>
              <a href="<?= h(site_url('/business/green-hydrogen')) ?>" class="block px-2 py-1 rounded hover:bg-slate-100 text-slate-700">Green Hydrogen</a>
              <a href="<?= h(site_url('/business/green-ammonia')) ?>" class="block px-2 py-1 rounded hover:bg-slate-100 text-slate-700">Green Ammonia</a>
            </div>
            <div class="space-y-1">
              <div class="px-2 text-[10px] font-bold uppercase tracking-widest text-teal-700">Power &amp; Grid</div>
              <a href="<?= h(site_url('/business/transmission-lines')) ?>" class="block px-2 py-1 rounded hover:bg-slate-100 text-slate-700">Transmission Lines</a>
              <a href="<?= h(site_url('/business/substations-switchyards')) ?>" class="block px-2 py-1 rounded hover:bg-slate-100 text-slate-700">Substations &amp; Switchyards</a>
              <a href="<?= h(site_url('/business/power-evacuation-distribution-grid')) ?>" class="block px-2 py-1 rounded hover:bg-slate-100 text-slate-700">Evacuation &amp; Grid</a>
              <div class="px-2 pt-3 text-[10px] font-bold uppercase tracking-widest text-amber-700">Models</div>
              <a href="<?= h(site_url('/business/project-development-models')) ?>" class="block px-2 py-1 rounded hover:bg-slate-100 font-semibold text-[#1E3A5F]">All 11 Delivery Models</a>
              <a href="<?= h(site_url('/business/models/ipp-ppa')) ?>" class="block px-2 py-1 rounded hover:bg-slate-100 text-slate-700">IPP &amp; PPA</a>
              <a href="<?= h(site_url('/business/models/epc-turnkey')) ?>" class="block px-2 py-1 rounded hover:bg-slate-100 text-slate-700">EPC &amp; Turnkey</a>
              <a href="<?= h(site_url('/business/models/dbfot-ppp')) ?>" class="block px-2 py-1 rounded hover:bg-slate-100 text-slate-700">DBFOT / PPP</a>
            </div>
            <div class="space-y-1">
              <div class="px-2 text-[10px] font-bold uppercase tracking-widest text-amber-700">Infrastructure</div>
              <a href="<?= h(site_url('/business/infrastructure')) ?>" class="block px-2 py-1 rounded hover:bg-slate-100 font-semibold text-[#1E3A5F]">Infrastructure Hub</a>
              <a href="<?= h(site_url('/business/infrastructure/roads-highways-expressways')) ?>" class="block px-2 py-1 rounded hover:bg-slate-100 text-slate-700">Roads &amp; Highways</a>
              <a href="<?= h(site_url('/business/infrastructure/bridges-flyovers-tunnels')) ?>" class="block px-2 py-1 rounded hover:bg-slate-100 text-slate-700">Bridges &amp; Tunnels</a>
              <a href="<?= h(site_url('/business/infrastructure/railway-metro')) ?>" class="block px-2 py-1 rounded hover:bg-slate-100 text-slate-700">Railway &amp; Metro</a>
              <a href="<?= h(site_url('/business/infrastructure/dams-barrages-irrigation')) ?>" class="block px-2 py-1 rounded hover:bg-slate-100 text-slate-700">Dams &amp; Irrigation</a>
              <a href="<?= h(site_url('/business/infrastructure/water-supply-pipelines')) ?>" class="block px-2 py-1 rounded hover:bg-slate-100 text-slate-700">Water &amp; Pipelines</a>
              <a href="<?= h(site_url('/business/infrastructure/civil-structural-electrical-engineering')) ?>" class="block px-2 py-1 rounded hover:bg-slate-100 text-slate-700">Civil &amp; Structural Eng.</a>
            </div>
          </div>
        </div>
      </div>

      <div class="nav-dropdown relative">
        <button type="button" class="nav-dd-btn px-2.5 py-2 rounded-lg text-slate-700 hover:bg-slate-100 hover:text-[#1E3A5F] flex items-center gap-1 transition" aria-expanded="false"><span>Technology</span><span class="text-[10px]">▾</span></button>
        <div class="nav-dropdown-panel absolute left-0 top-full pt-1.5 w-64">
          <div class="bg-white border border-slate-200 rounded-xl shadow-xl p-2 space-y-1">
            <a href="<?= h(site_url('/technology')) ?>" class="block px-3 py-1.5 rounded hover:bg-slate-100 font-semibold text-[#1E3A5F]">All 7 Tech Divisions</a>
            <a href="<?= h(site_url('/technology/argal-intelligence')) ?>" class="block px-3 py-1.5 rounded hover:bg-slate-100 text-slate-700">Argal Intelligence</a>
            <a href="<?= h(site_url('/technology/argal-energy-24x7')) ?>" class="block px-3 py-1.5 rounded hover:bg-slate-100 text-slate-700">Argal Energy 24x7</a>
            <a href="<?= h(site_url('/technology/argal-circular')) ?>" class="block px-3 py-1.5 rounded hover:bg-slate-100 text-slate-700">Argal Circular</a>
            <a href="<?= h(site_url('/technology/argal-water-intelligence')) ?>" class="block px-3 py-1.5 rounded hover:bg-slate-100 text-slate-700">Argal Water Intelligence</a>
            <a href="<?= h(site_url('/technology/argal-infratech')) ?>" class="block px-3 py-1.5 rounded hover:bg-slate-100 text-slate-700">Argal InfraTech</a>
            <a href="<?= h(site_url('/technology/argal-rural-transformation')) ?>" class="block px-3 py-1.5 rounded hover:bg-slate-100 text-slate-700">Argal Rural Transformation</a>
            <a href="<?= h(site_url('/technology/argal-risk-intelligence')) ?>" class="block px-3 py-1.5 rounded hover:bg-slate-100 text-slate-700">Argal Risk Intelligence</a>
          </div>
        </div>
      </div>

      <a href="<?= h(site_url('/projects')) ?>" class="px-2.5 py-2 rounded-lg transition <?= $route === '/projects' ? 'bg-amber-50 text-amber-700 font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-[#1E3A5F]' ?>"><?= h(t('navProjects')) ?></a>

      <div class="nav-dropdown relative">
        <button type="button" class="nav-dd-btn px-2.5 py-2 rounded-lg text-slate-700 hover:bg-slate-100 hover:text-[#1E3A5F] flex items-center gap-1 transition" aria-expanded="false"><span>Corporate</span><span class="text-[10px]">▾</span></button>
        <div class="nav-dropdown-panel absolute right-0 top-full pt-1.5 w-60">
          <div class="bg-white border border-slate-200 rounded-xl shadow-xl p-2 space-y-1">
            <a href="<?= h(site_url('/government-institutional')) ?>" class="block px-3 py-1.5 rounded hover:bg-slate-100 text-slate-700">Government &amp; PSU</a>
            <a href="<?= h(site_url('/government/tenders-prequalification')) ?>" class="block px-3 py-1.5 rounded hover:bg-slate-100 text-slate-700">Tenders &amp; EOI</a>
            <a href="<?= h(site_url('/investors')) ?>" class="block px-3 py-1.5 rounded hover:bg-slate-100 text-slate-700">Investors &amp; Financing</a>
            <a href="<?= h(site_url('/global-presence')) ?>" class="block px-3 py-1.5 rounded hover:bg-slate-100 text-slate-700">Global Presence</a>
            <a href="<?= h(site_url('/partnerships')) ?>" class="block px-3 py-1.5 rounded hover:bg-slate-100 text-slate-700">Global Partnerships</a>
            <a href="<?= h(site_url('/partners-vendors')) ?>" class="block px-3 py-1.5 rounded hover:bg-slate-100 text-slate-700">Partners &amp; Vendors</a>
            <a href="<?= h(site_url('/careers')) ?>" class="block px-3 py-1.5 rounded hover:bg-slate-100 text-slate-700">Careers</a>
            <a href="<?= h(site_url('/news-media')) ?>" class="block px-3 py-1.5 rounded hover:bg-slate-100 text-slate-700">News &amp; Media</a>
            <a href="<?= h(site_url('/resources')) ?>" class="block px-3 py-1.5 rounded hover:bg-slate-100 text-slate-700">Resources &amp; Downloads</a>
          </div>
        </div>
      </div>
    </nav>

    <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
      <button type="button" id="openSearchBtn" aria-label="Search website" class="w-10 h-10 sm:w-9 sm:h-9 inline-flex items-center justify-center rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-100 hover:text-[#1E3A5F] transition">
        <svg class="w-4 h-4 sm:w-3.5 sm:h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
      </button>
      <div class="flex items-center rounded-lg border border-slate-300 overflow-hidden text-[11px] h-10 sm:h-9" role="group" aria-label="Language switcher">
        <a href="<?= h($hrefEn) ?>" hreflang="en" class="px-2 sm:px-2.5 h-full inline-flex items-center <?= $CURRENT_LANG === 'en' ? 'bg-[#F59E0B] text-slate-950 font-bold' : 'text-slate-600 hover:bg-slate-100' ?>">EN</a>
        <a href="<?= h($hrefHi) ?>" hreflang="hi" class="px-2 sm:px-2.5 h-full inline-flex items-center <?= $CURRENT_LANG === 'hi' ? 'bg-[#F59E0B] text-slate-950 font-bold' : 'text-slate-600 hover:bg-slate-100' ?>">हि</a>
      </div>
      <a href="<?= h(site_url('/contact')) ?>" class="hidden sm:inline-flex items-center px-4 h-9 rounded-lg bg-[#F59E0B] hover:bg-[#D97706] text-slate-950 font-bold text-xs whitespace-nowrap transition shadow-sm"><?= h(t('navContact')) ?></a>
      <button type="button" id="openMobileMenuBtn" aria-label="Open navigation menu" aria-controls="mobileNavDrawer" aria-expanded="false" class="lg:hidden w-10 h-10 inline-flex items-center justify-center rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>
    </div>
  </div>
</header>

<!-- Search Overlay -->
<div id="searchOverlay" class="hidden fixed inset-0 z-50 bg-[#1E3A5F]/65 backdrop-blur-sm p-4 sm:p-10 flex items-start justify-center" role="dialog" aria-modal="true" aria-label="Site search">
  <div class="w-full max-w-2xl bg-white border border-slate-200 rounded-xl shadow-2xl p-5 text-slate-900 mt-12">
    <div class="flex items-center justify-between mb-3">
      <div class="font-display font-bold text-sm text-[#1E3A5F]">Search Argal Website</div>
      <button type="button" id="closeSearchBtn" class="text-slate-400 hover:text-slate-700 text-sm px-2">✕</button>
    </div>
    <form action="<?= h(site_url('/search')) ?>" method="GET" class="flex gap-2">
      <input name="q" type="search" required placeholder="Search solar, BESS, tenders, infrastructure, projects..." class="flex-1 px-4 py-2.5 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900 focus:outline-none focus:border-[#F59E0B]">
      <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#F59E0B] hover:bg-[#D97706] text-slate-950 font-semibold text-sm transition">Search</button>
    </form>
  </div>
</div>

<!-- Mobile / Tablet Navigation Drawer (Accordion + Touch-Friendly) -->
<div id="mobileNavDrawer" class="hidden fixed inset-0 z-50 bg-[#1E3A5F]/55 backdrop-blur-sm lg:hidden" role="dialog" aria-modal="true" aria-label="Mobile menu">
  <div class="absolute right-0 top-0 bottom-0 w-full max-w-[88vw] sm:max-w-xs bg-white border-l border-slate-200 text-slate-700 flex flex-col shadow-2xl">
    <div class="h-16 px-4 flex items-center justify-between border-b border-slate-200 shrink-0">
      <div class="flex items-center gap-2.5">
        <img src="<?= h(site_url('assets/images/argal-emblem.png')) ?>" alt="Argal Logo" class="w-9 h-9 rounded-full bg-white p-0.5 object-contain border border-[#F59E0B] shrink-0">
        <div>
          <div class="font-display font-extrabold text-sm text-[#1E3A5F] leading-none">ARGAL</div>
          <div class="text-[9px] text-slate-500 leading-tight mt-0.5">Renewable Energy &amp; Infra Pvt. Ltd.</div>
        </div>
      </div>
      <button type="button" id="closeMobileMenuBtn" aria-label="Close navigation menu" class="w-10 h-10 inline-flex items-center justify-center rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100">✕</button>
    </div>
    <nav class="flex-1 overflow-y-auto p-3 space-y-2 text-sm">
      <a href="<?= h(site_url('/')) ?>" class="flex items-center px-3 py-2.5 rounded-lg hover:bg-slate-100 font-semibold text-[#1E3A5F] min-h-[44px]"><?= h(t('navHome')) ?></a>

      <details class="mob-acc rounded-lg bg-slate-50 border border-slate-200" open>
        <summary class="flex items-center justify-between px-3 py-3 font-semibold text-amber-700 cursor-pointer min-h-[44px] text-xs uppercase tracking-wider">
          <span><?= h(t('navAbout')) ?></span>
          <span class="mob-chevron transition-transform">▾</span>
        </summary>
        <div class="px-3 pb-3 space-y-1 text-xs">
          <a href="<?= h(site_url('/about')) ?>" class="block py-2 hover:text-[#1E3A5F]">About Overview</a>
          <a href="<?= h(site_url('/about/chairman-message')) ?>" class="block py-2 hover:text-[#1E3A5F]">CMD Message</a>
          <a href="<?= h(site_url('/about/vision-mission-values')) ?>" class="block py-2 hover:text-[#1E3A5F]">Vision, Mission &amp; Values</a>
          <a href="<?= h(site_url('/about/board-leadership')) ?>" class="block py-2 hover:text-[#1E3A5F]">Board &amp; Leadership</a>
          <a href="<?= h(site_url('/about/governance-management')) ?>" class="block py-2 hover:text-[#1E3A5F]">Governance</a>
          <a href="<?= h(site_url('/about/health-safety-environment')) ?>" class="block py-2 hover:text-[#1E3A5F]">HSE Policy</a>
          <a href="<?= h(site_url('/about/quality-assurance')) ?>" class="block py-2 hover:text-[#1E3A5F]">QA/QC</a>
          <a href="<?= h(site_url('/about/esg-sustainability')) ?>" class="block py-2 hover:text-[#1E3A5F]">ESG &amp; Sustainability</a>
          <a href="<?= h(site_url('/about/group-structure-spv')) ?>" class="block py-2 hover:text-[#1E3A5F]">Group &amp; SPV Structure</a>
        </div>
      </details>

      <details class="mob-acc rounded-lg bg-slate-50 border border-slate-200">
        <summary class="flex items-center justify-between px-3 py-3 font-semibold text-amber-700 cursor-pointer min-h-[44px] text-xs uppercase tracking-wider">
          <span><?= h(t('navBusiness')) ?></span>
          <span class="mob-chevron transition-transform">▾</span>
        </summary>
        <div class="px-3 pb-3 space-y-1 text-xs">
          <a href="<?= h(site_url('/business/renewable-energy')) ?>" class="block py-2 hover:text-[#1E3A5F] font-semibold text-[#1E3A5F]">Renewable Energy Hub</a>
          <a href="<?= h(site_url('/business/solar-energy')) ?>" class="block py-2 hover:text-[#1E3A5F]">Solar Energy</a>
          <a href="<?= h(site_url('/business/wind-energy')) ?>" class="block py-2 hover:text-[#1E3A5F]">Wind Energy</a>
          <a href="<?= h(site_url('/business/battery-energy-storage')) ?>" class="block py-2 hover:text-[#1E3A5F]">BESS Storage</a>
          <a href="<?= h(site_url('/business/hybrid-energy')) ?>" class="block py-2 hover:text-[#1E3A5F]">Hybrid / RTC / FDRE</a>
          <a href="<?= h(site_url('/business/transmission-lines')) ?>" class="block py-2 hover:text-[#1E3A5F]">Power &amp; Grid</a>
          <a href="<?= h(site_url('/business/infrastructure')) ?>" class="block py-2 hover:text-[#1E3A5F]">Civil Infrastructure Hub</a>
          <a href="<?= h(site_url('/business/project-development-models')) ?>" class="block py-2 hover:text-[#1E3A5F]">All 11 Delivery Models</a>
        </div>
      </details>

      <details class="mob-acc rounded-lg bg-slate-50 border border-slate-200">
        <summary class="flex items-center justify-between px-3 py-3 font-semibold text-teal-700 cursor-pointer min-h-[44px] text-xs uppercase tracking-wider">
          <span>Technology Divisions</span>
          <span class="mob-chevron transition-transform">▾</span>
        </summary>
        <div class="px-3 pb-3 space-y-1 text-xs">
          <a href="<?= h(site_url('/technology')) ?>" class="block py-2 hover:text-[#1E3A5F]">Technology Hub</a>
          <a href="<?= h(site_url('/technology/argal-intelligence')) ?>" class="block py-2 hover:text-[#1E3A5F]">Argal Intelligence</a>
          <a href="<?= h(site_url('/technology/argal-energy-24x7')) ?>" class="block py-2 hover:text-[#1E3A5F]">Argal Energy 24x7</a>
          <a href="<?= h(site_url('/technology/argal-water-intelligence')) ?>" class="block py-2 hover:text-[#1E3A5F]">Water Intelligence</a>
          <a href="<?= h(site_url('/technology/argal-infratech')) ?>" class="block py-2 hover:text-[#1E3A5F]">Argal InfraTech</a>
        </div>
      </details>

      <details class="mob-acc rounded-lg bg-slate-50 border border-slate-200">
        <summary class="flex items-center justify-between px-3 py-3 font-semibold text-amber-700 cursor-pointer min-h-[44px] text-xs uppercase tracking-wider">
          <span>Corporate</span>
          <span class="mob-chevron transition-transform">▾</span>
        </summary>
        <div class="px-3 pb-3 space-y-1 text-xs">
          <a href="<?= h(site_url('/projects')) ?>" class="block py-2 hover:text-[#1E3A5F]">Projects Portfolio</a>
          <a href="<?= h(site_url('/government-institutional')) ?>" class="block py-2 hover:text-[#1E3A5F]">Government &amp; PSU</a>
          <a href="<?= h(site_url('/government/tenders-prequalification')) ?>" class="block py-2 hover:text-[#1E3A5F]">Tenders &amp; EOI</a>
          <a href="<?= h(site_url('/investors')) ?>" class="block py-2 hover:text-[#1E3A5F]">Investors</a>
          <a href="<?= h(site_url('/global-presence')) ?>" class="block py-2 hover:text-[#1E3A5F]">Global Presence</a>
          <a href="<?= h(site_url('/partnerships')) ?>" class="block py-2 hover:text-[#1E3A5F]">Partnerships</a>
          <a href="<?= h(site_url('/partners-vendors')) ?>" class="block py-2 hover:text-[#1E3A5F]">Vendors &amp; Registration</a>
          <a href="<?= h(site_url('/careers')) ?>" class="block py-2 hover:text-[#1E3A5F]">Careers</a>
          <a href="<?= h(site_url('/news-media')) ?>" class="block py-2 hover:text-[#1E3A5F]">News &amp; Media</a>
          <a href="<?= h(site_url('/resources')) ?>" class="block py-2 hover:text-[#1E3A5F]">Resources</a>
        </div>
      </details>
    </nav>
    <div class="p-4 border-t border-slate-200 shrink-0">
      <a href="<?= h(site_url('/contact')) ?>" class="flex items-center justify-center w-full py-3 rounded-lg bg-[#F59E0B] hover:bg-[#D97706] text-slate-950 font-bold text-sm min-h-[46px] transition"><?= h(t('navContact')) ?></a>
    </div>
  </div>
</div>

<script>
(function(){
  // Dropdown toggles + outside click + Escape dismiss
  document.querySelectorAll('.nav-dd-btn').forEach(function(btn){
    btn.addEventListener('click', function(e){
      e.stopPropagation();
      var wrap = btn.closest('.nav-dropdown');
      var isOpen = wrap.classList.contains('open');
      document.querySelectorAll('.nav-dropdown.open').forEach(function(o){ o.classList.remove('open'); });
      if (!isOpen) wrap.classList.add('open');
      btn.setAttribute('aria-expanded', String(!isOpen));
    });
  });
  document.addEventListener('click', function(){
    document.querySelectorAll('.nav-dropdown.open').forEach(function(o){
      o.classList.remove('open');
      var b = o.querySelector('.nav-dd-btn');
      if (b) b.setAttribute('aria-expanded', 'false');
    });
  });
  var searchOv = document.getElementById('searchOverlay');
  var openSearch = document.getElementById('openSearchBtn');
  var closeSearch = document.getElementById('closeSearchBtn');
  if (openSearch && searchOv) openSearch.addEventListener('click', function(){ searchOv.classList.remove('hidden'); });
  if (closeSearch && searchOv) closeSearch.addEventListener('click', function(){ searchOv.classList.add('hidden'); });

  var drawer = document.getElementById('mobileNavDrawer');
  var openMob = document.getElementById('openMobileMenuBtn');
  var closeMob = document.getElementById('closeMobileMenuBtn');
  if (openMob && drawer) openMob.addEventListener('click', function(){ drawer.classList.remove('hidden'); openMob.setAttribute('aria-expanded','true'); });
  if (closeMob && drawer) closeMob.addEventListener('click', function(){ drawer.classList.add('hidden'); openMob.setAttribute('aria-expanded','false'); });

  document.addEventListener('keydown', function(e){
    if (e.key === 'Escape') {
      document.querySelectorAll('.nav-dropdown.open').forEach(function(o){ o.classList.remove('open'); });
      if (searchOv) searchOv.classList.add('hidden');
      if (drawer) drawer.classList.add('hidden');
    }
  });
})();
</script>
<main id="main-content" class="flex-1">
