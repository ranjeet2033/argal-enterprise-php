<?php
declare(strict_types=1);

render_page_hero(
    'Business Verticals',
    'All Business Verticals, Sectors & Delivery Models',
    'Comprehensive overview connecting every renewable energy, power transmission, civil infrastructure, delivery model, and proposed technology division of Argal Renewable Energy & Infrastructure Development Pvt. Ltd.',
    [['label' => t('navHome'), 'url' => '/'], ['label' => 'Business Verticals', 'url' => '/business']],
    ['label' => 'Explore Projects', 'url' => '/projects'],
    ['label' => 'Contact Desk', 'url' => '/contact'],
    'assets/images/solar_wind.jpg',
    null,
    'energy'
);

$hubs = [
    ['/business/renewable-energy', 'assets/images/solar_wind.jpg', 'Renewable Energy & Power', 'Solar (Utility, Rooftop, Floating, Parks), Wind, BESS, Hybrid, RTC/FDRE, Pumped Storage, Green Hydrogen & Green Ammonia.'],
    ['/business/transmission-lines', 'assets/images/substation.jpg', 'Transmission, Substations & Grid', 'HV/EHV transmission lines, AIS/GIS substations, pooling switchyards, power evacuation, and grid modernization.'],
    ['/business/infrastructure', 'assets/images/bridge.jpg', 'Civil Infrastructure & Engineering', 'Highways, bridges, tunnels, rail/metro, dams, canals, water supply pipelines, buildings, and multidisciplinary engineering.'],
    ['/business/project-development-models', 'assets/images/campus.jpg', '11 Project Development Models', 'IPP & PPA, EPC Turnkey, BOO/BOOT, DBFOT/PPP, JV & Consortium, PMC, O&M, Co-development, Financing & Consultancy.'],
    ['/technology', 'assets/images/bess.jpg', '7 Proposed Tech Divisions', 'Argal Intelligence, Energy 24x7, Circular, Water Intelligence, InfraTech, Rural Transformation & Risk Intelligence.'],
    ['/government-institutional', 'assets/images/substation.jpg', 'Government, PSU & Tenders', 'Engagement with ministries, PSUs, DISCOMs, CPWD/PWD, rail/metro agencies, and EOI/RFQ/RFP tender notices.'],
];
?>
<section class="bg-[#F1F5F9] py-14 sm:py-16">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ($hubs as [$url, $img, $title, $desc]): ?>
      <a href="<?= h(site_url($url)) ?>" class="argal-card overflow-hidden flex flex-col">
        <img src="<?= h(site_url($img)) ?>" alt="<?= h($title) ?> — representative concept visual" class="w-full h-44 object-cover" loading="lazy">
        <div class="p-6 flex-1 flex flex-col">
          <h2 class="font-display font-bold text-lg text-slate-900"><?= h($title) ?></h2>
          <p class="mt-2 text-xs text-slate-600 leading-relaxed flex-1"><?= h($desc) ?></p>
          <span class="mt-4 text-xs font-bold text-amber-700">Explore Section →</span>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php
render_cta_banner(
    'Discuss a Project or Partnership Opportunity',
    'Connect with Argal Renewable Energy & Infrastructure Development Pvt. Ltd. across any business vertical.',
    'Contact Desk',
    '/contact',
    'Vendor Registration',
    '/partners-vendors'
);
