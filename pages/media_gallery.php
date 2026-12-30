<?php
declare(strict_types=1);

render_page_hero(
    'Media & Photo Gallery',
    'Corporate Media & Concept Visual Gallery',
    'Approved representative concept visuals illustrating Argal\'s focus areas across renewable energy, energy storage, high-voltage power evacuation, and civil infrastructure.',
    [['label' => t('navHome'), 'url' => '/'], ['label' => 'News & Media', 'url' => '/news-media'], ['label' => 'Media Gallery', 'url' => '/media-gallery']],
    ['label' => 'Corporate Resources', 'url' => '/resources'],
    ['label' => 'News & Announcements', 'url' => '/news-media'],
    'assets/images/solar_wind.jpg',
    'Representative Concept Imagery Only',
    'energy'
);

$gallery = [
    ['assets/images/campus.jpg', 'Integrated Clean Energy Campus', 'Renewable Energy', 'Representative concept visual — utility-scale solar and campus planning.'],
    ['assets/images/solar_wind.jpg', 'Solar & Wind Hybrid Corridor', 'Hybrid Energy', 'Representative concept visual — co-located solar and onshore wind generation.'],
    ['assets/images/bess.jpg', 'Battery Energy Storage Systems (BESS)', 'Energy Storage', 'Representative concept visual — containerized grid-scale energy storage.'],
    ['assets/images/substation.jpg', 'HV / EHV Substation & Switchyard', 'Power & Grid', 'Representative concept visual — high-voltage power evacuation infrastructure.'],
    ['assets/images/bridge.jpg', 'Highway, Bridge & Civil Corridor', 'Civil Infrastructure', 'Representative concept visual — linear transport and structural engineering.'],
];
?>
<section class="bg-[#F1F5F9] py-14">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <?php render_section_heading('Visual Library', 'Sector Concept Imagery', 'None of the visuals below depict completed, awarded, or operational Argal assets unless explicitly labelled otherwise.'); ?>
    <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach ($gallery as [$src, $title, $cat, $caption]): ?>
        <figure class="argal-card overflow-hidden flex flex-col">
          <div class="relative">
            <img src="<?= h(site_url($src)) ?>" alt="<?= h($title) ?> — <?= h($caption) ?>" class="w-full h-52 object-cover" loading="lazy">
            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full bg-[#0F172A]/85 text-[10px] font-bold uppercase tracking-wider text-[#F59E0B] border border-white/10"><?= h($cat) ?></span>
          </div>
          <figcaption class="p-5 flex-1">
            <div class="font-display font-bold text-base text-slate-900"><?= h($title) ?></div>
            <p class="mt-1.5 text-xs text-slate-600 leading-relaxed"><?= h($caption) ?></p>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php
render_cta_banner(
    'Media & Press Enquiries',
    'Connect with Argal Renewable Energy & Infrastructure Development Pvt. Ltd. for approved press materials or corporate profiles.',
    'Contact Office',
    '/contact',
    'View Resources',
    '/resources'
);
