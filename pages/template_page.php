<?php
declare(strict_types=1);
/** @var array $pageMeta */
/** @var array $allRoutes */

// Load CMS-backed page sections from MySQL (safe fallback to route metadata if DB unavailable)
$cmsPageRow = null;
$cmsSections = [];
try {
    $pdo = Argal\Database::connection();
    $pSt = $pdo->prepare("SELECT id, title, summary, verification_status, seo_title, seo_description, schema_type FROM pages WHERE route_path = :rp AND locale = 'en' LIMIT 1");
    $pSt->execute([':rp' => $pageMeta['route']]);
    $cmsPageRow = $pSt->fetch() ?: null;
    if ($cmsPageRow) {
        $sSt = $pdo->prepare("SELECT section_key, block_type, heading, content_json, sort_order FROM page_sections WHERE page_id = :pid ORDER BY sort_order ASC, id ASC");
        $sSt->execute([':pid' => (int) $cmsPageRow['id']]);
        $cmsSections = $sSt->fetchAll();
    }
} catch (Throwable $e) {
    // Graceful fallback to static route metadata
}

$displayTitle = $cmsPageRow['title'] ?? $pageMeta['title'];
$displayIntro = $cmsPageRow['summary'] ?? $pageMeta['objective'];
$verStatus = $cmsPageRow['verification_status'] ?? $pageMeta['verification'];

// Hindi-specific title/intro overrides for Contact (never claim unreviewed copy is approved)
if (($CURRENT_LANG ?? 'en') === 'hi' && $pageMeta['route'] === '/contact') {
    $displayTitle = t('contactHeadline');
    $displayIntro = t('contactIntro');
}

// Distinct hero variant & purposeful image mapping (eliminates repetitive campus.jpg on unrelated pages)
$routeStr = $pageMeta['route'];
$heroVariant = 'corporate';
$heroImage = null;
if (str_starts_with($routeStr, '/business/transmission') || str_starts_with($routeStr, '/business/substations') || str_starts_with($routeStr, '/business/power-evacuation')) {
    $heroVariant = 'grid';
    $heroImage = 'assets/images/substation.jpg';
} elseif (str_starts_with($routeStr, '/business/solar-energy') || str_starts_with($routeStr, '/business/wind-energy') || str_starts_with($routeStr, '/business/hybrid') || str_starts_with($routeStr, '/business/rtc') || str_starts_with($routeStr, '/business/renewable-energy') || str_starts_with($routeStr, '/business/carbon')) {
    $heroVariant = 'energy';
    $heroImage = 'assets/images/solar_wind.jpg';
} elseif (str_starts_with($routeStr, '/business/battery') || str_starts_with($routeStr, '/business/green-')) {
    $heroVariant = 'energy';
    $heroImage = 'assets/images/bess.jpg';
} elseif (str_starts_with($routeStr, '/business/infrastructure')) {
    $heroVariant = 'infra';
    $heroImage = 'assets/images/bridge.jpg';
} elseif (str_starts_with($routeStr, '/technology')) {
    $heroVariant = 'tech';
    $heroImage = 'assets/images/bess.jpg';
} elseif (str_starts_with($routeStr, '/business/models') || $routeStr === '/business/project-development-models') {
    $heroVariant = 'institutional';
    $heroImage = 'assets/images/campus.jpg';
} elseif (str_starts_with($routeStr, '/about') || str_starts_with($routeStr, '/government') || $routeStr === '/investors' || $routeStr === '/careers' || $routeStr === '/news-media' || $routeStr === '/resources' || $routeStr === '/contact') {
    $heroVariant = 'institutional';
    $heroImage = 'assets/images/solar_wind.jpg';
} else {
    $heroVariant = 'corporate';
    $heroImage = $pageMeta['image'] !== 'assets/images/campus.jpg' ? $pageMeta['image'] : null;
}

$breadcrumbs = [['label' => t('navHome'), 'url' => '/']];
if ($pageMeta['section'] !== 'Core') {
    $breadcrumbs[] = ['label' => $displayTitle, 'url' => $pageMeta['route']];
}

// Honest, visitor-facing status badges (NO internal CMS/admin phrasing)
$statusBadge = null;
if (str_contains(strtolower((string) $verStatus), 'concept')) {
    $statusBadge = 'Proposed Division · Concept';
} elseif (str_contains(strtolower((string) $verStatus), 'placeholder')) {
    $statusBadge = 'Preliminary · Details Pending Verification';
}

render_page_hero(
    $pageMeta['section'],
    $displayTitle,
    $displayIntro,
    $breadcrumbs,
    $pageMeta['primary_cta'],
    $pageMeta['secondary_cta'],
    $heroImage,
    $statusBadge,
    $heroVariant
);

// Honest Hindi notice when viewing /hi/* pages (never claim unreviewed copy is approved)
if (($CURRENT_LANG ?? 'en') === 'hi'): ?>
  <div class="bg-amber-50 border-b border-amber-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-2.5 text-xs text-amber-900">
      <?= h(t('hiReviewNotice')) ?>
    </div>
  </div>
<?php endif;

// Sibling section links (rendered cleanly in the right sidebar — no clunky bar below hero)
$siblings = array_filter($allRoutes, fn($r) => $r['section'] === $pageMeta['section'] && $r['route'] !== $pageMeta['route']);
?>

<section class="bg-[#F1F5F9] py-14">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
      <div class="lg:col-span-8 space-y-6">
        <?php if (!empty($cmsSections)): ?>
          <?php
          $projectFilterLink = null;
          foreach ($cmsSections as $sec):
              $payload = json_decode((string) $sec['content_json'], true) ?: [];
              $bodyText = (string) ($payload['body'] ?? '');
              if (!empty($payload['project_filter']) && $payload['project_filter'] !== 'All') {
                  $projectFilterLink = (string) $payload['project_filter'];
              }
              $bt = (string) $sec['block_type'];
              ?>
              <?php if ($bt === 'quote_message'): ?>
                <div class="bg-white border-2 border-amber-400/60 rounded-xl p-6 sm:p-8">
                  <?php if (stripos((string) $sec['heading'], 'Anil Argal') !== false || $routeStr === '/about/chairman-message'): ?>
                    <div class="flex flex-col sm:flex-row items-center text-center sm:text-left gap-4 sm:gap-5 mb-5">
                      <img src="<?= h(site_url('assets/images/anil-argal.jpg')) ?>" alt="Anil Argal — Founder, Chairman, Managing Director & CEO" class="w-52 h-52 sm:w-64 sm:h-80 rounded-full sm:rounded-2xl object-cover object-top border-[3px] border-[#F59E0B] shrink-0 shadow-lg bg-slate-100 mx-auto sm:mx-0" loading="lazy" decoding="async">
                      <div>
                        <div class="text-[11px] font-bold uppercase tracking-widest text-amber-700">Founder · Chairman · MD &amp; CEO</div>
                        <h2 class="mt-1 font-display font-extrabold text-xl sm:text-2xl text-slate-900"><?= h((string) $sec['heading']) ?></h2>
                      </div>
                    </div>
                  <?php else: ?>
                    <h2 class="font-display font-bold text-xl text-slate-900"><?= h((string) $sec['heading']) ?></h2>
                  <?php endif; ?>
                  <p class="mt-3 text-sm text-slate-700 leading-relaxed"><?= nl2br(h($bodyText)) ?></p>
                </div>
              <?php elseif ($bt === 'process_flow'): ?>
                <div class="bg-gradient-to-br from-[#1E3A5F] to-[#264D73] text-white border border-white/15 rounded-xl p-6 sm:p-8">
                  <?php render_section_heading('Lifecycle Process', (string) $sec['heading'], null, true); ?>
                  <div class="mt-5 grid grid-cols-2 lg:grid-cols-5 gap-2.5 sm:gap-3">
                    <?php
                    $steps = array_filter(array_map('trim', preg_split('/\r?\n/', $bodyText) ?: []));
                    foreach ($steps as $idx => $step):
                        $sp = explode('|', $step, 2);
                        ?>
                      <div class="relative p-3 sm:p-3.5 rounded-lg bg-white/10 border border-white/20 border-t-[3px] <?= ($idx % 2 === 0) ? 'border-t-[#F59E0B]' : 'border-t-[#14B8A6]' ?> hover:border-[#F59E0B] transition min-w-0">
                        <div class="font-display font-bold text-xs text-[#FDE68A] break-words"><?= h($sp[0]) ?></div>
                        <?php if (!empty($sp[1])): ?>
                          <p class="mt-1 text-[10.5px] sm:text-[11px] text-slate-100 leading-snug break-words"><?= h($sp[1]) ?></p>
                        <?php endif; ?>
                      </div>
                    <?php endforeach; ?>
                  </div>
                </div>
              <?php elseif ($bt === 'feature_grid'): ?>
                <div class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8">
                  <?php render_section_heading('Capabilities & Scope', (string) $sec['heading']); ?>
                  <div class="mt-5 grid grid-cols-2 gap-2.5 sm:gap-4">
                    <?php
                    $lines = array_filter(array_map('trim', preg_split('/\r?\n/', $bodyText) ?: []));
                    foreach ($lines as $line):
                        $parts = explode(' — ', $line, 2);
                        $itemTitle = $parts[0];
                        $itemDesc = $parts[1] ?? '';
                        ?>
                      <div class="p-4 rounded-lg bg-[#F1F5F9] border border-slate-200">
                        <div class="font-display font-bold text-sm text-slate-900"><?= h($itemTitle) ?></div>
                        <?php if ($itemDesc !== ''): ?>
                          <p class="mt-1.5 text-xs text-slate-600 leading-relaxed"><?= h($itemDesc) ?></p>
                        <?php endif; ?>
                      </div>
                    <?php endforeach; ?>
                  </div>
                </div>
              <?php else: ?>
                <div class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8">
                  <?php if (stripos((string) $sec['heading'], 'Anil Argal') !== false): ?>
                    <div class="flex flex-col sm:flex-row items-center text-center sm:text-left gap-4 sm:gap-5 mb-5">
                      <img src="<?= h(site_url('assets/images/anil-argal.jpg')) ?>" alt="Anil Argal — Founder, Chairman, Managing Director & CEO" class="w-52 h-52 sm:w-64 sm:h-80 rounded-full sm:rounded-2xl object-cover object-top border-[3px] border-[#F59E0B] shrink-0 shadow-lg bg-slate-100 mx-auto sm:mx-0" loading="lazy" decoding="async">
                      <div>
                        <div class="text-[11px] font-bold uppercase tracking-widest text-amber-700">Founder · Chairman · MD &amp; CEO</div>
                        <h2 class="mt-1 font-display font-extrabold text-xl sm:text-2xl text-slate-900"><?= h((string) $sec['heading']) ?></h2>
                      </div>
                    </div>
                  <?php elseif (stripos((string) $sec['heading'], 'Pinky Argal') !== false): ?>
                    <div class="flex flex-col sm:flex-row items-center text-center sm:text-left gap-4 sm:gap-5 mb-5">
                      <img src="<?= h(site_url('assets/images/director-avatar.svg')) ?>" alt="Pinky Argal — Director placeholder avatar" class="w-52 h-52 sm:w-64 sm:h-80 rounded-full sm:rounded-2xl object-cover object-top border-[3px] border-[#14B8A6] shrink-0 shadow-lg bg-[#1E3A5F] mx-auto sm:mx-0" loading="lazy" decoding="async">
                      <div>
                        <div class="text-[11px] font-bold uppercase tracking-widest text-teal-700">Director · Board of Directors</div>
                        <h2 class="mt-1 font-display font-extrabold text-xl sm:text-2xl text-slate-900"><?= h((string) $sec['heading']) ?></h2>
                      </div>
                    </div>
                  <?php else: ?>
                    <?php render_section_heading(ucfirst(str_replace('_', ' ', (string) $sec['section_key'])), (string) $sec['heading']); ?>
                  <?php endif; ?>
                  <p class="mt-3 text-sm text-slate-700 leading-relaxed"><?= nl2br(h($bodyText)) ?></p>
                </div>
              <?php endif; ?>
          <?php endforeach; ?>

          <?php if ($projectFilterLink): ?>
            <div class="bg-gradient-to-r from-[#1E3A5F] to-[#264D73] text-white rounded-xl p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
              <div>
                <div class="text-[11px] font-bold uppercase tracking-widest text-[#F59E0B]">Relevant Portfolio Filter</div>
                <div class="mt-1 font-display font-bold text-lg">Explore <?= h($projectFilterLink) ?> Project Opportunities</div>
                <p class="mt-1 text-xs text-[#94A3B8]">Strict separation maintained between Proposed opportunities and verified awards.</p>
              </div>
              <a href="<?= h(site_url('/projects?filter=' . urlencode($projectFilterLink))) ?>" class="px-5 py-2.5 rounded bg-[#F59E0B] text-slate-950 font-semibold text-xs whitespace-nowrap self-start sm:self-center">View <?= h($projectFilterLink) ?> Filter →</a>
            </div>
          <?php endif; ?>
        <?php else: ?>
          <div class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8">
            <?php render_section_heading('Overview & Scope', $pageMeta['title'], 'Prepared for: ' . $pageMeta['audience']); ?>
            <div class="mt-6 grid grid-cols-2 gap-2.5 sm:gap-4">
              <?php foreach ($pageMeta['sections'] as $idx => $secName): ?>
                <div class="p-4 rounded-lg bg-[#F1F5F9] border border-slate-200">
                  <div class="text-[10px] font-bold uppercase tracking-widest text-amber-700">Section <?= sprintf('%02d', $idx + 1) ?></div>
                  <div class="mt-1 font-display font-bold text-sm text-slate-900"><?= h($secName) ?></div>
                  <p class="mt-1.5 text-xs text-slate-600 leading-relaxed">Structured CMS content slot. Verified company details, technical specifications, and approved media are managed via the Admin CMS.</p>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <?php
        if ($pageMeta['route'] === '/government/tenders-prequalification'):
            $tQ = trim((string) ($_GET['q'] ?? ''));
            $tRows = [];
            try {
                $tPdo = Argal\Database::connection();
                if ($tQ !== '') {
                    $st = $tPdo->prepare("SELECT * FROM tenders WHERE status='published' AND (title LIKE :q OR summary LIKE :q) ORDER BY id DESC LIMIT 50");
                    $st->execute([':q' => "%{$tQ}%"]);
                    $tRows = $st->fetchAll();
                } else {
                    $tRows = $tPdo->query("SELECT * FROM tenders WHERE status='published' ORDER BY id DESC LIMIT 50")->fetchAll();
                }
            } catch (Throwable $e) {}
            ?>
            <div class="bg-white border border-slate-200 rounded-xl p-6 space-y-4">
              <?php render_section_heading('Published Notices', 'Tenders, EOI, RFQ & RFP Records'); ?>
              <form method="GET" action="<?= h(site_url('/government/tenders-prequalification')) ?>" class="flex gap-2 text-xs">
                <input name="q" value="<?= h($tQ) ?>" placeholder="Search tender title or scope..." class="flex-1 px-3 py-2 rounded border border-slate-300">
                <button class="px-4 py-2 rounded bg-[#1E3A5F] text-white font-semibold">Search</button>
              </form>
              <?php if (empty($tRows)): ?>
                <div class="p-6 rounded-lg bg-[#F1F5F9] border border-slate-200 text-center text-xs text-slate-600">
                  No verified tender, EOI, RFQ, or RFP notices are currently published. Authorized procurement updates are published via the Admin CMS.
                </div>
              <?php else: foreach ($tRows as $tr): ?>
                <a href="<?= h(site_url('/tenders/' . $tr['slug'])) ?>" class="block p-4 rounded-lg bg-[#F1F5F9] border border-slate-200 hover:border-[#F59E0B] transition">
                  <span class="placeholder-pill"><?= h(strtoupper((string)$tr['tender_type'])) ?></span>
                  <div class="mt-2 font-display font-bold text-sm text-slate-900"><?= h($tr['title']) ?></div>
                  <div class="text-xs text-slate-500 mt-0.5"><?= h((string)($tr['issuing_authority'] ?? 'Authority Pending')) ?> · <?= h((string)($tr['tender_status'] ?? '')) ?></div>
                </a>
              <?php endforeach; endif; ?>
            </div>
        <?php
        elseif ($pageMeta['route'] === '/news-media'):
            $nQ = trim((string) ($_GET['q'] ?? ''));
            $nRows = [];
            try {
                $nPdo = Argal\Database::connection();
                if ($nQ !== '') {
                    $st = $nPdo->prepare("SELECT * FROM news_articles WHERE status='published' AND (title LIKE :q OR excerpt LIKE :q) ORDER BY publish_at DESC, id DESC LIMIT 20");
                    $st->execute([':q' => "%{$nQ}%"]);
                    $nRows = $st->fetchAll();
                } else {
                    $nRows = $nPdo->query("SELECT * FROM news_articles WHERE status='published' ORDER BY publish_at DESC, id DESC LIMIT 20")->fetchAll();
                }
            } catch (Throwable $e) {}
            ?>
            <div class="bg-white border border-slate-200 rounded-xl p-6 space-y-4">
              <?php render_section_heading('Newsroom', 'Published Press Releases & Announcements'); ?>
              <form method="GET" action="<?= h(site_url('/news-media')) ?>" class="flex gap-2 text-xs">
                <input name="q" value="<?= h($nQ) ?>" placeholder="Search announcements..." class="flex-1 px-3 py-2 rounded border border-slate-300">
                <button class="px-4 py-2 rounded bg-[#1E3A5F] text-white font-semibold">Search</button>
              </form>
              <?php if (empty($nRows)): ?>
                <div class="p-6 rounded-lg bg-[#F1F5F9] border border-slate-200 text-center text-xs text-slate-600">
                  No official news articles or press releases have been published yet. For media enquiries, contact <a href="mailto:<?= h($cms['companyEmail']) ?>" class="text-amber-700 font-semibold hover:underline"><?= h($cms['companyEmail']) ?></a>.
                </div>
              <?php else: foreach ($nRows as $nr): ?>
                <a href="<?= h(site_url('/news/' . $nr['slug'])) ?>" class="block p-4 rounded-lg bg-[#F1F5F9] border border-slate-200 hover:border-[#F59E0B] transition">
                  <div class="text-[10px] font-bold uppercase tracking-wider text-amber-700"><?= h($nr['article_type']) ?></div>
                  <div class="mt-1 font-display font-bold text-sm text-slate-900"><?= h($nr['title']) ?></div>
                  <p class="mt-1 text-xs text-slate-600"><?= h((string)$nr['excerpt']) ?></p>
                </a>
              <?php endforeach; endif; ?>
            </div>
        <?php
        elseif ($pageMeta['route'] === '/resources'):
            $resRows = [];
            try {
                $rPdo = Argal\Database::connection();
                $resRows = $rPdo->query("SELECT * FROM corporate_resources WHERE status='published' ORDER BY id DESC")->fetchAll();
            } catch (Throwable $e) {}
            $placeholders = [
                ['Corporate Brochure', 'PDF — Pending Final Approved File Upload'],
                ['Company Profile', 'PDF — Pending Final Approved File Upload'],
                ['Capability Presentation', 'Deck — Pending Final Approved File Upload'],
                ['Project Credentials Dossier', 'PDF — Pending Verified Records'],
            ];
            ?>
            <div class="bg-white border border-slate-200 rounded-xl p-6 space-y-4">
              <?php render_section_heading('Downloads Library', 'Corporate Documents & Approved Resources'); ?>
              <?php if (!empty($resRows)): ?>
                <div class="grid grid-cols-2 gap-2.5 sm:gap-4 text-xs">
                  <?php foreach ($resRows as $rr): ?>
                    <div class="p-4 rounded-lg bg-[#F1F5F9] border border-slate-200">
                      <div class="text-[10px] font-bold uppercase text-amber-700"><?= h($rr['resource_category']) ?></div>
                      <div class="mt-1 font-display font-bold text-sm text-slate-900"><?= h($rr['title']) ?></div>
                      <p class="mt-1 text-slate-600"><?= h((string)$rr['description']) ?></p>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php else: ?>
                <div class="grid grid-cols-2 gap-2.5 sm:gap-4 text-xs">
                  <?php foreach ($placeholders as [$pTitle, $pNote]): ?>
                    <div class="p-4 rounded-lg bg-[#F1F5F9] border border-slate-200">
                      <span class="placeholder-pill">Pending Upload</span>
                      <div class="mt-2 font-display font-bold text-sm text-slate-900"><?= h($pTitle) ?></div>
                      <div class="mt-1 text-slate-500"><?= h($pNote) ?></div>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>
        <?php
        elseif ($pageMeta['route'] === '/contact'):
            $sitePhone = '';
            $siteWhatsapp = '';
            $siteAddr = '';
            $siteHeadOffice = '';
            $siteCin = '';
            $siteLinkedIn = '';
            try {
                $sPdo = Argal\Database::connection();
                $kv = $sPdo->query("SELECT setting_key, setting_value FROM site_settings WHERE is_public = 1")->fetchAll(PDO::FETCH_KEY_PAIR);
                $ph = (string) ($kv['company_phone'] ?? '');
                $wa = (string) ($kv['company_whatsapp'] ?? '');
                $ad = (string) ($kv['company_address'] ?? '');
                $ho = (string) ($kv['company_head_office'] ?? '');
                $cin = (string) ($kv['company_cin'] ?? '');
                $li = (string) ($kv['social_linkedin'] ?? '');
                if ($ph !== '' && !str_contains($ph, 'Placeholder')) $sitePhone = $ph;
                if ($wa !== '' && !str_contains($wa, 'Placeholder')) $siteWhatsapp = preg_replace('/[^0-9]/', '', $wa) ?? '';
                if ($ad !== '' && !str_contains($ad, 'Placeholder')) $siteAddr = $ad;
                if ($ho !== '') $siteHeadOffice = $ho;
                if ($cin !== '') $siteCin = $cin;
                if ($li !== '' && str_starts_with($li, 'https://')) $siteLinkedIn = $li;
            } catch (Throwable $e) {}
            ?>
            <div class="bg-white border border-slate-200 rounded-xl p-4 sm:p-6 grid grid-cols-2 gap-2.5 sm:gap-4 text-xs">
              <div class="p-4 rounded-lg bg-[#F1F5F9] border border-slate-200">
                <div class="font-bold text-slate-900 uppercase tracking-wider text-[10px]"><?= h(t('officialEmailLabel')) ?></div>
                <a href="mailto:<?= h($cms['companyEmail']) ?>" class="mt-1 block font-semibold text-amber-700 break-all"><?= h($cms['companyEmail']) ?></a>
                <?php if ($siteCin !== ''): ?>
                  <div class="mt-2 text-[11px] text-slate-600"><strong class="text-slate-800">CIN:</strong> <?= h($siteCin) ?></div>
                <?php endif; ?>
              </div>
              <div class="p-4 rounded-lg bg-[#F1F5F9] border border-slate-200">
                <div class="font-bold text-slate-900 uppercase tracking-wider text-[10px]">Official Mobile / Phone</div>
                <?php if ($sitePhone !== ''): ?>
                  <div class="mt-1 space-y-1">
                    <?php foreach (array_filter(array_map('trim', explode(',', $sitePhone))) as $ph): ?>
                      <a href="tel:<?= h(preg_replace('/[^0-9+]/', '', $ph) ?? '') ?>" class="block font-semibold text-amber-700 hover:underline"><?= h($ph) ?></a>
                    <?php endforeach; ?>
                  </div>
                <?php else: ?>
                  <div class="mt-1 text-slate-500"><?= h(t('phonePending')) ?></div>
                <?php endif; ?>
                <?php if ($siteWhatsapp !== ''): ?>
                  <a href="https://wa.me/<?= h($siteWhatsapp) ?>" target="_blank" rel="noopener" class="mt-1.5 inline-block text-[11px] font-semibold text-emerald-700 hover:underline">WhatsApp Business →</a>
                <?php endif; ?>
              </div>
              <div class="p-4 rounded-lg bg-[#F1F5F9] border border-slate-200">
                <div class="font-bold text-slate-900 uppercase tracking-wider text-[10px]">Registered Office</div>
                <div class="mt-1 text-slate-700 leading-relaxed"><?= $siteAddr !== '' ? h($siteAddr) : h(t('officePending')) ?></div>
              </div>
              <div class="p-4 rounded-lg bg-[#F1F5F9] border border-slate-200">
                <div class="font-bold text-slate-900 uppercase tracking-wider text-[10px]">Head Office</div>
                <div class="mt-1 text-slate-700 leading-relaxed"><?= $siteHeadOffice !== '' ? h($siteHeadOffice) : 'Gwalior, Madhya Pradesh (Coming soon)' ?></div>
                <?php if ($siteLinkedIn !== ''): ?>
                  <a href="<?= h($siteLinkedIn) ?>" target="_blank" rel="noopener" class="mt-1.5 inline-block text-[11px] font-semibold text-amber-700 hover:underline">LinkedIn →</a>
                <?php endif; ?>
              </div>
            </div>
            <?php
            render_enquiry_form('/contact', [
                'general_corporate' => 'General Corporate Enquiry',
                'government_psu' => 'Government and PSU Enquiry',
                'project_epc' => 'Project and EPC Enquiry',
                'international_business' => 'International Business Enquiry',
                'technology_partner' => 'Technology Partner Enquiry',
            ], true, 'contact-form');
        elseif ($pageMeta['route'] === '/investors'):
            render_enquiry_form('/investors', [
                'investor_funding' => 'Investors and Funding Partners',
                'project_epc' => 'Project Co-Development / EPC Enquiry',
            ], false, 'investor-form');
        elseif ($pageMeta['route'] === '/partners-vendors'):
            render_enquiry_form('/partners-vendors', [
                'vendor_contractor' => 'Vendors and Contractors Registration',
                'technology_partner' => 'Technology Partner Registration',
                'project_epc' => 'EPC Partnership Enquiry',
            ], true, 'vendor-form');
        elseif ($pageMeta['route'] === '/careers'):
            $pubJobs = [];
            try {
                $jPdo = Argal\Database::connection();
                $pubJobs = $jPdo->query("SELECT slug, title, department, location_label, employment_type FROM job_openings WHERE status='published' AND is_demo=0 ORDER BY id DESC")->fetchAll();
            } catch (Throwable $e) {}
            ?>
            <div class="bg-white border border-slate-200 rounded-xl p-6 space-y-4">
              <?php render_section_heading('Open Positions', 'Verified Job Openings'); ?>
              <?php if (empty($pubJobs)): ?>
                <div class="p-6 rounded-lg bg-[#F1F5F9] border border-slate-200 text-center text-xs text-slate-600">
                  No active job openings are published at this time. You may submit a speculative resume below for future consideration.
                </div>
              <?php else: foreach ($pubJobs as $j): ?>
                <div class="p-4 rounded-lg bg-[#F1F5F9] border border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                  <div>
                    <div class="font-display font-bold text-sm text-slate-900"><?= h($j['title']) ?></div>
                    <div class="text-xs text-slate-500 mt-0.5"><?= h($j['department']) ?> · <?= h($j['location_label']) ?> · <?= h($j['employment_type']) ?></div>
                  </div>
                  <a href="<?= h(site_url('/careers/' . $j['slug'])) ?>" class="px-4 py-1.5 rounded bg-[#1E3A5F] text-white text-xs font-semibold whitespace-nowrap self-start sm:self-center">View &amp; Apply →</a>
                </div>
              <?php endforeach; endif; ?>
            </div>
            <?php
            render_enquiry_form('/careers', ['Career Application' => 'General Career Application (Resume Upload)'], true, 'career-form');
        endif;
        ?>
      </div>

      <aside class="lg:col-span-4 space-y-5">
        <div class="argal-card p-5">
          <?php if ($heroImage): ?>
            <img src="<?= h(site_url($heroImage)) ?>" alt="<?= h($displayTitle) ?> — representative visual" class="w-full h-44 object-cover rounded-lg border border-slate-200 mb-4" loading="lazy">
          <?php endif; ?>
          <div class="text-xs text-slate-600 space-y-2.5">
            <div><strong class="text-slate-900">Intended Audience:</strong> <?= h($pageMeta['audience']) ?></div>
            <?php if ($statusBadge): ?>
              <div class="pt-1"><span class="placeholder-pill"><?= h($statusBadge) ?></span></div>
            <?php endif; ?>
          </div>
          <a href="<?= h(site_url($pageMeta['primary_cta']['url'])) ?>" class="mt-5 inline-flex w-full items-center justify-center py-2.5 rounded-lg bg-[#F59E0B] hover:bg-[#D97706] text-slate-950 font-bold text-xs transition min-h-[44px]"><?= h($pageMeta['primary_cta']['label']) ?> →</a>
        </div>

        <div class="bg-gradient-to-br from-[#1E3A5F] to-[#264D73] text-white rounded-xl p-6 space-y-3 text-xs border border-white/15 shadow-sm">
          <div class="font-display font-bold text-sm">Institutional Enquiry</div>
          <p class="text-[#94A3B8] leading-relaxed">Connect directly with our team regarding projects, tenders, partnerships, or documentation.</p>
          <a href="mailto:<?= h($cms['companyEmail']) ?>" class="block text-[#F59E0B] font-semibold break-all"><?= h($cms['companyEmail']) ?></a>
          <a href="<?= h(site_url('/contact')) ?>" class="inline-flex items-center justify-center mt-1 px-4 py-2.5 rounded-lg bg-white/10 hover:bg-white/20 border border-white/20 font-semibold min-h-[40px]">Contact Form →</a>
        </div>

        <?php if (!empty($siblings) && count($siblings) <= 14): ?>
          <nav class="argal-card p-5" aria-label="In this section">
            <div class="text-[10px] font-bold uppercase tracking-widest text-amber-700 mb-3">In This Section (<?= count($siblings) ?>)</div>
            <ul class="divide-y divide-slate-100 text-xs">
              <?php foreach ($siblings as $sib): ?>
                <li>
                  <a href="<?= h(site_url($sib['route'])) ?>" class="flex items-center justify-between gap-2 py-2.5 text-slate-700 hover:text-amber-700 font-medium transition leading-snug">
                    <span><?= h($sib['title']) ?></span>
                    <span class="text-slate-400 shrink-0" aria-hidden="true">→</span>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </nav>
        <?php endif; ?>
      </aside>
    </div>
  </div>
</section>

<?php
render_related_pages($pageMeta['related'], $allRoutes);
render_cta_banner(
    'Partner With Argal on Clean Energy & Infrastructure',
    'Submit project proposals, EPC collaboration enquiries, tender partnerships, or vendor registrations.',
    $pageMeta['primary_cta']['label'],
    $pageMeta['primary_cta']['url'],
    'Contact Office',
    '/contact'
);
?>
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => explode(',', (string) ($cmsPageRow['schema_type'] ?? $pageMeta['schema_type']))[0] ?: 'WebPage',
    'name' => $displayTitle,
    'description' => $cmsPageRow['seo_description'] ?? $pageMeta['meta_desc'],
    'url' => site_url($pageMeta['route']),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
</script>
