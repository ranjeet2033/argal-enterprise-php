<?php
declare(strict_types=1);
/** @var string $detailKind */
/** @var string $detailSlug */

if ($detailKind === 'projects') {
    $found = null;
    try {
        $pSt = Argal\Database::connection()->prepare(
            "SELECT p.*, c.name AS cat_name, l.country_name, l.state_region, m.storage_path
             FROM projects p
             LEFT JOIN project_categories c ON c.id = p.category_id
             LEFT JOIN project_locations l ON l.id = p.location_id
             LEFT JOIN media_assets m ON m.id = p.cover_media_id
             WHERE p.slug = :s AND p.status = 'published' LIMIT 1"
        );
        $pSt->execute([':s' => $detailSlug]);
        $r = $pSt->fetch();
        if ($r) {
            $found = [
                'name' => $r['name'],
                'category' => $r['cat_name'] ?: 'Energy',
                'status' => ucfirst(str_replace('_', ' ', (string) $r['project_status'])),
                'location' => $r['state_region'] ?: 'Pending Verification',
                'country' => $r['country_name'] ?: 'India',
                'capacity' => $r['capacity_label'] ?: 'Pending Verification',
                'description' => (string) $r['description'],
                'scope' => (string) $r['scope_summary'],
                'technical' => (string) $r['technical_summary'],
                'image' => $r['storage_path'] ?: 'assets/images/campus.jpg',
            ];
        }
    } catch (Throwable $e) {}
    if (!$found) {
        foreach (($cms['projects'] ?? []) as $pr) {
            if (($pr['id'] ?? '') === $detailSlug) { $found = $pr; break; }
        }
    }
    if ($found) {
        render_page_hero(
            'Project Detail · ' . ($found['category'] ?? 'Energy'),
            $found['name'],
            ($found['location'] ?? '') . ' • ' . ($found['country'] ?? 'India') . ' • ' . ($found['capacity'] ?? ''),
            [['label' => 'Home', 'url' => '/'], ['label' => 'Projects', 'url' => '/projects'], ['label' => $found['name'], 'url' => '/projects/' . $detailSlug]],
            ['label' => 'Enquire About Project', 'url' => '/contact'],
            ['label' => 'Back to Portfolio', 'url' => '/projects'],
            $found['image'],
            strtoupper($found['status'])
        );
        ?>
        <section class="bg-[#F1F5F9] py-12">
          <div class="max-w-5xl mx-auto px-4 sm:px-6 space-y-6">
            <img src="<?= h(site_url($found['image'])) ?>" alt="<?= h($found['name']) ?>" class="w-full h-72 sm:h-96 object-cover rounded-xl border border-slate-200">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
              <div class="p-4 rounded-xl bg-white border border-slate-200"><div class="text-slate-500">Status</div><div class="font-bold text-slate-900 mt-0.5"><?= h(strtoupper($found['status'])) ?></div></div>
              <div class="p-4 rounded-xl bg-white border border-slate-200"><div class="text-slate-500">Technology / Category</div><div class="font-bold text-slate-900 mt-0.5"><?= h($found['category'] ?? 'Energy') ?></div></div>
              <div class="p-4 rounded-xl bg-white border border-slate-200"><div class="text-slate-500">Country</div><div class="font-bold text-slate-900 mt-0.5"><?= h($found['country'] ?? 'India') ?></div></div>
              <div class="p-4 rounded-xl bg-white border border-slate-200"><div class="text-slate-500">Capacity Label</div><div class="font-bold text-slate-900 mt-0.5"><?= h($found['capacity'] ?? '[Pending Verification]') ?></div></div>
            </div>
            <div class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 space-y-4 text-sm text-slate-700 leading-relaxed">
              <p><strong>Overview:</strong> <?= h($found['description']) ?></p>
              <p><strong>Scope:</strong> <?= h($found['scope']) ?></p>
              <p><strong>Technical Framework:</strong> <?= h($found['technical']) ?></p>
              <p><strong>Location &amp; Coordinates:</strong> <?= h($found['location']) ?> — <em>Interactive map is intentionally omitted until verified coordinates are approved in CMS.</em></p>
            </div>
          </div>
        </section>
        <?php
        return;
    }
}

if ($detailKind === 'careers') {
    $job = null;
    try {
        $jSt = Argal\Database::connection()->prepare("SELECT slug, title, department, location_label, employment_type, summary FROM job_openings WHERE slug = :s AND status = 'published' LIMIT 1");
        $jSt->execute([':s' => $detailSlug]);
        $jr = $jSt->fetch();
        if ($jr) {
            $job = [
                'id' => $jr['slug'],
                'title' => $jr['title'],
                'dept' => $jr['department'],
                'loc' => $jr['location_label'],
                'type' => ucfirst(str_replace('_', ' ', (string) $jr['employment_type'])),
                'summary' => (string) $jr['summary'],
            ];
        }
    } catch (Throwable $e) {}
    if (!$job) {
        foreach (($cms['jobs'] ?? []) as $j) {
            if (($j['id'] ?? '') === $detailSlug) { $job = $j; break; }
        }
    }
    if ($job) {
        render_page_hero(
            'Career Opportunity',
            $job['title'],
            $job['dept'] . ' · ' . $job['loc'] . ' · ' . $job['type'],
            [['label' => 'Home', 'url' => '/'], ['label' => 'Careers', 'url' => '/careers'], ['label' => $job['title'], 'url' => '/careers/' . $detailSlug]],
            null,
            ['label' => 'All Roles', 'url' => '/careers']
        );
        ?>
        <section class="bg-[#F1F5F9] py-12">
          <div class="max-w-4xl mx-auto px-4 sm:px-6 space-y-6">
            <div class="bg-white border border-slate-200 rounded-xl p-6 text-sm text-slate-700"><?= h($job['summary']) ?></div>
            <?php render_enquiry_form('/careers/' . $detailSlug, ['Career Application' => 'Apply for: ' . $job['title']], true, 'job-apply-form'); ?>
          </div>
        </section>
        <?php
        return;
    }
}

if ($detailKind === 'tenders') {
    $row = null;
    try {
        $st = Argal\Database::connection()->prepare("SELECT * FROM tenders WHERE slug = :s AND status = 'published' LIMIT 1");
        $st->execute([':s' => $detailSlug]);
        $row = $st->fetch() ?: null;
    } catch (Throwable $e) {}
    if ($row) {
        render_page_hero(
            'Tender / ' . strtoupper((string)$row['tender_type']),
            $row['title'],
            (string)($row['issuing_authority'] ?? ''),
            [['label' => 'Home', 'url' => '/'], ['label' => 'Tenders', 'url' => '/government/tenders-prequalification'], ['label' => $row['title'], 'url' => '/tenders/' . $detailSlug]],
            ['label' => 'Submit Enquiry', 'url' => '/contact'],
            null,
            null,
            strtoupper((string)$row['tender_status'])
        );
        echo '<section class="bg-[#F1F5F9] py-12"><div class="max-w-4xl mx-auto px-4 sm:px-6 bg-white border border-slate-200 rounded-xl p-6 text-sm text-slate-700">' . h((string)$row['summary']) . '</div></section>';
        return;
    }
}

if ($detailKind === 'news') {
    $row = null;
    try {
        $st = Argal\Database::connection()->prepare("SELECT * FROM news_articles WHERE slug = :s AND status = 'published' LIMIT 1");
        $st->execute([':s' => $detailSlug]);
        $row = $st->fetch() ?: null;
    } catch (Throwable $e) {}
    if ($row) {
        render_page_hero(
            'News · ' . ucfirst((string)$row['article_type']),
            $row['title'],
            (string)($row['excerpt'] ?? ''),
            [['label' => 'Home', 'url' => '/'], ['label' => 'News & Media', 'url' => '/news-media'], ['label' => $row['title'], 'url' => '/news/' . $detailSlug]]
        );
        echo '<section class="bg-[#F1F5F9] py-12"><div class="max-w-4xl mx-auto px-4 sm:px-6 bg-white border border-slate-200 rounded-xl p-6 text-sm text-slate-700 leading-relaxed">' . nl2br(h((string)$row['body'])) . '</div></section>';
        return;
    }
}

if ($detailKind === 'legal') {
    $legalRow = null;
    try {
        $st = Argal\Database::connection()->prepare("SELECT title, body, status, version_label FROM legal_pages WHERE slug = :s AND locale = 'en' LIMIT 1");
        $st->execute([':s' => $detailSlug]);
        $legalRow = $st->fetch() ?: null;
    } catch (Throwable $e) {}
    $legalTitles = [
        'privacy-policy' => 'Privacy Policy',
        'terms-conditions' => 'Terms & Conditions',
        'disclaimer' => 'Corporate Disclaimer',
        'cookie-policy' => 'Cookie Policy',
    ];
    if ($legalRow || isset($legalTitles[$detailSlug])) {
        $lTitle = $legalRow['title'] ?? $legalTitles[$detailSlug];
        $lBody = $legalRow['body'] ?? '[Editable Legal Draft — Replace this text via the Admin CMS once approved by legal counsel.]';
        $lStatus = ($legalRow['status'] ?? 'draft') === 'published' ? null : 'Editable Legal Draft — Pending Review';
        render_page_hero(
            'Legal & Governance',
            $lTitle,
            'Version: ' . ($legalRow['version_label'] ?? '1.0-draft'),
            [['label' => 'Home', 'url' => '/'], ['label' => $lTitle, 'url' => '/legal/' . $detailSlug]],
            null,
            null,
            null,
            $lStatus
        );
        ?>
        <section class="bg-[#F1F5F9] py-12">
          <div class="max-w-4xl mx-auto px-4 sm:px-6 bg-white border border-slate-200 rounded-xl p-6 sm:p-8 text-sm text-slate-700 leading-relaxed">
            <?= nl2br(h($lBody)) ?>
          </div>
        </section>
        <?php
        return;
    }
}

// Fallback HTTP 404
http_response_code(404);
require __DIR__ . '/404.php';
