<?php
declare(strict_types=1);
/** @var array $allRoutes */
$q = trim((string) ($_GET['q'] ?? ''));
$results = [];

if ($q !== '') {
    $needle = mb_strtolower($q);
    foreach ($allRoutes as $r) {
        $hay = mb_strtolower($r['title'] . ' ' . $r['section'] . ' ' . $r['objective'] . ' ' . $r['route']);
        if (str_contains($hay, $needle)) {
            $results[] = [
                'type' => $r['section'],
                'title' => $r['title'],
                'snippet' => $r['objective'],
                'url' => $r['route'],
            ];
        }
    }
    foreach (($cms['projects'] ?? []) as $p) {
        $hay = mb_strtolower($p['name'] . ' ' . $p['description'] . ' ' . $p['category']);
        if (str_contains($hay, $needle)) {
            $results[] = [
                'type' => 'Project (' . $p['status'] . ')',
                'title' => $p['name'],
                'snippet' => $p['description'],
                'url' => '/projects/' . $p['id'],
            ];
        }
    }
    // Search ONLY published CMS database records (never draft/admin records)
    try {
        $pdo = Argal\Database::connection();
        $like = "%{$q}%";
        $st = $pdo->prepare("SELECT title, excerpt, slug FROM news_articles WHERE status='published' AND (title LIKE :q OR excerpt LIKE :q) LIMIT 10");
        $st->execute([':q' => $like]);
        foreach ($st->fetchAll() as $n) {
            $results[] = ['type' => 'News', 'title' => $n['title'], 'snippet' => (string)$n['excerpt'], 'url' => '/news/' . $n['slug']];
        }
        $st2 = $pdo->prepare("SELECT title, summary, slug FROM tenders WHERE status='published' AND (title LIKE :q OR summary LIKE :q) LIMIT 10");
        $st2->execute([':q' => $like]);
        foreach ($st2->fetchAll() as $t) {
            $results[] = ['type' => 'Tender / EOI', 'title' => $t['title'], 'snippet' => (string)$t['summary'], 'url' => '/tenders/' . $t['slug']];
        }
        $st3 = $pdo->prepare("SELECT title, description, slug FROM corporate_resources WHERE status='published' AND (title LIKE :q OR description LIKE :q) LIMIT 10");
        $st3->execute([':q' => $like]);
        foreach ($st3->fetchAll() as $res) {
            $results[] = ['type' => 'Resource', 'title' => $res['title'], 'snippet' => (string)$res['description'], 'url' => '/resources'];
        }
    } catch (Throwable $e) {
        // DB unavailable fallback gracefully to route + project search
    }
}

render_page_hero(
    'Site Search',
    $q !== '' ? 'Search Results for "' . $q . '"' : 'Search Argal Website',
    'Searches all 70 public pages, project opportunities, and published news, tenders, and resources.',
    [['label' => 'Home', 'url' => '/'], ['label' => 'Search', 'url' => '/search']]
);
?>
<section class="bg-[#F1F5F9] py-12">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 space-y-6">
    <form action="<?= h(site_url('/search')) ?>" method="GET" class="flex gap-2">
      <input name="q" type="search" value="<?= h($q) ?>" placeholder="Search solar, BESS, infrastructure, tenders..." class="flex-1 px-4 py-2.5 rounded border border-slate-300 bg-white text-sm">
      <button type="submit" class="px-6 py-2.5 rounded bg-[#0F172A] text-white font-semibold text-sm">Search</button>
    </form>

    <?php if ($q === ''): ?>
      <div class="bg-white border border-slate-200 rounded-xl p-8 text-center text-sm text-slate-600">Enter a keyword above to search all 70 pages and published records.</div>
    <?php elseif (empty($results)): ?>
      <div class="bg-white border border-slate-200 rounded-xl p-8 text-center text-sm text-slate-600">
        No results found for "<strong><?= h($q) ?></strong>". Try <a href="<?= h(site_url('/business/renewable-energy')) ?>" class="text-amber-700 font-semibold hover:underline">Renewable Energy</a>, <a href="<?= h(site_url('/projects')) ?>" class="text-amber-700 font-semibold hover:underline">Projects</a>, or <a href="<?= h(site_url('/contact')) ?>" class="text-amber-700 font-semibold hover:underline">Contact Us</a>.
      </div>
    <?php else: ?>
      <div class="text-xs text-slate-500">Found <strong><?= count($results) ?></strong> result(s).</div>
      <div class="space-y-3">
        <?php foreach ($results as $res): ?>
          <a href="<?= h(site_url($res['url'])) ?>" class="block p-5 rounded-xl bg-white border border-slate-200 hover:border-[#F59E0B] transition">
            <div class="text-[10px] font-bold uppercase tracking-widest text-amber-700"><?= h($res['type']) ?></div>
            <div class="mt-1 font-display font-bold text-base text-slate-900"><?= h($res['title']) ?></div>
            <p class="mt-1 text-xs text-slate-600 line-clamp-2"><?= h($res['snippet']) ?></p>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
