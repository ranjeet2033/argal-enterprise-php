<?php
declare(strict_types=1);

render_page_hero(
    'Legal & Governance',
    'Legal Policies, Terms & Disclosures',
    'Index of corporate legal documents governing website usage, data privacy, cookie preferences, and disclaimers for Argal Renewable Energy & Infrastructure Development Pvt. Ltd.',
    [['label' => t('navHome'), 'url' => '/'], ['label' => 'Legal', 'url' => '/legal']],
    ['label' => 'Contact Office', 'url' => '/contact'],
    ['label' => 'Corporate Governance', 'url' => '/about/governance-management'],
    null,
    'Preliminary Legal Drafts · Counsel Review Pending',
    'institutional'
);

$docs = [
    ['/legal/privacy-policy', 'Privacy Policy', 'How enquiry, vendor registration, and career-application data is collected, stored, and protected.'],
    ['/legal/terms-conditions', 'Terms & Conditions', 'Terms governing access to this website, informational scope, and intellectual property.'],
    ['/legal/disclaimer', 'Corporate Disclaimer', 'Clarification regarding proposed opportunities, concept divisions, and non-advisory content.'],
    ['/legal/cookie-policy', 'Cookie Policy', 'Details of strictly necessary session and preference cookies used on this platform.'],
];
?>
<section class="bg-[#F1F5F9] py-14">
  <div class="max-w-5xl mx-auto px-4 sm:px-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
    <?php foreach ($docs as [$url, $title, $desc]): ?>
      <a href="<?= h(site_url($url)) ?>" class="argal-card p-6 flex flex-col">
        <span class="placeholder-pill self-start">Draft · Pending Legal Review</span>
        <h2 class="mt-3 font-display font-bold text-lg text-slate-900"><?= h($title) ?></h2>
        <p class="mt-2 text-xs text-slate-600 leading-relaxed flex-1"><?= h($desc) ?></p>
        <span class="mt-4 text-xs font-bold text-amber-700">Read Draft →</span>
      </a>
    <?php endforeach; ?>
  </div>
</section>
