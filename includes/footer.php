<?php
$footerEmail = $cms['companyEmail'] ?? 'argalrenewableenergy@gmail.com';
$footerPhone = '';
$footerAddress = '';
$footerHeadOffice = '';
$footerCin = '';
$footerWa = '';
$footerLinkedIn = '';
try {
    $fKv = Argal\Database::connection()
        ->query("SELECT setting_key, setting_value FROM site_settings WHERE is_public = 1")
        ->fetchAll(PDO::FETCH_KEY_PAIR);
    if (!empty($fKv['company_email'])) $footerEmail = trim((string) $fKv['company_email']);
    if (!empty($fKv['company_phone']) && !str_contains((string) $fKv['company_phone'], 'Placeholder')) $footerPhone = trim((string) $fKv['company_phone']);
    if (!empty($fKv['company_address']) && !str_contains((string) $fKv['company_address'], 'Placeholder')) $footerAddress = trim((string) $fKv['company_address']);
    if (!empty($fKv['company_head_office'])) $footerHeadOffice = trim((string) $fKv['company_head_office']);
    if (!empty($fKv['company_cin'])) $footerCin = trim((string) $fKv['company_cin']);
    if (!empty($fKv['company_whatsapp']) && !str_contains((string) $fKv['company_whatsapp'], 'Placeholder')) $footerWa = preg_replace('/[^0-9]/', '', (string) $fKv['company_whatsapp']) ?? '';
    if (!empty($fKv['social_linkedin']) && str_starts_with((string) $fKv['social_linkedin'], 'https://')) $footerLinkedIn = trim((string) $fKv['social_linkedin']);
} catch (Throwable $e) {}
?>
</main>

<footer class="bg-[#1E3A5F] text-slate-200 relative overflow-hidden">
  <!-- Signature Amber -> Teal Top Accent Line -->
  <div class="h-1 w-full bg-gradient-to-r from-[#F59E0B] via-[#14B8A6] to-[#38BDF8]" aria-hidden="true"></div>
  <div class="absolute -right-32 -top-32 w-80 h-80 rounded-full bg-[#F59E0B]/[0.09] blur-3xl pointer-events-none" aria-hidden="true"></div>
  <div class="absolute -left-32 bottom-0 w-80 h-80 rounded-full bg-[#14B8A6]/[0.09] blur-3xl pointer-events-none" aria-hidden="true"></div>

  <!-- Pre-Footer Executive Strip -->
  <div class="relative z-10 border-b border-white/15 bg-[#24456E]/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-7 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div class="flex items-center gap-3.5">
        <img src="<?= h(site_url('assets/images/argal-emblem.png')) ?>" alt="Argal Renewable Energy & Infrastructure Development Pvt. Ltd. logo" class="w-12 h-12 rounded-full bg-white p-0.5 object-contain border border-[#F59E0B]/60 shrink-0 shadow-md">
        <div>
          <div class="font-display font-extrabold text-white text-sm sm:text-base tracking-wide leading-tight">Argal Renewable Energy &amp; Infrastructure Development Pvt. Ltd.</div>
          <div class="text-[11px] text-slate-200/90 mt-0.5">Clean Energy · Power Transmission · Civil Infrastructure · Engineering</div>
        </div>
      </div>
      <div class="flex flex-wrap items-center gap-2.5 text-xs">
        <a href="mailto:<?= h($footerEmail) ?>" class="px-4 py-2.5 rounded-lg bg-white/[0.06] hover:bg-white/[0.12] border border-white/15 text-slate-100 font-medium break-all transition"><?= h($footerEmail) ?></a>
        <a href="<?= h(site_url('/contact')) ?>" class="px-5 py-2.5 rounded-lg bg-[#F59E0B] hover:bg-[#D97706] text-slate-950 font-bold transition whitespace-nowrap">Contact Desk →</a>
      </div>
    </div>
  </div>

  <!-- Main Sitemap: Compact Accordions on Mobile, 5-Column Grid on Tablet/Desktop -->
  <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-12">
    <!-- Mobile View (< 640px) -->
    <div class="sm:hidden space-y-4 text-xs">
      <div class="p-4 rounded-xl bg-white/[0.08] border border-white/15 space-y-2.5 leading-relaxed">
        <p class="text-slate-100 font-medium">Green Energy · Smart Infrastructure · A Sustainable Tomorrow.</p>
        <?php if ($footerCin !== ''): ?><div class="text-slate-200"><strong class="text-white">CIN:</strong> <?= h($footerCin) ?></div><?php endif; ?>
        <?php if ($footerAddress !== ''): ?><div class="text-slate-200/90"><strong class="text-white">Regd. Office:</strong> <?= h($footerAddress) ?></div><?php endif; ?>
        <?php if ($footerHeadOffice !== ''): ?><div class="text-slate-200/90"><strong class="text-white">Head Office:</strong> <?= h($footerHeadOffice) ?></div><?php endif; ?>
        <?php if ($footerPhone !== ''): ?>
          <div class="grid grid-cols-2 gap-2 pt-1.5">
            <?php foreach (array_slice(array_filter(array_map('trim', explode(',', $footerPhone))), 0, 2) as $ph): ?>
              <a href="tel:<?= h(preg_replace('/[^0-9+]/', '', $ph) ?? '') ?>" class="text-center py-2.5 rounded-lg bg-[#F59E0B]/15 border border-[#F59E0B]/40 text-[#FDE68A] font-semibold"><?= h($ph) ?></a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <details class="mob-acc rounded-xl bg-white/[0.07] border border-white/15">
        <summary class="flex items-center justify-between px-4 py-3.5 font-display font-bold uppercase tracking-wider text-white text-[11px] cursor-pointer">
          <span>About &amp; Governance</span><span class="mob-chevron text-[#F59E0B] transition-transform">▾</span>
        </summary>
        <ul class="px-4 pb-3 grid grid-cols-2 gap-x-3 gap-y-2 text-slate-200/90">
          <li><a href="<?= h(site_url('/about')) ?>" class="block py-1 hover:text-[#F59E0B]">About Overview</a></li>
          <li><a href="<?= h(site_url('/about/chairman-message')) ?>" class="block py-1 hover:text-[#F59E0B]">CMD Message</a></li>
          <li><a href="<?= h(site_url('/about/vision-mission-values')) ?>" class="block py-1 hover:text-[#F59E0B]">Vision &amp; Mission</a></li>
          <li><a href="<?= h(site_url('/about/board-leadership')) ?>" class="block py-1 hover:text-[#F59E0B]">Leadership</a></li>
          <li><a href="<?= h(site_url('/about/governance-management')) ?>" class="block py-1 hover:text-[#F59E0B]">Governance</a></li>
          <li><a href="<?= h(site_url('/about/health-safety-environment')) ?>" class="block py-1 hover:text-[#F59E0B]">HSE Policy</a></li>
          <li><a href="<?= h(site_url('/about/quality-assurance')) ?>" class="block py-1 hover:text-[#F59E0B]">QA/QC</a></li>
          <li><a href="<?= h(site_url('/about/esg-sustainability')) ?>" class="block py-1 hover:text-[#F59E0B]">ESG</a></li>
        </ul>
      </details>

      <details class="mob-acc rounded-xl bg-white/[0.07] border border-white/15">
        <summary class="flex items-center justify-between px-4 py-3.5 font-display font-bold uppercase tracking-wider text-white text-[11px] cursor-pointer">
          <span>Business &amp; Models</span><span class="mob-chevron text-[#F59E0B] transition-transform">▾</span>
        </summary>
        <ul class="px-4 pb-3 grid grid-cols-2 gap-x-3 gap-y-2 text-slate-200/90">
          <li><a href="<?= h(site_url('/business')) ?>" class="block py-1 text-white font-semibold hover:text-[#F59E0B]">All Verticals</a></li>
          <li><a href="<?= h(site_url('/business/renewable-energy')) ?>" class="block py-1 hover:text-[#F59E0B]">Renewable Energy</a></li>
          <li><a href="<?= h(site_url('/business/solar-energy')) ?>" class="block py-1 hover:text-[#F59E0B]">Solar Energy</a></li>
          <li><a href="<?= h(site_url('/business/wind-energy')) ?>" class="block py-1 hover:text-[#F59E0B]">Wind Energy</a></li>
          <li><a href="<?= h(site_url('/business/battery-energy-storage')) ?>" class="block py-1 hover:text-[#F59E0B]">BESS Storage</a></li>
          <li><a href="<?= h(site_url('/business/transmission-lines')) ?>" class="block py-1 hover:text-[#F59E0B]">Power &amp; Grid</a></li>
          <li><a href="<?= h(site_url('/business/infrastructure')) ?>" class="block py-1 hover:text-[#F59E0B]">Infrastructure</a></li>
          <li><a href="<?= h(site_url('/business/project-development-models')) ?>" class="block py-1 hover:text-[#F59E0B]">Delivery Models</a></li>
        </ul>
      </details>

      <details class="mob-acc rounded-xl bg-white/[0.07] border border-white/15">
        <summary class="flex items-center justify-between px-4 py-3.5 font-display font-bold uppercase tracking-wider text-white text-[11px] cursor-pointer">
          <span>Technology &amp; Global</span><span class="mob-chevron text-[#14B8A6] transition-transform">▾</span>
        </summary>
        <ul class="px-4 pb-3 grid grid-cols-2 gap-x-3 gap-y-2 text-slate-200/90">
          <li><a href="<?= h(site_url('/technology')) ?>" class="block py-1 hover:text-[#14B8A6]">Tech Hub</a></li>
          <li><a href="<?= h(site_url('/technology/argal-intelligence')) ?>" class="block py-1 hover:text-[#14B8A6]">Intelligence</a></li>
          <li><a href="<?= h(site_url('/technology/argal-energy-24x7')) ?>" class="block py-1 hover:text-[#14B8A6]">Energy 24x7</a></li>
          <li><a href="<?= h(site_url('/technology/argal-water-intelligence')) ?>" class="block py-1 hover:text-[#14B8A6]">Water Intel</a></li>
          <li><a href="<?= h(site_url('/global-presence')) ?>" class="block py-1 hover:text-[#14B8A6]">Global Presence</a></li>
          <li><a href="<?= h(site_url('/partnerships')) ?>" class="block py-1 hover:text-[#14B8A6]">Partnerships</a></li>
        </ul>
      </details>

      <details class="mob-acc rounded-xl bg-white/[0.07] border border-white/15">
        <summary class="flex items-center justify-between px-4 py-3.5 font-display font-bold uppercase tracking-wider text-white text-[11px] cursor-pointer">
          <span>Institutional &amp; Portal</span><span class="mob-chevron text-[#F59E0B] transition-transform">▾</span>
        </summary>
        <ul class="px-4 pb-3 grid grid-cols-2 gap-x-3 gap-y-2 text-slate-200/90">
          <li><a href="<?= h(site_url('/projects')) ?>" class="block py-1 hover:text-[#F59E0B]">Projects</a></li>
          <li><a href="<?= h(site_url('/government-institutional')) ?>" class="block py-1 hover:text-[#F59E0B]">Gov &amp; PSU</a></li>
          <li><a href="<?= h(site_url('/government/tenders-prequalification')) ?>" class="block py-1 hover:text-[#F59E0B]">Tenders &amp; EOI</a></li>
          <li><a href="<?= h(site_url('/investors')) ?>" class="block py-1 hover:text-[#F59E0B]">Investors</a></li>
          <li><a href="<?= h(site_url('/partners-vendors')) ?>" class="block py-1 hover:text-[#F59E0B]">Vendors</a></li>
          <li><a href="<?= h(site_url('/careers')) ?>" class="block py-1 hover:text-[#F59E0B]">Careers</a></li>
          <li><a href="<?= h(site_url('/media-gallery')) ?>" class="block py-1 hover:text-[#F59E0B]">Gallery</a></li>
          <li><a href="<?= h(site_url('/admin/login')) ?>" class="block py-1 text-[#14B8A6] font-semibold">Admin CMS →</a></li>
        </ul>
      </details>
    </div>

    <!-- Tablet & Desktop Grid (>= 640px) -->
    <div class="hidden sm:grid sm:grid-cols-2 lg:grid-cols-5 gap-8 text-xs">
    <!-- Col 1: Profile & Direct Contact -->
    <div class="space-y-3.5">
      <p class="text-[#94A3B8] leading-relaxed">
        Green Energy · Smart Infrastructure · A Sustainable Tomorrow.
      </p>
      <div class="space-y-2 text-[11px] leading-relaxed">
        <?php if ($footerCin !== ''): ?>
          <div class="text-slate-300"><strong class="text-white">CIN:</strong> <?= h($footerCin) ?></div>
        <?php endif; ?>
        <?php if ($footerAddress !== ''): ?>
          <div class="text-[#94A3B8]"><strong class="text-white">Regd. Office:</strong> <?= h($footerAddress) ?></div>
        <?php endif; ?>
        <?php if ($footerHeadOffice !== ''): ?>
          <div class="text-[#94A3B8]"><strong class="text-white">Head Office:</strong> <?= h($footerHeadOffice) ?></div>
        <?php endif; ?>
        <?php if ($footerPhone !== ''): ?>
          <div class="flex flex-wrap gap-x-2 gap-y-1 pt-0.5">
            <?php foreach (array_filter(array_map('trim', explode(',', $footerPhone))) as $ph): ?>
              <a href="tel:<?= h(preg_replace('/[^0-9+]/', '', $ph) ?? '') ?>" class="text-[#F59E0B] hover:text-[#FDE68A] font-semibold whitespace-nowrap"><?= h($ph) ?></a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <?php if ($footerWa !== ''): ?>
          <div><a href="https://wa.me/<?= h($footerWa) ?>" target="_blank" rel="noopener" class="text-[#14B8A6] hover:underline font-medium">WhatsApp Business →</a></div>
        <?php endif; ?>
        <?php if ($footerLinkedIn !== ''): ?>
          <div><a href="<?= h($footerLinkedIn) ?>" target="_blank" rel="noopener" class="text-slate-200 hover:text-[#F59E0B] font-medium">LinkedIn →</a></div>
        <?php endif; ?>
        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/[0.06] border border-white/10 text-[10px] text-slate-300 mt-1">
          <span class="w-1.5 h-1.5 rounded-full bg-[#14B8A6]"></span> EN / हिन्दी Active
        </div>
      </div>
    </div>

    <!-- Col 2: About & Governance -->
    <div>
      <h3 class="font-display font-bold uppercase tracking-wider text-white text-[11px]">About &amp; Governance</h3>
      <div class="w-7 h-0.5 bg-[#F59E0B] mt-2 mb-3.5 rounded-full"></div>
      <ul class="space-y-2 text-slate-200/90">
        <li><a href="<?= h(site_url('/about')) ?>" class="hover:text-[#F59E0B] transition">About Overview</a></li>
        <li><a href="<?= h(site_url('/about/chairman-message')) ?>" class="hover:text-[#F59E0B] transition">CMD Message</a></li>
        <li><a href="<?= h(site_url('/about/vision-mission-values')) ?>" class="hover:text-[#F59E0B] transition">Vision &amp; Mission</a></li>
        <li><a href="<?= h(site_url('/about/board-leadership')) ?>" class="hover:text-[#F59E0B] transition">Board &amp; Leadership</a></li>
        <li><a href="<?= h(site_url('/about/governance-management')) ?>" class="hover:text-[#F59E0B] transition">Governance</a></li>
        <li><a href="<?= h(site_url('/about/health-safety-environment')) ?>" class="hover:text-[#F59E0B] transition">HSE Policy</a></li>
        <li><a href="<?= h(site_url('/about/quality-assurance')) ?>" class="hover:text-[#F59E0B] transition">QA/QC Standards</a></li>
        <li><a href="<?= h(site_url('/about/esg-sustainability')) ?>" class="hover:text-[#F59E0B] transition">ESG &amp; Sustainability</a></li>
        <li><a href="<?= h(site_url('/about/group-structure-spv')) ?>" class="hover:text-[#F59E0B] transition">Group &amp; SPV Structure</a></li>
      </ul>
    </div>

    <!-- Col 3: Business & Models -->
    <div>
      <h3 class="font-display font-bold uppercase tracking-wider text-white text-[11px]">Business &amp; Models</h3>
      <div class="w-7 h-0.5 bg-[#F59E0B] mt-2 mb-3.5 rounded-full"></div>
      <ul class="space-y-2 text-slate-200/90">
        <li><a href="<?= h(site_url('/business/renewable-energy')) ?>" class="hover:text-[#F59E0B] transition">Renewable Energy</a></li>
        <li><a href="<?= h(site_url('/business/solar-energy')) ?>" class="hover:text-[#F59E0B] transition">Solar Energy</a></li>
        <li><a href="<?= h(site_url('/business/wind-energy')) ?>" class="hover:text-[#F59E0B] transition">Wind Energy</a></li>
        <li><a href="<?= h(site_url('/business/battery-energy-storage')) ?>" class="hover:text-[#F59E0B] transition">BESS Storage</a></li>
        <li><a href="<?= h(site_url('/business/hybrid-energy')) ?>" class="hover:text-[#F59E0B] transition">Hybrid / RTC / FDRE</a></li>
        <li><a href="<?= h(site_url('/business/green-hydrogen')) ?>" class="hover:text-[#F59E0B] transition">Green Hydrogen &amp; Ammonia</a></li>
        <li><a href="<?= h(site_url('/business/transmission-lines')) ?>" class="hover:text-[#F59E0B] transition">Transmission &amp; Substations</a></li>
        <li><a href="<?= h(site_url('/business/infrastructure')) ?>" class="hover:text-[#F59E0B] transition">Civil Infrastructure</a></li>
        <li><a href="<?= h(site_url('/business/project-development-models')) ?>" class="hover:text-[#F59E0B] transition">Development Models</a></li>
      </ul>
    </div>

    <!-- Col 4: Technology & Global -->
    <div>
      <h3 class="font-display font-bold uppercase tracking-wider text-white text-[11px]">Technology &amp; Global</h3>
      <div class="w-7 h-0.5 bg-[#14B8A6] mt-2 mb-3.5 rounded-full"></div>
      <ul class="space-y-2 text-slate-200/90">
        <li><a href="<?= h(site_url('/technology')) ?>" class="hover:text-[#14B8A6] transition">Technology Hub</a></li>
        <li><a href="<?= h(site_url('/technology/argal-intelligence')) ?>" class="hover:text-[#14B8A6] transition">Argal Intelligence</a></li>
        <li><a href="<?= h(site_url('/technology/argal-energy-24x7')) ?>" class="hover:text-[#14B8A6] transition">Argal Energy 24x7</a></li>
        <li><a href="<?= h(site_url('/technology/argal-circular')) ?>" class="hover:text-[#14B8A6] transition">Argal Circular</a></li>
        <li><a href="<?= h(site_url('/technology/argal-water-intelligence')) ?>" class="hover:text-[#14B8A6] transition">Water Intelligence</a></li>
        <li><a href="<?= h(site_url('/technology/argal-infratech')) ?>" class="hover:text-[#14B8A6] transition">Argal InfraTech</a></li>
        <li><a href="<?= h(site_url('/global-presence')) ?>" class="hover:text-[#14B8A6] transition">Global Presence</a></li>
        <li><a href="<?= h(site_url('/partnerships')) ?>" class="hover:text-[#14B8A6] transition">Global Partnerships</a></li>
      </ul>
    </div>

    <!-- Col 5: Institutional & Portal -->
    <div>
      <h3 class="font-display font-bold uppercase tracking-wider text-white text-[11px]">Institutional</h3>
      <div class="w-7 h-0.5 bg-[#F59E0B] mt-2 mb-3.5 rounded-full"></div>
      <ul class="space-y-2 text-slate-200/90">
        <li><a href="<?= h(site_url('/projects')) ?>" class="hover:text-[#F59E0B] transition">Project Portfolio</a></li>
        <li><a href="<?= h(site_url('/government-institutional')) ?>" class="hover:text-[#F59E0B] transition">Government &amp; PSU</a></li>
        <li><a href="<?= h(site_url('/government/tenders-prequalification')) ?>" class="hover:text-[#F59E0B] transition">Tenders &amp; EOI</a></li>
        <li><a href="<?= h(site_url('/investors')) ?>" class="hover:text-[#F59E0B] transition">Investors &amp; Financing</a></li>
        <li><a href="<?= h(site_url('/partners-vendors')) ?>" class="hover:text-[#F59E0B] transition">Vendor Registration</a></li>
        <li><a href="<?= h(site_url('/careers')) ?>" class="hover:text-[#F59E0B] transition">Careers</a></li>
        <li><a href="<?= h(site_url('/news-media')) ?>" class="hover:text-[#F59E0B] transition">News &amp; Media</a></li>
        <li><a href="<?= h(site_url('/media-gallery')) ?>" class="hover:text-[#F59E0B] transition">Media Gallery</a></li>
        <li><a href="<?= h(site_url('/resources')) ?>" class="hover:text-[#F59E0B] transition">Resources</a></li>
        <li class="pt-1"><a href="<?= h(site_url('/admin/login')) ?>" class="inline-flex items-center gap-1.5 text-[#14B8A6] hover:text-teal-300 font-semibold transition">Admin Console →</a></li>
      </ul>
    </div>
    </div>
  </div>

  <!-- Bottom Legal Bar -->
  <div class="relative z-10 border-t border-white/15 bg-[#162C47]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-[11px] text-slate-400">
      <div>© <?= date('Y') ?> Argal Renewable Energy &amp; Infrastructure Development Pvt. Ltd. <?= h(t('rightsReserved')) ?></div>
      <div class="flex flex-wrap gap-x-4 gap-y-1">
        <a href="<?= h(site_url('/legal/privacy-policy')) ?>" class="hover:text-[#F59E0B] transition">Privacy Policy</a>
        <a href="<?= h(site_url('/legal/terms-conditions')) ?>" class="hover:text-[#F59E0B] transition">Terms &amp; Conditions</a>
        <a href="<?= h(site_url('/legal/disclaimer')) ?>" class="hover:text-[#F59E0B] transition">Disclaimer</a>
        <a href="<?= h(site_url('/legal/cookie-policy')) ?>" class="hover:text-[#F59E0B] transition">Cookie Policy</a>
        <a href="<?= h(site_url('/sitemap')) ?>" class="hover:text-[#F59E0B] transition">Sitemap</a>
      </div>
    </div>
  </div>
</footer>
<?php render_cookie_banner(); ?>
<?php if ($route === '/'): ?>
  <script src="<?= h(site_url('assets/js/hero3d.js')) ?>" defer></script>
<?php endif; ?>
</body>
</html>
