<?php
declare(strict_types=1);

/**
 * Reusable Argal UI Component Library
 * Preserves exact brand tokens (#0F172A, #1E293B, #273549, #F59E0B, #14B8A6, #F7F9FC, #F1F5F9).
 */

function render_breadcrumbs(array $items): void
{
    if (empty($items)) return;
    $schema = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => []];
    ?>
    <nav aria-label="Breadcrumb" class="text-[11px] text-slate-300/85 mb-4">
      <ol class="flex flex-wrap items-center gap-1.5">
        <?php foreach ($items as $i => $item):
            $isLast = ($i === count($items) - 1);
            $schema['itemListElement'][] = [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $item['label'],
                'item' => site_url($item['url']),
            ];
        ?>
          <li class="flex items-center gap-1.5">
            <?php if ($i > 0): ?><span class="text-slate-500" aria-hidden="true">/</span><?php endif; ?>
            <?php if ($isLast): ?>
              <span class="text-white font-medium" aria-current="page"><?= h($item['label']) ?></span>
            <?php else: ?>
              <a href="<?= h(site_url($item['url'])) ?>" class="hover:text-[#F59E0B] transition"><?= h($item['label']) ?></a>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ol>
    </nav>
    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
    <?php
}

function render_page_hero(
    string $eyebrow,
    string $title,
    string $intro,
    array $breadcrumbs = [],
    ?array $primaryCta = null,
    ?array $secondaryCta = null,
    ?string $image = null,
    ?string $statusBadge = null,
    string $variant = 'corporate'
): void {
    $variantClass = match ($variant) {
        'energy' => 'hero-variant-energy',
        'grid' => 'hero-variant-grid',
        'infra' => 'hero-variant-infra',
        'tech' => 'hero-variant-tech',
        'institutional' => 'hero-variant-institutional',
        default => 'hero-variant-corporate',
    };
    $accentColor = match ($variant) {
        'grid', 'tech' => 'text-[#14B8A6]',
        default => 'text-[#F59E0B]',
    };
    $accentDot = match ($variant) {
        'grid', 'tech' => 'bg-[#14B8A6]',
        default => 'bg-[#F59E0B]',
    };
    ?>
    <section class="relative <?= $variantClass ?> text-white overflow-hidden">
      <div class="absolute inset-0 hero-grid-pattern pointer-events-none" aria-hidden="true"></div>
      <?php if ($image): ?>
        <img src="<?= h(site_url($image)) ?>" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover opacity-55" loading="eager">
        <div class="absolute inset-0 bg-gradient-to-r from-[#162C47]/80 via-[#1E3A5F]/50 to-[#1E3A5F]/20 pointer-events-none" aria-hidden="true"></div>
      <?php endif; ?>

      <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 py-12 sm:py-16 lg:py-[72px]">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
          <div class="<?= $image ? 'lg:col-span-7' : 'lg:col-span-8' ?>">
            <?php render_breadcrumbs($breadcrumbs); ?>
            <div class="flex flex-wrap items-center gap-2.5 mb-3.5">
              <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/[0.07] border border-white/15 text-[11px] font-bold uppercase tracking-widest <?= $accentColor ?>">
                <span class="w-1.5 h-1.5 rounded-full <?= $accentDot ?>"></span>
                <?= h($eyebrow) ?>
              </span>
              <?php if ($statusBadge): ?>
                <span class="status-pill-dark"><?= h($statusBadge) ?></span>
              <?php endif; ?>
            </div>
            <h1 class="font-display font-extrabold text-2xl sm:text-4xl lg:text-[46px] leading-[1.1] tracking-tight text-white"><?= h($title) ?></h1>
            <p class="mt-4 text-sm sm:text-base text-slate-300 leading-relaxed max-w-2xl"><?= h($intro) ?></p>
            <?php if ($primaryCta || $secondaryCta): ?>
              <div class="mt-7 flex flex-col sm:flex-row sm:items-center gap-3">
                <?php if ($primaryCta): ?>
                  <a href="<?= h(site_url($primaryCta['url'])) ?>" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-[#F59E0B] hover:bg-[#D97706] text-slate-950 font-bold text-xs sm:text-sm transition shadow-lg shadow-amber-950/30 min-h-[46px]"><?= h($primaryCta['label']) ?> <span aria-hidden="true">→</span></a>
                <?php endif; ?>
                <?php if ($secondaryCta): ?>
                  <a href="<?= h(site_url($secondaryCta['url'])) ?>" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-white/10 hover:bg-white/20 backdrop-blur-sm border border-white/25 text-white font-semibold text-xs sm:text-sm transition min-h-[46px]"><?= h($secondaryCta['label']) ?></a>
                <?php endif; ?>
              </div>
            <?php endif; ?>
          </div>

          <div class="<?= $image ? 'lg:col-span-5' : 'lg:col-span-4' ?> hidden lg:block">
            <?php if ($image): ?>
              <div class="rounded-2xl overflow-hidden border border-white/20 bg-[#1E3A5F]/55 backdrop-blur-sm shadow-2xl">
                <div class="relative">
                  <img src="<?= h(site_url($image)) ?>" alt="<?= h($title) ?> — representative concept visual" class="w-full h-56 object-cover" loading="lazy" decoding="async">
                  <div class="absolute inset-0 bg-gradient-to-t from-[#162C47]/70 via-transparent to-transparent"></div>
                  <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between text-[10px] text-slate-100">
                    <span class="px-2.5 py-1 rounded-full bg-[#1E3A5F]/85 border border-white/20 font-medium">Representative Concept Visual</span>
                    <span class="font-bold uppercase tracking-wider <?= $accentColor ?>"><?= h($eyebrow) ?></span>
                  </div>
                </div>
              </div>
            <?php else: ?>
              <div class="rounded-2xl border border-white/15 bg-white/[0.04] backdrop-blur-md p-6 shadow-2xl space-y-4">
                <div class="flex items-center gap-3">
                  <img src="<?= h(site_url('assets/images/argal-emblem.png')) ?>" alt="Argal Logo" class="w-11 h-11 rounded-full bg-white p-0.5 object-contain border border-[#F59E0B]/60 shrink-0">
                  <div>
                    <div class="font-display font-extrabold text-sm text-white leading-tight">ARGAL</div>
                    <div class="text-[10px] text-slate-300 leading-tight mt-0.5">Argal Renewable Energy &amp; Infrastructure Development Pvt. Ltd.</div>
                  </div>
                </div>
                <div class="border-t border-white/10 pt-4 space-y-2 text-xs text-slate-300">
                  <div class="flex items-center justify-between"><span class="text-slate-400">Section</span><span class="font-semibold text-white"><?= h($eyebrow) ?></span></div>
                  <div class="flex items-center justify-between"><span class="text-slate-400">Quick Access</span><a href="<?= h(site_url('/contact')) ?>" class="font-semibold <?= $accentColor ?> hover:underline">Enquiry Desk →</a></div>
                </div>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- Signature Amber-to-Teal Bottom Accent Line -->
      <div class="h-1 w-full bg-gradient-to-r from-[#F59E0B] via-[#14B8A6] to-[#38BDF8]" aria-hidden="true"></div>
    </section>
    <?php
}

function render_section_heading(string $eyebrow, string $title, ?string $subtitle = null, bool $dark = false): void
{
    ?>
    <div class="max-w-3xl">
      <div class="text-[11px] font-bold uppercase tracking-widest <?= $dark ? 'text-[#F59E0B]' : 'text-amber-700' ?>"><?= h($eyebrow) ?></div>
      <h2 class="mt-1.5 font-display font-bold text-xl sm:text-3xl leading-tight <?= $dark ? 'text-white' : 'text-slate-900' ?>"><?= h($title) ?></h2>
      <?php if ($subtitle): ?>
        <p class="mt-2.5 text-sm <?= $dark ? 'text-[#94A3B8]' : 'text-slate-600' ?> leading-relaxed"><?= h($subtitle) ?></p>
      <?php endif; ?>
    </div>
    <?php
}

function render_verified_stats(array $stats): void
{
    $verified = array_filter($stats, fn($s) => !empty($s['verified']));
    if (empty($verified)) return;
    ?>
    <section class="bg-gradient-to-r from-[#1E3A5F] via-[#264B73] to-[#1D5464] text-white py-12 border-y border-white/15">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach ($verified as $st): ?>
          <div class="p-4 rounded-xl bg-white/[0.10] border border-white/20">
            <div class="font-display font-extrabold text-2xl sm:text-3xl text-[#F59E0B]"><?= h((string)$st['value']) ?></div>
            <div class="mt-1 text-xs text-slate-100"><?= h((string)$st['label']) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>
    <?php
}

function render_cta_banner(string $title, string $subtitle, string $btnLabel, string $btnUrl, ?string $secLabel = null, ?string $secUrl = null): void
{
    ?>
    <section class="bg-gradient-to-r from-[#1E3A5F] via-[#264B73] to-[#1D5464] text-white py-14 sm:py-16 border-t border-white/15">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
        <div class="max-w-2xl">
          <h2 class="font-display font-bold text-2xl sm:text-3xl leading-tight"><?= h($title) ?></h2>
          <p class="mt-2.5 text-sm text-slate-200 leading-relaxed"><?= h($subtitle) ?></p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3 shrink-0">
          <a href="<?= h(site_url($btnUrl)) ?>" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-[#F59E0B] hover:bg-[#D97706] text-slate-950 font-bold text-sm transition min-h-[44px]"><?= h($btnLabel) ?> <span aria-hidden="true">→</span></a>
          <?php if ($secLabel && $secUrl): ?>
            <a href="<?= h(site_url($secUrl)) ?>" class="inline-flex items-center justify-center px-6 py-3 rounded-lg border border-white/25 hover:bg-white/10 text-white font-semibold text-sm transition min-h-[44px]"><?= h($secLabel) ?></a>
          <?php endif; ?>
        </div>
      </div>
    </section>
    <?php
}

function render_related_pages(array $relatedPaths, array $allRoutes): void
{
    if (empty($relatedPaths)) return;
    $cards = [];
    foreach ($relatedPaths as $rp) {
        $key = ltrim($rp, '/');
        if (isset($allRoutes[$key])) {
            $cards[] = $allRoutes[$key];
        }
    }
    if (empty($cards)) return;
    ?>
    <section class="bg-white py-14 border-t border-slate-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <?php render_section_heading('Explore Related', 'Connected Capabilities & Pages'); ?>
        <div class="mt-6 sm:mt-7 grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4">
          <?php foreach ($cards as $c): ?>
            <a href="<?= h(site_url($c['route'])) ?>" class="argal-card group p-3 sm:p-5 flex flex-col min-w-0">
              <div class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-amber-700"><?= h($c['section']) ?></div>
              <div class="mt-1 sm:mt-1.5 font-display font-bold text-xs sm:text-sm text-slate-900 group-hover:text-amber-700 transition leading-snug break-words"><?= h($c['title']) ?></div>
              <div class="mt-auto pt-2.5 sm:pt-4 text-[11px] sm:text-xs font-semibold text-slate-600 group-hover:text-amber-700">Explore →</div>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php
}

function render_project_card(array $p): void
{
    ?>
    <article class="argal-card overflow-hidden flex flex-col min-w-0">
      <div class="relative">
        <img src="<?= h(site_url($p['image'] ?? 'assets/images/campus.jpg')) ?>" alt="<?= h($p['name']) ?> — representative concept image" class="w-full h-28 sm:h-44 object-cover" loading="lazy" decoding="async">
        <span class="absolute top-2 left-2 sm:top-3 sm:left-3 placeholder-pill !text-[9px] sm:!text-[11px] !px-2 !py-0.5"><?= h(strtoupper($p['status'] ?? $p['project_status'] ?? 'PROPOSED')) ?></span>
      </div>
      <div class="p-3 sm:p-5 flex-1 flex flex-col">
        <div class="text-[9px] sm:text-[10px] font-bold uppercase tracking-wider text-amber-700"><?= h((string)($p['category'] ?? 'Energy')) ?> · <?= h((string)($p['country'] ?? 'India')) ?></div>
        <h3 class="mt-1 sm:mt-1.5 font-display font-bold text-[13px] sm:text-base text-slate-900 leading-snug break-words"><?= h($p['name']) ?></h3>
        <div class="text-[10px] sm:text-xs text-slate-500 mt-0.5 sm:mt-1"><?= h((string)($p['capacity'] ?? $p['capacity_label'] ?? '')) ?></div>
        <p class="mt-1.5 sm:mt-2.5 text-[11px] sm:text-xs text-slate-600 leading-relaxed flex-1 line-clamp-3 sm:line-clamp-none"><?= h((string)($p['description'] ?? '')) ?></p>
        <a href="<?= h(site_url('/projects/' . ($p['id'] ?? $p['slug'] ?? ''))) ?>" class="mt-3 sm:mt-4 inline-flex items-center gap-1 text-[11px] sm:text-xs font-bold text-amber-700 hover:underline">View Brief <span aria-hidden="true">→</span></a>
      </div>
    </article>
    <?php
}

function render_service_grid(array $items): void
{
    ?>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
      <?php foreach ($items as $it): ?>
        <article class="argal-card overflow-hidden flex flex-col min-w-0">
          <?php if (!empty($it['image'])): ?>
            <img src="<?= h(site_url($it['image'])) ?>" alt="<?= h($it['title']) ?> — representative visual" class="w-full h-28 sm:h-40 object-cover" loading="lazy" decoding="async">
          <?php endif; ?>
          <div class="p-3 sm:p-5 flex-1 flex flex-col">
            <h3 class="font-display font-bold text-[13px] sm:text-base text-slate-900 leading-snug break-words"><?= h($it['title']) ?></h3>
            <p class="mt-1.5 sm:mt-2 text-[11px] sm:text-xs text-slate-600 flex-1 leading-relaxed"><?= h($it['desc']) ?></p>
            <a href="<?= h(site_url($it['url'])) ?>" class="mt-3 sm:mt-4 text-[11px] sm:text-xs font-bold text-amber-700 hover:underline">Explore →</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <?php
}

function render_enquiry_form(string $redirectPath, array $types, bool $withUpload = false, string $formId = 'enquiry-form'): void
{
    $flashType = $_SESSION['flash_type'] ?? 'success';
    ?>
    <div id="<?= h($formId) ?>" class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 sm:p-8">
      <?php if (!empty($_SESSION['flash_msg'])): ?>
        <div class="mb-5 p-4 rounded-lg border text-xs font-medium <?= $flashType === 'error' ? 'bg-red-50 border-red-200 text-red-800' : 'bg-emerald-50 border-emerald-200 text-emerald-900' ?>" role="alert"><?= h($_SESSION['flash_msg']); unset($_SESSION['flash_msg'], $_SESSION['flash_type']); ?></div>
      <?php endif; ?>
      <form action="<?= h(site_url('/api/submit_form.php')) ?>" method="POST" <?= $withUpload ? 'enctype="multipart/form-data"' : '' ?> class="space-y-4 text-sm">
        <?= csrf_field() ?>
        <input type="hidden" name="redirect" value="<?= h(site_url($redirectPath)) ?>">
        <div class="hidden" aria-hidden="true">
          <label>Leave empty<input type="text" name="website_url" tabindex="-1" autocomplete="off"></label>
        </div>
        <div>
          <label for="<?= h($formId) ?>-type" class="block text-xs font-semibold text-slate-700 mb-1.5"><?= h(t('formTypeLabel')) ?></label>
          <select id="<?= h($formId) ?>-type" name="type" required class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 bg-white min-h-[44px]">
            <?php foreach ($types as $val => $lbl): ?>
              <option value="<?= h($val) ?>"><?= h($lbl) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div><label for="<?= h($formId) ?>-name" class="block text-xs font-semibold text-slate-700 mb-1.5"><?= h(t('formFullName')) ?></label><input id="<?= h($formId) ?>-name" name="fullName" required maxlength="150" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 min-h-[44px]"></div>
          <div><label for="<?= h($formId) ?>-email" class="block text-xs font-semibold text-slate-700 mb-1.5"><?= h(t('formEmail')) ?></label><input id="<?= h($formId) ?>-email" name="email" type="email" required maxlength="191" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 min-h-[44px]"></div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div><label for="<?= h($formId) ?>-phone" class="block text-xs font-semibold text-slate-700 mb-1.5"><?= h(t('formPhone')) ?></label><input id="<?= h($formId) ?>-phone" name="phone" type="tel" required pattern="[0-9+\-\s()]{7,20}" title="Enter a valid phone number (7–15 digits)" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 min-h-[44px]"></div>
          <div><label for="<?= h($formId) ?>-org" class="block text-xs font-semibold text-slate-700 mb-1.5"><?= h(t('formOrg')) ?></label><input id="<?= h($formId) ?>-org" name="organization" required maxlength="200" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 min-h-[44px]"></div>
        </div>
        <div><label for="<?= h($formId) ?>-subj" class="block text-xs font-semibold text-slate-700 mb-1.5"><?= h(t('formSubject')) ?></label><input id="<?= h($formId) ?>-subj" name="subject" maxlength="255" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 min-h-[44px]"></div>
        <?php if ($withUpload): ?>
          <div>
            <label for="<?= h($formId) ?>-file" class="block text-xs font-semibold text-slate-700 mb-1.5">Resume / Supporting Document (.pdf, .doc, .docx — Max 5MB)</label>
            <input id="<?= h($formId) ?>-file" name="attachment" type="file" accept=".pdf,.doc,.docx" class="text-xs">
          </div>
        <?php endif; ?>
        <div><label for="<?= h($formId) ?>-msg" class="block text-xs font-semibold text-slate-700 mb-1.5"><?= h(t('formMessage')) ?></label><textarea id="<?= h($formId) ?>-msg" name="message" rows="4" required class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300"></textarea></div>
        <label class="flex items-start gap-2.5 text-xs text-slate-600 leading-relaxed">
          <input type="checkbox" name="consent" value="1" required class="mt-0.5 w-4 h-4 accent-[#F59E0B]">
          <span><?= h(t('formConsent')) ?> <a href="<?= h(site_url('/legal/privacy-policy')) ?>" class="text-amber-700 font-semibold hover:underline">Privacy Policy</a></span>
        </label>
        <div class="p-3.5 rounded-lg bg-[#F1F5F9] border border-slate-200 flex flex-wrap items-center justify-between gap-2 text-xs">
          <span><?= h(t('spamPrompt')) ?> <strong><?= (int)$_SESSION['spam_a'] ?> + <?= (int)$_SESSION['spam_b'] ?></strong>?</span>
          <input name="spam" type="number" required aria-label="Spam protection answer" class="w-24 px-3 py-1.5 rounded-lg border border-slate-300 bg-white min-h-[40px]">
        </div>
        <button type="submit" class="w-full sm:w-auto px-7 py-3 rounded-lg bg-[#F59E0B] hover:bg-[#D97706] text-slate-950 font-bold text-sm transition min-h-[46px]"><?= h(t('formSubmit')) ?></button>
      </form>
    </div>
    <?php
}

function render_cookie_banner(): void
{
    ?>
    <div id="argalCookieBanner" class="hidden fixed bottom-4 left-4 right-4 sm:left-auto sm:right-6 sm:max-w-md z-40 bg-[#0F172A] text-white border border-slate-700 rounded-xl p-4 shadow-2xl text-xs">
      <div class="font-semibold text-white"><?= h(t('cookieTitle')) ?></div>
      <p class="mt-1 text-[#94A3B8] leading-relaxed"><?= h(t('cookieBody')) ?> <a href="<?= h(site_url('/legal/cookie-policy')) ?>" class="text-[#F59E0B] hover:underline">Cookie Policy</a>.</p>
      <div class="mt-3 flex gap-2">
        <button type="button" onclick="setArgalCookie('accepted')" class="px-4 py-2 rounded-lg bg-[#F59E0B] text-slate-950 font-semibold min-h-[38px]"><?= h(t('cookieAccept')) ?></button>
        <button type="button" onclick="setArgalCookie('essential')" class="px-4 py-2 rounded-lg border border-slate-600 text-slate-200 hover:bg-white/10 min-h-[38px]"><?= h(t('cookieEssential')) ?></button>
      </div>
    </div>
    <script>
    (function(){
      if (!localStorage.getItem('argal_cookie_pref')) {
        var b = document.getElementById('argalCookieBanner');
        if (b) b.classList.remove('hidden');
      }
      window.setArgalCookie = function(val){
        localStorage.setItem('argal_cookie_pref', val);
        var b = document.getElementById('argalCookieBanner');
        if (b) b.classList.add('hidden');
      };
    })();
    </script>
    <?php
}
