<?php
declare(strict_types=1);

$rawLegacyFilter = trim((string) ($_GET['filter'] ?? ''));
$statusOptions = ['All', 'Completed', 'Ongoing', 'Upcoming', 'Proposed', 'Project Development Opportunities'];
$catOptions = ['All', 'Solar', 'Wind', 'BESS', 'Hybrid', 'Infrastructure', 'International'];
$countryOptions = ['All', 'India', 'International'];
$techOptions = ['All', 'Solar', 'Wind', 'BESS', 'Hybrid', 'Infrastructure'];

$statusFilter = trim((string) ($_GET['status'] ?? 'All'));
$catFilter = trim((string) ($_GET['category'] ?? 'All'));
$locFilter = trim((string) ($_GET['country'] ?? 'All'));
$techFilter = trim((string) ($_GET['technology'] ?? 'All'));

// Fix Solar / category deep-link mismatch: map ?filter=Solar into Category/Tech controls cleanly
if ($rawLegacyFilter !== '') {
    $matchedCat = false;
    foreach ($catOptions as $co) {
        if (strcasecmp($co, $rawLegacyFilter) === 0 && $co !== 'All') {
            $catFilter = $co;
            $matchedCat = true;
            break;
        }
    }
    if (!$matchedCat) {
        $statusFilter = $rawLegacyFilter;
    }
}

// Load CMS projects (merge flat-file baseline & any published DB projects without duplicates)
$projectsList = [];
foreach (($cms['projects'] ?? []) as $pr) {
    $projectsList[$pr['id']] = [
        'id' => $pr['id'],
        'name' => $pr['name'],
        'category' => $pr['category'] ?? 'Solar',
        'technology' => $pr['category'] ?? 'Solar',
        'status' => $pr['status'] ?? 'Proposed',
        'location' => $pr['location'] ?? 'Location to be confirmed',
        'country' => $pr['country'] ?? 'India',
        'capacity' => $pr['capacity'] ?? '[Pending Verification]',
        'description' => $pr['description'] ?? '',
        'scope' => $pr['scope'] ?? '',
        'technical' => $pr['technical'] ?? '',
        'image' => $pr['image'] ?? 'assets/images/campus.jpg',
        'lat' => null,
        'lng' => null,
    ];
}
try {
    $pdo = Argal\Database::connection();
    $dbRows = $pdo->query(
        "SELECT p.*, c.name AS cat_name, l.country_name, l.state_region, l.latitude, l.longitude, m.storage_path
         FROM projects p
         LEFT JOIN project_categories c ON c.id = p.category_id
         LEFT JOIN project_locations l ON l.id = p.location_id
         LEFT JOIN media_assets m ON m.id = p.cover_media_id
         WHERE p.status = 'published'
         ORDER BY p.is_featured DESC, p.updated_at DESC"
    )->fetchAll();
    foreach ($dbRows as $r) {
        $projectsList[$r['slug']] = [
            'id' => $r['slug'],
            'name' => $r['name'],
            'category' => $r['cat_name'] ?: 'Solar',
            'technology' => $r['cat_name'] ?: 'Solar',
            'status' => ucfirst(str_replace('_', ' ', (string) $r['project_status'])),
            'location' => $r['state_region'] ?: '[Pending Verification]',
            'country' => $r['country_name'] ?: 'India',
            'capacity' => $r['capacity_label'] ?: '[Pending Verification]',
            'description' => (string) $r['description'],
            'scope' => (string) $r['scope_summary'],
            'technical' => (string) $r['technical_summary'],
            'image' => $r['storage_path'] ?: 'assets/images/campus.jpg',
            'lat' => $r['latitude'],
            'lng' => $r['longitude'],
        ];
    }
} catch (Throwable $e) {
    // Graceful fallback
}

// Legacy detail redirect (?id=...)
if (!empty($_GET['id'])) {
    header('Location: ' . site_url('/projects/' . urlencode((string) $_GET['id'])));
    exit;
}

$filtered = array_filter($projectsList, function ($p) use ($statusFilter, $catFilter, $locFilter, $techFilter): bool {
    if ($statusFilter !== 'All') {
        if ($statusFilter === 'Project Development Opportunities') {
            if (!in_array(strtolower($p['status']), ['proposed', 'upcoming'], true)) return false;
        } elseif (strcasecmp($p['status'], $statusFilter) !== 0 && strcasecmp($p['category'], $statusFilter) !== 0) {
            return false;
        }
    }
    if ($catFilter !== 'All' && strcasecmp($p['category'], $catFilter) !== 0) return false;
    if ($locFilter !== 'All' && strcasecmp($p['country'], $locFilter) !== 0) return false;
    if ($techFilter !== 'All' && strcasecmp($p['technology'], $techFilter) !== 0) return false;
    return true;
});

render_page_hero(
    'Project Portfolio',
    'Project Portfolio & Development Opportunities',
    'CMS-managed portfolio maintaining strict separation between Proposed/Upcoming opportunities and any future verified, awarded, ongoing, or completed projects.',
    [['label' => 'Home', 'url' => '/'], ['label' => 'Projects', 'url' => '/projects']],
    ['label' => 'Submit Project Enquiry', 'url' => '/contact'],
    ['label' => 'Development Models', 'url' => '/business/project-development-models'],
    'assets/images/campus.jpg',
    'Proposed Opportunities Distinct From Verified Awards'
);
?>
<section class="bg-[#F1F5F9] py-12">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 space-y-6">
    <!-- Status Filter Pills -->
    <div class="flex flex-wrap gap-2">
      <?php foreach ($statusOptions as $st): ?>
        <a href="<?= h(site_url('/projects?status=' . urlencode($st))) ?>"
           class="px-3.5 py-2 rounded-lg text-xs font-semibold border transition min-h-[38px] inline-flex items-center <?= ($catFilter === 'All' && strcasecmp($statusFilter, $st) === 0) ? 'bg-[#1E3A5F] text-white border-[#1E3A5F]' : 'bg-white text-slate-700 border-slate-300 hover:border-[#F59E0B]' ?>">
          <?= h($st) ?>
        </a>
      <?php endforeach; ?>
      <?php if ($catFilter !== 'All'): ?>
        <span class="px-3.5 py-2 rounded-lg text-xs font-bold bg-[#F59E0B] text-slate-950 border border-[#F59E0B] min-h-[38px] inline-flex items-center gap-2">
          Category: <?= h($catFilter) ?>
          <a href="<?= h(site_url('/projects')) ?>" aria-label="Clear category filter" class="font-extrabold hover:opacity-75">✕</a>
        </span>
      <?php endif; ?>
    </div>

    <!-- Multi-Facet Dropdown Filters -->
    <form method="GET" action="<?= h(site_url('/projects')) ?>" class="bg-white border border-slate-200 rounded-xl p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 text-xs items-end">
      <div>
        <label class="block font-semibold text-slate-700 mb-1">Status</label>
        <select name="status" class="w-full px-3 py-2 rounded border border-slate-300 bg-white">
          <?php foreach ($statusOptions as $o): ?><option value="<?= h($o) ?>" <?= strcasecmp($statusFilter, $o)===0?'selected':'' ?>><?= h($o) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block font-semibold text-slate-700 mb-1">Category</label>
        <select name="category" class="w-full px-3 py-2 rounded border border-slate-300 bg-white">
          <?php foreach ($catOptions as $o): ?><option value="<?= h($o) ?>" <?= strcasecmp($catFilter, $o)===0?'selected':'' ?>><?= h($o) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block font-semibold text-slate-700 mb-1">Country / Location</label>
        <select name="country" class="w-full px-3 py-2 rounded border border-slate-300 bg-white">
          <?php foreach ($countryOptions as $o): ?><option value="<?= h($o) ?>" <?= strcasecmp($locFilter, $o)===0?'selected':'' ?>><?= h($o) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block font-semibold text-slate-700 mb-1">Technology</label>
        <select name="technology" class="w-full px-3 py-2 rounded border border-slate-300 bg-white">
          <?php foreach ($techOptions as $o): ?><option value="<?= h($o) ?>" <?= strcasecmp($techFilter, $o)===0?'selected':'' ?>><?= h($o) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="flex gap-2">
        <button type="submit" class="flex-1 py-2 rounded bg-[#F59E0B] text-slate-950 font-semibold">Apply</button>
        <a href="<?= h(site_url('/projects')) ?>" class="px-3 py-2 rounded border border-slate-300 text-slate-700 font-medium">Reset</a>
      </div>
    </form>

    <!-- Results Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php if (empty($filtered)): ?>
        <div class="md:col-span-2 lg:col-span-3 bg-white border border-slate-200 rounded-xl p-10 text-center space-y-3">
          <div class="font-display font-bold text-lg text-slate-900">No Approved Project Records Match These Filters</div>
          <p class="text-xs text-slate-600 max-w-xl mx-auto">No verified projects are currently published under this selection. Draft or unapproved records remain visible only inside the Admin CMS.</p>
          <div class="pt-2 flex flex-wrap justify-center gap-3">
            <a href="<?= h(site_url('/projects')) ?>" class="px-4 py-2 rounded bg-[#1E3A5F] text-white text-xs font-semibold">View All Opportunities</a>
            <a href="<?= h(site_url('/contact')) ?>" class="px-4 py-2 rounded bg-[#F59E0B] text-slate-950 text-xs font-semibold">Submit Project Enquiry</a>
          </div>
        </div>
      <?php else: foreach ($filtered as $p): render_project_card($p); endforeach; endif; ?>
    </div>
  </div>
</section>
<?php
render_cta_banner(
    'Co-Develop or Partner on Renewable & Infrastructure Projects',
    'Discuss land, grid-connectivity, EPC collaboration, or project financing opportunities with our team.',
    'Explore Development Models',
    '/business/project-development-models',
    'Contact Team',
    '/contact'
);
