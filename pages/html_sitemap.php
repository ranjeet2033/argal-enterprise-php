<?php
declare(strict_types=1);
/** @var array $allRoutes */

render_page_hero(
    'Directory',
    'Complete Website Sitemap (All 70+ Routes)',
    'Browse every corporate, renewable energy, power, infrastructure, business model, technology, institutional, and legal page across Argal Renewable Energy & Infrastructure Development Pvt. Ltd.',
    [['label' => t('navHome'), 'url' => '/'], ['label' => 'Sitemap', 'url' => '/sitemap']],
    ['label' => 'Search Website', 'url' => '/search'],
    ['label' => 'Contact Office', 'url' => '/contact'],
    null,
    null,
    'corporate'
);

$grouped = [];
foreach ($allRoutes as $r) {
    $grouped[$r['section']][] = $r;
}
?>
<section class="bg-[#F1F5F9] py-14">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ($grouped as $section => $items): ?>
      <div class="bg-white border border-slate-200 rounded-xl p-6">
        <h2 class="font-display font-bold text-sm uppercase tracking-wider text-amber-700 pb-2 border-b border-slate-200"><?= h($section) ?> <span class="text-slate-400 font-normal">(<?= count($items) ?>)</span></h2>
        <ul class="mt-3 space-y-1.5 text-xs">
          <?php foreach ($items as $it): ?>
            <li><a href="<?= h(site_url($it['route'])) ?>" class="text-slate-700 hover:text-amber-700 transition"><?= h($it['title']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>
    <div class="bg-white border border-slate-200 rounded-xl p-6">
      <h2 class="font-display font-bold text-sm uppercase tracking-wider text-amber-700 pb-2 border-b border-slate-200">Additional Hubs</h2>
      <ul class="mt-3 space-y-1.5 text-xs">
        <li><a href="<?= h(site_url('/media-gallery')) ?>" class="text-slate-700 hover:text-amber-700 transition">Media &amp; Photo Gallery</a></li>
        <li><a href="<?= h(site_url('/legal')) ?>" class="text-slate-700 hover:text-amber-700 transition">Legal &amp; Policy Hub</a></li>
        <li><a href="<?= h(site_url('/search')) ?>" class="text-slate-700 hover:text-amber-700 transition">Site Search</a></li>
      </ul>
    </div>
  </div>
</section>
