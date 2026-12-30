<section class="hero-stage flex flex-col justify-between">
  <div id="heroWebglMount" class="absolute inset-0 w-full h-full"></div>
  <img id="heroFallbackImg" src="<?= h(site_url('assets/images/campus.jpg')) ?>" alt="Representative clean energy campus concept visual" class="hidden absolute inset-0 w-full h-full object-cover">
  <div class="hero-scrim absolute inset-0 pointer-events-none"></div>
  <div class="absolute inset-0 hero-grid-pattern pointer-events-none opacity-60" aria-hidden="true"></div>

  <div class="relative z-10 max-w-7xl w-full mx-auto px-4 sm:px-6 pt-12 sm:pt-16 lg:pt-20 pb-8 flex-1 flex flex-col justify-between">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
      <!-- Left: Executive Headline & CTAs -->
      <div class="lg:col-span-7">
        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/[0.08] backdrop-blur-md border border-[#F59E0B]/35 text-[10px] sm:text-[11px] font-bold text-[#FDE68A] tracking-wider uppercase">
          <span class="w-2 h-2 rounded-full bg-[#F59E0B] shrink-0"></span>
          <span>Argal Renewable Energy &amp; Infrastructure Development Pvt. Ltd.</span>
        </div>

        <h1 class="mt-5 font-display font-extrabold text-[30px] sm:text-5xl lg:text-[56px] text-white leading-[1.07] tracking-tight">
          <?= h(t('heroHeadline')) ?>
        </h1>

        <p class="mt-5 text-sm sm:text-base lg:text-lg text-slate-200 leading-relaxed max-w-2xl">
          <?= h(t('heroSub')) ?>
        </p>

        <div class="mt-8 flex flex-col sm:flex-row sm:items-center gap-3">
          <a href="<?= h(site_url('/business/renewable-energy')) ?>" class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-slate-950 font-bold text-sm transition shadow-xl shadow-amber-950/35 min-h-[48px]">
            <?= h(t('ctaCapabilities')) ?> <span aria-hidden="true">→</span>
          </a>
          <a href="<?= h(site_url('/projects')) ?>" class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 backdrop-blur-md border border-white/25 text-white font-semibold text-sm transition min-h-[48px]">
            <?= h(t('ctaPortfolio')) ?>
          </a>
        </div>

        <!-- Quick Sector Links Strip -->
        <div class="mt-7 flex flex-wrap gap-x-5 gap-y-2 text-xs text-slate-300">
          <a href="<?= h(site_url('/business/solar-energy')) ?>" class="hover:text-[#F59E0B] transition inline-flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-[#F59E0B]"></span>Solar &amp; Wind</a>
          <a href="<?= h(site_url('/business/battery-energy-storage')) ?>" class="hover:text-[#14B8A6] transition inline-flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-[#14B8A6]"></span>BESS &amp; Grid</a>
          <a href="<?= h(site_url('/business/infrastructure')) ?>" class="hover:text-[#F59E0B] transition inline-flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-[#F59E0B]"></span>Civil Infrastructure</a>
          <a href="<?= h(site_url('/technology')) ?>" class="hover:text-[#14B8A6] transition inline-flex items-center gap-1.5"><span class="w-1 h-1 rounded-full bg-[#14B8A6]"></span>7 Tech Divisions</a>
        </div>
      </div>

      <!-- Right: Frosted Glass Executive Highlight Card -->
      <div class="lg:col-span-5 hidden sm:block">
        <div class="rounded-2xl bg-[#1E3A5F]/65 backdrop-blur-md border border-white/20 p-6 shadow-2xl space-y-5">
          <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
              <img src="<?= h(site_url('assets/images/argal-emblem.png')) ?>" alt="Argal Logo" class="w-10 h-10 rounded-full bg-white p-0.5 object-contain border border-[#F59E0B]/60 shrink-0">
              <div class="text-xs font-display font-bold text-white leading-tight">Featured Brief</div>
            </div>
            <span class="status-pill-dark">PROPOSED</span>
          </div>

          <div class="border-t border-white/10 pt-4">
            <h2 class="font-display font-bold text-lg text-white leading-snug"><?= h(t('proposed250Title')) ?></h2>
            <p class="mt-2 text-xs text-slate-300 leading-relaxed"><?= h(t('proposed250Note')) ?></p>
            <a href="<?= h(site_url('/projects/proj-250mw-solar')) ?>" class="mt-4 inline-flex items-center gap-1.5 text-xs font-bold text-[#F59E0B] hover:text-[#FDE68A] transition">
              Inspect Proposed Project Brief <span aria-hidden="true">→</span>
            </a>
          </div>

          <div class="border-t border-white/10 pt-4 grid grid-cols-3 gap-2 text-center text-[11px]">
            <a href="<?= h(site_url('/government-institutional')) ?>" class="p-2.5 rounded-lg bg-white/[0.06] hover:bg-white/[0.12] border border-white/10 text-slate-200 font-medium transition">Gov &amp; PSU</a>
            <a href="<?= h(site_url('/investors')) ?>" class="p-2.5 rounded-lg bg-white/[0.06] hover:bg-white/[0.12] border border-white/10 text-slate-200 font-medium transition">Investors</a>
            <a href="<?= h(site_url('/global-presence')) ?>" class="p-2.5 rounded-lg bg-white/[0.06] hover:bg-white/[0.12] border border-white/10 text-slate-200 font-medium transition">Global</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Bottom Interactive Scene Dock -->
    <div class="mt-8 sm:mt-10 pt-5 border-t border-white/15 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div class="grid grid-cols-2 sm:flex sm:flex-wrap gap-2" role="group" aria-label="Hero environment selector">
        <button type="button" data-hero-env="campus" class="px-3.5 py-2.5 sm:py-2 rounded-lg text-[11px] sm:text-xs font-semibold bg-white text-slate-950 border border-white transition text-center shadow-sm">Energy Campus</button>
        <button type="button" data-hero-env="solarWind" class="px-3.5 py-2.5 sm:py-2 rounded-lg text-[11px] sm:text-xs font-medium bg-[#1E3A5F]/75 text-slate-100 border border-white/25 hover:border-white/60 transition text-center">Wind &amp; Solar</button>
        <button type="button" data-hero-env="bess" class="px-3.5 py-2.5 sm:py-2 rounded-lg text-[11px] sm:text-xs font-medium bg-[#1E3A5F]/75 text-slate-100 border border-white/25 hover:border-white/60 transition text-center">BESS &amp; Grid</button>
        <button type="button" data-hero-env="bridge" class="px-3.5 py-2.5 sm:py-2 rounded-lg text-[11px] sm:text-xs font-medium bg-[#1E3A5F]/75 text-slate-100 border border-white/25 hover:border-white/60 transition text-center">Highway &amp; Bridge</button>
      </div>
      <span class="hidden md:inline text-[10px] text-slate-200/80">Representative concept visuals only</span>
    </div>
  </div>
  <!-- Signature Amber-to-Teal Bottom Accent Line -->
  <div class="relative z-10 h-1 w-full bg-gradient-to-r from-[#F59E0B] via-[#14B8A6] to-[#38BDF8]" aria-hidden="true"></div>
</section>

<!-- Corporate Overview + Proposed 250 MW Opportunity -->
<section class="bg-[#F1F5F9] py-16 sm:py-20 border-b border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
    <div class="lg:col-span-7">
      <div class="text-[11px] font-bold uppercase tracking-widest text-amber-700"><?= h(t('corpIntroTag')) ?></div>
      <h2 class="mt-2 font-display font-extrabold text-2xl sm:text-4xl text-slate-900 leading-tight"><?= h(t('corpIntroTitle')) ?></h2>
      <p class="mt-4 text-sm sm:text-base text-slate-600 leading-relaxed max-w-2xl"><?= h(t('corpIntroCopy')) ?></p>
      <div class="mt-6 flex flex-wrap gap-3 text-xs font-semibold">
        <a href="<?= h(site_url('/about')) ?>" class="px-4 py-2.5 rounded-lg bg-[#1E3A5F] hover:bg-[#2B4C73] text-white transition">About Argal →</a>
        <a href="<?= h(site_url('/business/project-development-models')) ?>" class="px-4 py-2.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-800 transition">11 Delivery Models</a>
      </div>
    </div>
    <div class="lg:col-span-5 argal-card border-2 border-amber-400/75 p-6 sm:p-7">
      <span class="placeholder-pill"><?= h(t('proposedLabel')) ?></span>
      <h3 class="mt-3.5 font-display font-bold text-xl text-slate-900 leading-snug"><?= h(t('proposed250Title')) ?></h3>
      <p class="mt-2.5 text-xs sm:text-sm text-slate-600 leading-relaxed"><?= h(t('proposed250Note')) ?></p>
      <a href="<?= h(site_url('/projects/proj-250mw-solar')) ?>" class="mt-5 inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-[#1E3A5F] hover:bg-[#2B4C73] text-white text-xs font-semibold transition">
        Inspect Proposed Brief <span aria-hidden="true">→</span>
      </a>
    </div>
  </div>
</section>

<!-- Core Business Pillars -->
<section class="bg-white py-16 sm:py-20">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <?php render_section_heading(
        'Integrated Capabilities',
        'Four Core Pillars Built for Energy & Infrastructure Scale',
        'Representative sector imagery illustrates engineering scope across renewable generation, power evacuation, civil infrastructure, and proposed technology frameworks.'
    ); ?>
    <div class="mt-8 sm:mt-10 grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
      <?php
      $cards = [
        ['/business/renewable-energy', 'assets/images/solar_wind.jpg', 'Renewable Energy', 'Utility-scale Solar, Wind, BESS, Hybrid, RTC/FDRE, Pumped Storage & Green Hydrogen.', 'Sector 01'],
        ['/business/transmission-lines', 'assets/images/substation.jpg', 'Power & Grid', 'HV/EHV transmission lines, GIS/AIS substations & power evacuation infrastructure.', 'Sector 02'],
        ['/business/infrastructure', 'assets/images/bridge.jpg', 'Civil Infrastructure', 'Highways, bridges, rail/metro, dams, canals, pipelines & institutional buildings.', 'Sector 03'],
        ['/technology', 'assets/images/bess.jpg', 'Technology Divisions', 'Seven proposed divisions spanning Intelligence, Energy 24x7, Circular, Water, InfraTech & Risk.', 'Proposed'],
      ];
      foreach ($cards as [$href, $img, $title, $desc, $tag]): ?>
        <article class="argal-card overflow-hidden flex flex-col min-w-0">
          <div class="relative overflow-hidden">
            <img src="<?= h(site_url($img)) ?>" alt="<?= h($title) ?> — representative concept image" class="w-full h-28 sm:h-44 object-cover" loading="lazy" decoding="async">
            <span class="absolute top-2 left-2 sm:top-3 sm:left-3 px-2 sm:px-2.5 py-0.5 rounded-full bg-[#1E3A5F]/90 backdrop-blur-sm text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-[#FDE68A] border border-white/15"><?= h($tag) ?></span>
          </div>
          <div class="p-3 sm:p-5 flex-1 flex flex-col">
            <h3 class="font-display font-bold text-sm sm:text-lg text-slate-900 leading-snug"><?= h($title) ?></h3>
            <p class="mt-1.5 sm:mt-2 text-[11px] sm:text-xs text-slate-600 leading-relaxed flex-1 line-clamp-3 sm:line-clamp-none"><?= h($desc) ?></p>
            <a href="<?= h(site_url($href)) ?>" class="mt-3 sm:mt-4 inline-flex items-center gap-1 text-[11px] sm:text-xs font-bold text-amber-700 hover:text-amber-800">
              Explore <span class="hidden sm:inline">Sector </span><span aria-hidden="true">→</span>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Section: End-to-End Delivery Lifecycle & Business Models (Executive Timeline) -->
<section class="relative bg-[#F1F5F9] py-16 sm:py-24 border-t border-slate-200 overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-12">
    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
      <?php render_section_heading(
          'Execution Framework',
          'End-to-End Lifecycle & Flexible Delivery Models',
          'A disciplined six-stage delivery methodology spanning early-stage feasibility, engineering, procurement, construction, commissioning, and lifecycle operations.'
      ); ?>
      <a href="<?= h(site_url('/business/project-development-models')) ?>" class="inline-flex self-start lg:self-auto items-center gap-2 px-5 py-2.5 rounded-xl bg-[#1E3A5F] hover:bg-[#2B4C73] text-white text-xs font-bold whitespace-nowrap transition shadow-sm">
        Explore All 11 Models <span aria-hidden="true">→</span>
      </a>
    </div>

    <!-- Connected Visual Timeline -->
    <div class="grid grid-cols-2 lg:grid-cols-6 gap-2.5 sm:gap-4">
      <?php
      $stages = [
        ['01', 'Pre-Dev', 'Concept', 'Feasibility, resource & site screening'],
        ['02', 'Design', 'Engineering', 'Detailed design, DPR & BIM planning'],
        ['03', 'Supply', 'Procurement', 'OEM specs, QAP & vendor vetting'],
        ['04', 'Build', 'Construction', 'Civil, mechanical & HV execution'],
        ['05', 'Test', 'Commissioning', 'Grid testing & safety clearance'],
        ['06', 'Operate', 'O&M', 'Monitoring, upkeep & stewardship'],
      ];
      foreach ($stages as $idx => [$num, $tag, $stTitle, $stDesc]):
          $isEven = ($idx % 2 === 0);
          $dotCls = $isEven ? 'bg-[#F59E0B] text-slate-950' : 'bg-[#14B8A6] text-slate-950';
          $topBar = $isEven ? 'border-t-[#F59E0B]' : 'border-t-[#14B8A6]';
          $tagCls = $isEven ? 'bg-amber-50 text-amber-800 border-amber-200/80' : 'bg-teal-50 text-teal-800 border-teal-200/80';
          ?>
        <div class="argal-card w-full p-3 sm:p-4 flex flex-col min-w-0 border-t-[3px] <?= $topBar ?>">
          <div class="flex items-center justify-between gap-2 mb-2.5 sm:mb-3">
            <span class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg <?= $dotCls ?> font-display font-extrabold text-xs sm:text-sm inline-flex items-center justify-center shrink-0 shadow-sm">
              <?= h($num) ?>
            </span>
            <span class="px-2 py-0.5 rounded-full border text-[9px] sm:text-[10px] font-bold uppercase tracking-wider truncate <?= $tagCls ?>"><?= h($tag) ?></span>
          </div>
          <div class="font-display font-bold text-xs sm:text-sm text-[#1E3A5F] leading-snug break-words"><?= h($stTitle) ?></div>
          <p class="mt-1 sm:mt-1.5 text-[10.5px] sm:text-[11px] text-slate-600 leading-relaxed flex-1"><?= h($stDesc) ?></p>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Framed Delivery Models Strip -->
    <div class="rounded-2xl bg-gradient-to-r from-[#1E3A5F] to-[#264E75] text-white p-5 sm:p-6 border border-[#2B527A] shadow-md flex flex-col lg:flex-row lg:items-center gap-4">
      <div class="shrink-0">
        <div class="text-[10px] font-bold uppercase tracking-widest text-[#FDE68A]">Commercial Structures</div>
        <div class="font-display font-bold text-sm text-white mt-0.5">Flexible Engagement Models</div>
      </div>
      <div class="flex flex-wrap gap-2 text-xs lg:ml-auto">
        <?php
        $models = [
          ['/business/models/ipp-ppa', 'IPP & PPA'],
          ['/business/models/epc-turnkey', 'EPC Turnkey'],
          ['/business/models/boo-boot', 'BOO / BOOT'],
          ['/business/models/dbfot-ppp', 'DBFOT / PPP'],
          ['/business/models/joint-ventures-consortium-alliances', 'JV & Consortium'],
          ['/business/models/project-management-consultancy', 'PMC'],
          ['/business/models/operations-maintenance', 'O&M'],
          ['/business/models/investment-project-financing', 'Project Financing'],
        ];
        foreach ($models as [$mUrl, $mLabel]): ?>
          <a href="<?= h(site_url($mUrl)) ?>" class="px-3.5 py-2 rounded-lg bg-white/10 border border-white/20 hover:bg-[#F59E0B] hover:text-slate-950 hover:border-[#F59E0B] text-white font-semibold transition"><?= h($mLabel) ?></a>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- Section: 7 Proposed AI, Technology & Innovation Divisions -->
<section class="bg-white text-slate-900 py-16 sm:py-20 border-t border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-10">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
      <?php render_section_heading(
          'Proposed Innovation Divisions',
          'Seven Technology Frameworks Supporting Clean Energy & Infra',
          'Conceptual divisions structured for analytics, 24x7 dispatch, circularity, water systems, digital construction, rural access, and risk governance.'
      ); ?>
      <a href="<?= h(site_url('/technology')) ?>" class="text-xs font-bold text-teal-700 hover:text-teal-800 whitespace-nowrap">View All Divisions →</a>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4">
      <?php
      $techDivs = [
        ['/technology/argal-intelligence', 'Argal Intelligence', 'Predictive analytics & operations decision-support concept.'],
        ['/technology/argal-energy-24x7', 'Argal Energy 24x7', 'Dispatch & forecasting framework for RTC, FDRE & BESS.'],
        ['/technology/argal-circular', 'Argal Circular', 'Equipment lifecycle recovery & circular economy concept.'],
        ['/technology/argal-water-intelligence', 'Argal Water Intelligence', 'Smart telemetry & flow-analytics concept for water networks.'],
        ['/technology/argal-infratech', 'Argal InfraTech', 'BIM, geospatial survey & digital engineering workflows.'],
        ['/technology/argal-rural-transformation', 'Argal Rural Transformation', 'Decentralized clean energy & rural infrastructure concepts.'],
        ['/technology/argal-risk-intelligence', 'Argal Risk Intelligence', 'Structured project risk & governance analytics concept.'],
      ];
      foreach ($techDivs as [$tUrl, $tName, $tDesc]): ?>
        <a href="<?= h(site_url($tUrl)) ?>" class="argal-card group p-3 sm:p-5 flex flex-col bg-[#F8FAFC] min-w-0">
          <span class="placeholder-pill self-start !text-[9px] sm:!text-[11px] !px-2 !py-0.5">Proposed</span>
          <h3 class="mt-2 sm:mt-3 font-display font-bold text-[13px] sm:text-base text-slate-900 group-hover:text-teal-700 transition leading-snug break-words"><?= h($tName) ?></h3>
          <p class="mt-1 sm:mt-1.5 text-[11px] sm:text-xs text-slate-600 leading-relaxed flex-1"><?= h($tDesc) ?></p>
          <span class="mt-2.5 sm:mt-4 text-[11px] sm:text-xs font-semibold text-amber-700">Explore →</span>
        </a>
      <?php endforeach; ?>
      <a href="<?= h(site_url('/partnerships')) ?>" class="p-3 sm:p-5 rounded-xl bg-gradient-to-br from-amber-50 to-teal-50 border border-amber-300/80 hover:border-amber-500 transition flex flex-col justify-between shadow-sm min-w-0">
        <div>
          <div class="text-[9px] sm:text-[10px] font-bold uppercase tracking-widest text-amber-800">Collaborate</div>
          <h3 class="mt-1.5 sm:mt-2 font-display font-bold text-[13px] sm:text-lg text-[#1E3A5F] leading-snug">Tech &amp; R&amp;D Partnerships</h3>
          <p class="mt-1 sm:mt-1.5 text-[11px] sm:text-xs text-slate-700 leading-relaxed">Partner on OEM solutions, SCADA, storage &amp; innovation.</p>
        </div>
        <span class="mt-2.5 sm:mt-4 inline-flex items-center gap-1 text-[11px] sm:text-xs font-bold text-amber-800">Connect →</span>
      </a>
    </div>
  </div>
</section>

<!-- Section: Governance, HSE, QA/QC & ESG Stewardship -->
<section class="bg-white py-16 sm:py-20 border-t border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-10">
    <?php render_section_heading(
        'Responsible Stewardship',
        'Governance, Safety, Quality & Sustainability',
        'Every project framework embeds disciplined oversight, worker safety, documented QA/QC checks, and long-term environmental responsibility.'
    ); ?>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
      <?php
      $pillars = [
        ['/about/governance-management', 'Corporate Governance', 'Board oversight, ethical procurement, transparent SPV accountability, and compliance discipline.'],
        ['/about/health-safety-environment', 'Health, Safety & Env (HSE)', 'Zero-harm planning, permit-to-work controls, HV safety, and environmental mitigation.'],
        ['/about/quality-assurance', 'QA/QC Standards', 'Stage-gate engineering checks, material testing, FAT witnessing, and commissioning protocols.'],
        ['/about/esg-sustainability', 'ESG & Sustainability', 'Clean-energy transition, water efficiency, worker welfare, and inclusive community focus.'],
      ];
      foreach ($pillars as [$pUrl, $pTitle, $pDesc]): ?>
        <a href="<?= h(site_url($pUrl)) ?>" class="argal-card p-3.5 sm:p-6 flex flex-col min-w-0">
          <div class="w-8 sm:w-10 h-1 rounded-full bg-gradient-to-r from-[#F59E0B] to-[#14B8A6]"></div>
          <h3 class="mt-3 sm:mt-4 font-display font-bold text-[13px] sm:text-base text-slate-900 leading-snug"><?= h($pTitle) ?></h3>
          <p class="mt-1.5 sm:mt-2 text-[11px] sm:text-xs text-slate-600 leading-relaxed flex-1"><?= h($pDesc) ?></p>
          <span class="mt-3 sm:mt-4 text-[11px] sm:text-xs font-bold text-amber-700">Learn More →</span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Section: Board of Directors & Leadership -->
<section class="bg-[#F1F5F9] py-16 sm:py-20 border-t border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-10">
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
      <?php render_section_heading(
          'Board & Leadership',
          'Executive Stewardship & Corporate Governance',
          'Guiding Argal Renewable Energy & Infrastructure Development Pvt. Ltd. with technical discipline, transparent governance, and long-term vision.'
      ); ?>
      <a href="<?= h(site_url('/about/board-leadership')) ?>" class="inline-flex self-start md:self-auto items-center gap-2 px-5 py-2.5 rounded-xl bg-[#1E3A5F] hover:bg-[#2B4C73] text-white text-xs font-bold whitespace-nowrap transition">
        Full Leadership Profiles <span aria-hidden="true">→</span>
      </a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-1 lg:grid-cols-2 gap-3 sm:gap-6">
      <!-- Anil Argal -->
      <article class="argal-card overflow-hidden flex flex-col md:flex-row items-center md:items-stretch text-center md:text-left pt-4 md:pt-0 min-w-0">
        <div class="relative shrink-0 md:w-64 lg:w-60 md:bg-slate-200 md:overflow-hidden md:border-r-[3px] md:border-[#F59E0B]">
          <img src="<?= h(site_url('assets/images/anil-argal.jpg')) ?>" alt="Anil Argal — Founder, Chairman, Managing Director & CEO" class="w-28 h-28 sm:w-32 sm:h-32 md:w-full md:h-full rounded-full md:rounded-none object-cover object-top border-[3px] md:border-0 border-[#F59E0B] shadow-md md:shadow-none mx-auto" loading="lazy" decoding="async">
          <span class="hidden md:inline-block absolute bottom-2 left-2 px-2.5 py-0.5 rounded-full bg-[#1E3A5F]/90 backdrop-blur-sm text-[#FDE68A] border border-[#F59E0B]/60 text-[10px] font-bold uppercase tracking-wider">CMD · CEO</span>
        </div>
        <div class="p-3 sm:p-5 lg:p-6 flex-1 flex flex-col items-center md:items-stretch gap-1.5 sm:gap-3 min-w-0 w-full">
          <span class="md:hidden inline-block px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 border border-amber-200 text-[9px] font-bold uppercase tracking-wider">CMD · CEO</span>
          <div>
            <h3 class="font-display font-extrabold text-sm sm:text-xl text-slate-900 leading-tight">Anil Argal</h3>
            <div class="text-[10px] sm:text-xs text-slate-500 mt-0.5 leading-snug">Founder, Chairman, MD &amp; CEO</div>
          </div>
          <p class="text-[11px] sm:text-xs lg:text-sm text-slate-600 leading-relaxed flex-1 line-clamp-3 md:line-clamp-none">
            Entrepreneur and renewable energy leader with approximately 12 years of experience across solar EPC, project execution, business development, and infrastructure. Holds a B.Tech in Civil Engineering and an MBA with specialization in Sustainability and Renewable Energy.
          </p>
          <div class="w-full pt-2.5 sm:pt-3.5 border-t border-slate-200 flex flex-col md:flex-row md:items-center md:justify-between gap-1.5 sm:gap-2 text-[10px] sm:text-xs">
            <span class="hidden md:inline text-slate-500">B.Tech (Civil) · MBA (RE)</span>
            <a href="<?= h(site_url('/about/chairman-message')) ?>" class="font-bold text-amber-700 hover:underline whitespace-nowrap">Read Message →</a>
          </div>
        </div>
      </article>

      <!-- Pinky Argal -->
      <article class="argal-card overflow-hidden flex flex-col md:flex-row items-center md:items-stretch text-center md:text-left pt-4 md:pt-0 min-w-0">
        <div class="relative shrink-0 md:w-64 lg:w-60 md:bg-[#1E3A5F] md:overflow-hidden md:border-r-[3px] md:border-[#14B8A6]">
          <img src="<?= h(site_url('assets/images/director-avatar.svg')) ?>" alt="Pinky Argal — Director placeholder avatar" class="w-28 h-28 sm:w-32 sm:h-32 md:w-full md:h-full rounded-full md:rounded-none object-cover object-top border-[3px] md:border-0 border-[#14B8A6] bg-[#1E3A5F] shadow-md md:shadow-none mx-auto" loading="lazy" decoding="async">
          <span class="hidden md:inline-block absolute bottom-2 left-2 px-2.5 py-0.5 rounded-full bg-[#1E3A5F]/90 backdrop-blur-sm text-[#5EEAD4] border border-[#14B8A6]/60 text-[10px] font-bold uppercase tracking-wider">Director</span>
        </div>
        <div class="p-3 sm:p-5 lg:p-6 flex-1 flex flex-col items-center md:items-stretch gap-1.5 sm:gap-3 min-w-0 w-full">
          <span class="md:hidden inline-block px-2 py-0.5 rounded-full bg-teal-50 text-teal-800 border border-teal-200 text-[9px] font-bold uppercase tracking-wider">Director</span>
          <div>
            <h3 class="font-display font-extrabold text-sm sm:text-xl text-slate-900 leading-tight">Pinky Argal</h3>
            <div class="text-[10px] sm:text-xs text-slate-500 mt-0.5 leading-snug">Director – Board of Directors</div>
          </div>
          <p class="text-[11px] sm:text-xs lg:text-sm text-slate-600 leading-relaxed flex-1 line-clamp-3 md:line-clamp-none">
            Serves as a Director on the Board of Argal Renewable Energy &amp; Infrastructure Development Pvt. Ltd., contributing to corporate governance, long-term vision, organizational development, and strategic business growth.
          </p>
          <div class="w-full pt-2.5 sm:pt-3.5 border-t border-slate-200 flex flex-col md:flex-row md:items-center md:justify-between gap-1.5 sm:gap-2 text-[10px] sm:text-xs">
            <span class="hidden md:inline text-slate-500">Governance &amp; Strategy</span>
            <a href="<?= h(site_url('/about/board-leadership')) ?>" class="font-bold text-teal-700 hover:underline whitespace-nowrap">View Profile →</a>
          </div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- Section: Verified India Clean Energy Market Context (Clearly Attributed) -->
<section class="bg-gradient-to-r from-[#1E3A5F] via-[#264D73] to-[#1D5668] text-white py-12 sm:py-14 border-y border-white/15">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2 mb-7">
      <div>
        <div class="text-[10px] font-bold uppercase tracking-widest text-[#FDE68A]">Industry Context · India</div>
        <h2 class="mt-1 font-display font-bold text-xl sm:text-2xl text-white">Aligned With India's Clean Energy Transition</h2>
      </div>
      <div class="text-[11px] text-slate-200/85">Source: MNRE / PIB India — National market context (not Argal's installed capacity)</div>
    </div>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="p-5 rounded-xl bg-white/[0.10] border border-white/20 backdrop-blur-sm">
        <div class="font-display font-extrabold text-2xl sm:text-3xl text-[#FDE68A]">500 GW</div>
        <div class="mt-1 text-xs text-slate-100 leading-snug">India's 2030 non-fossil fuel power capacity target</div>
      </div>
      <div class="p-5 rounded-xl bg-white/[0.10] border border-white/20 backdrop-blur-sm">
        <div class="font-display font-extrabold text-2xl sm:text-3xl text-[#5EEAD4]">318+ GW</div>
        <div class="mt-1 text-xs text-slate-100 leading-snug">Non-fossil capacity reached (~56% of installed capacity)</div>
      </div>
      <div class="p-5 rounded-xl bg-white/[0.10] border border-white/20 backdrop-blur-sm">
        <div class="font-display font-extrabold text-2xl sm:text-3xl text-[#FDE68A]">5 MMT/yr</div>
        <div class="mt-1 text-xs text-slate-100 leading-snug">National Green Hydrogen Mission 2030 target</div>
      </div>
      <div class="p-5 rounded-xl bg-white/[0.10] border border-white/20 backdrop-blur-sm">
        <div class="font-display font-extrabold text-2xl sm:text-3xl text-[#5EEAD4]">₹19,744 Cr</div>
        <div class="mt-1 text-xs text-slate-100 leading-snug">Initial outlay under Green Hydrogen Mission (incl. SIGHT)</div>
      </div>
    </div>
  </div>
</section>

<!-- Institutional & Global Strip -->
<section class="bg-[#F8FAFC] text-slate-900 py-10 sm:py-14 border-t border-slate-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-2 md:grid-cols-3 gap-3 sm:gap-6">
    <a href="<?= h(site_url('/government-institutional')) ?>" class="argal-card p-3.5 sm:p-6 min-w-0">
      <div class="text-[9px] sm:text-[11px] font-bold uppercase tracking-widest text-amber-700">Public Sector</div>
      <h3 class="mt-1.5 sm:mt-2 font-display font-bold text-sm sm:text-lg text-[#1E3A5F] leading-snug">Government &amp; PSU</h3>
      <p class="mt-1.5 sm:mt-2 text-[11px] sm:text-xs text-slate-600 leading-relaxed">Structured engagement for ministries, PSUs, DISCOMs, tendering agencies &amp; PPP authorities.</p>
    </a>
    <a href="<?= h(site_url('/investors')) ?>" class="argal-card p-3.5 sm:p-6 min-w-0">
      <div class="text-[9px] sm:text-[11px] font-bold uppercase tracking-widest text-teal-700">Capital &amp; SPVs</div>
      <h3 class="mt-1.5 sm:mt-2 font-display font-bold text-sm sm:text-lg text-[#1E3A5F] leading-snug">Investors &amp; Financing</h3>
      <p class="mt-1.5 sm:mt-2 text-[11px] sm:text-xs text-slate-600 leading-relaxed">Equity/debt structuring, project SPV governance &amp; institutional co-development dialogue.</p>
    </a>
    <a href="<?= h(site_url('/global-presence')) ?>" class="argal-card p-3.5 sm:p-6 col-span-2 md:col-span-1 min-w-0">
      <div class="text-[9px] sm:text-[11px] font-bold uppercase tracking-widest text-amber-700">Target Corridors</div>
      <h3 class="mt-1.5 sm:mt-2 font-display font-bold text-sm sm:text-lg text-[#1E3A5F] leading-snug">Global Presence</h3>
      <p class="mt-1.5 sm:mt-2 text-[11px] sm:text-xs text-slate-600 leading-relaxed">India home market alongside target Africa, Middle East &amp; Asia evaluation corridors.</p>
    </a>
  </div>
</section>

<?php
render_cta_banner(
    'Partner With Argal on Clean Energy & Infrastructure',
    'Connect with our team regarding project opportunities, EPC consortia, vendor registration, or institutional enquiries.',
    'Contact Our Team',
    '/contact',
    'Vendor Registration',
    '/partners-vendors'
);
