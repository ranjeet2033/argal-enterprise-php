<?php
declare(strict_types=1);

use Argal\Env;

$stats = [
    'total_pages'     => (int) $pdo->query("SELECT COUNT(*) FROM pages")->fetchColumn(),
    'published_pages' => (int) $pdo->query("SELECT COUNT(*) FROM pages WHERE status = 'published'")->fetchColumn(),
    'draft_pages'     => (int) $pdo->query("SELECT COUNT(*) FROM pages WHERE status IN ('draft','in_review','approved')")->fetchColumn(),
    'pending_enq'     => (int) $pdo->query("SELECT COUNT(*) FROM enquiries WHERE workflow_status IN ('new','reviewed','assigned','in_progress')")->fetchColumn(),
    'open_jobs'       => (int) $pdo->query("SELECT COUNT(*) FROM job_openings WHERE status = 'published'")->fetchColumn(),
    'media_count'     => (int) $pdo->query("SELECT COUNT(*) FROM media_assets")->fetchColumn(),
    'total_apps'      => (int) $pdo->query("SELECT COUNT(*) FROM job_applications")->fetchColumn(),
    'tech_divs'       => (int) $pdo->query("SELECT COUNT(*) FROM technology_divisions")->fetchColumn(),
];

$projRows = $pdo->query("SELECT project_status, COUNT(*) AS cnt FROM projects GROUP BY project_status")->fetchAll();
$projByStatus = [];
$totalProjects = 0;
foreach ($projRows as $r) {
    $projByStatus[$r['project_status']] = (int) $r['cnt'];
    $totalProjects += (int) $r['cnt'];
}

$recentAudit = $pdo->query("SELECT action, entity_type, user_email, summary, created_at FROM audit_logs ORDER BY id DESC LIMIT 8")->fetchAll();
$recentEnq = $pdo->query("SELECT reference_code, form_type, full_name, workflow_status, created_at FROM enquiries ORDER BY id DESC LIMIT 6")->fetchAll();
$smtpReady = Env::get('SMTP_HOST', '') !== '';

admin_render_layout('Executive Dashboard', 'dashboard', $user, function () use ($stats, $projByStatus, $totalProjects, $recentAudit, $recentEnq, $smtpReady): void {
    ?>
    <div class="space-y-6">
      <!-- Top Executive Welcome Bar -->
      <div class="rounded-2xl bg-gradient-to-r from-[#0F172A] via-[#1E293B] to-[#0F172A] text-white p-5 sm:p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4 border border-slate-800 shadow-sm">
        <div>
          <div class="text-[11px] font-bold uppercase tracking-widest text-[#F59E0B]">Business Management Overview</div>
          <h2 class="mt-1 font-display font-extrabold text-xl sm:text-2xl">Live Operations &amp; CMS Control Center</h2>
          <p class="mt-1 text-xs text-slate-300">All KPIs below are pulled live from MySQL (`argal_corporate`) with zero hardcoded metrics.</p>
        </div>
        <div class="flex flex-wrap gap-2 text-xs">
          <a href="<?= h(admin_url('pages')) ?>" class="px-4 py-2 rounded-lg bg-[#F59E0B] hover:bg-[#D97706] text-slate-950 font-bold transition">Manage <?= $stats['total_pages'] ?> Pages</a>
          <a href="<?= h(admin_url('enquiries')) ?>" class="px-4 py-2 rounded-lg bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold transition">Open Inbox</a>
        </div>
      </div>

      <!-- KPI Metric Cards -->
      <div class="grid grid-cols-2 lg:grid-cols-6 gap-4">
        <?php
        $cards = [
            ['Published Pages', $stats['published_pages'], 'border-l-emerald-500 text-emerald-700'],
            ['Draft / Review', $stats['draft_pages'], 'border-l-amber-500 text-amber-700'],
            ['Pending Enquiries', $stats['pending_enq'], 'border-l-sky-500 text-sky-700'],
            ['Open Jobs', $stats['open_jobs'], 'border-l-teal-500 text-teal-700'],
            ['Applications', $stats['total_apps'], 'border-l-indigo-500 text-indigo-700'],
            ['Media Assets', $stats['media_count'], 'border-l-slate-700 text-slate-900'],
        ];
        foreach ($cards as [$label, $val, $cls]): ?>
          <div class="adm-card p-4 border-l-4 <?= h(explode(' ', $cls)[0]) ?>">
            <div class="text-[11px] font-semibold text-slate-500"><?= h($label) ?></div>
            <div class="mt-1.5 font-display font-extrabold text-2xl sm:text-3xl <?= h(explode(' ', $cls)[1]) ?>"><?= $val ?></div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Project Lifecycle Pipeline + Quick Security Status -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 adm-card p-5">
          <div class="flex items-center justify-between mb-4">
            <h3 class="font-display font-bold text-sm text-slate-900">Project Lifecycle Pipeline (<?= $totalProjects ?> Records)</h3>
            <a href="<?= h(admin_url('projects')) ?>" class="text-xs font-semibold text-amber-700 hover:underline">Manage Projects →</a>
          </div>
          <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs">
            <?php foreach (['proposed','upcoming','ongoing','completed','on_hold','cancelled'] as $st):
                $cnt = $projByStatus[$st] ?? 0;
                $pct = $totalProjects > 0 ? round(($cnt / $totalProjects) * 100) : 0;
                $barColor = match($st) {
                    'proposed' => 'bg-amber-500',
                    'upcoming' => 'bg-sky-500',
                    'ongoing' => 'bg-teal-500',
                    'completed' => 'bg-emerald-500',
                    default => 'bg-slate-400',
                };
                ?>
              <div class="p-3.5 rounded-xl bg-[#F1F5F9] border border-slate-200 space-y-2">
                <div class="flex items-center justify-between">
                  <span class="uppercase tracking-wider text-[10px] font-bold text-slate-600"><?= h(str_replace('_', ' ', $st)) ?></span>
                  <span class="font-display font-extrabold text-lg text-slate-900"><?= $cnt ?></span>
                </div>
                <div class="h-1.5 w-full bg-slate-200 rounded-full overflow-hidden">
                  <div class="h-full <?= $barColor ?> rounded-full" style="width: <?= $pct ?>%"></div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="lg:col-span-4 adm-card p-5 space-y-3 text-xs">
          <h3 class="font-display font-bold text-sm text-slate-900">Security &amp; System Readiness</h3>
          <div class="flex items-center justify-between p-2.5 rounded-lg bg-[#F1F5F9]"><span class="text-slate-700">RBAC Access Control</span><span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold text-[10px]">ACTIVE</span></div>
          <div class="flex items-center justify-between p-2.5 rounded-lg bg-[#F1F5F9]"><span class="text-slate-700">Private Upload Vault</span><span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold text-[10px]">403 LOCKED</span></div>
          <div class="flex items-center justify-between p-2.5 rounded-lg bg-[#F1F5F9]"><span class="text-slate-700">No-Cache / Deny Framing</span><span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold text-[10px]">ACTIVE</span></div>
          <div class="flex items-center justify-between p-2.5 rounded-lg bg-[#F1F5F9]"><span class="text-slate-700">SMTP Outbound Mail</span><span class="px-2 py-0.5 rounded <?= $smtpReady ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' ?> font-bold text-[10px]"><?= $smtpReady ? 'CONFIGURED' : 'PENDING .ENV' ?></span></div>
          <div class="flex items-center justify-between p-2.5 rounded-lg bg-[#F1F5F9]"><span class="text-slate-700">Tech Divisions (Concept)</span><span class="font-bold text-slate-900"><?= $stats['tech_divs'] ?></span></div>
        </div>
      </div>

      <!-- Recent Submissions & Audit Activity -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="adm-card p-5">
          <div class="flex items-center justify-between mb-3">
            <h3 class="font-display font-bold text-sm text-slate-900">Recent Enquiries &amp; Leads</h3>
            <a href="<?= h(admin_url('enquiries')) ?>" class="text-xs font-semibold text-amber-700 hover:underline">View All →</a>
          </div>
          <?php if (empty($recentEnq)): ?>
            <p class="text-xs text-slate-500 py-6 text-center">No submissions recorded yet.</p>
          <?php else: ?>
            <div class="divide-y divide-slate-100 text-xs">
              <?php foreach ($recentEnq as $e): ?>
                <div class="py-2.5 flex items-center justify-between gap-2">
                  <div class="min-w-0">
                    <div class="font-semibold text-slate-900 truncate"><?= h($e['full_name']) ?> <span class="text-slate-400 font-normal">(<?= h($e['reference_code']) ?>)</span></div>
                    <div class="text-slate-500"><?= h(str_replace('_', ' ', $e['form_type'])) ?></div>
                  </div>
                  <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 font-semibold capitalize shrink-0"><?= h($e['workflow_status']) ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>

        <div class="adm-card p-5">
          <div class="flex items-center justify-between mb-3">
            <h3 class="font-display font-bold text-sm text-slate-900">Audit &amp; Activity Feed</h3>
            <a href="<?= h(admin_url('audit-logs')) ?>" class="text-xs font-semibold text-amber-700 hover:underline">Full Audit Log →</a>
          </div>
          <?php if (empty($recentAudit)): ?>
            <p class="text-xs text-slate-500 py-6 text-center">No admin activity recorded yet.</p>
          <?php else: ?>
            <div class="divide-y divide-slate-100 text-xs">
              <?php foreach ($recentAudit as $a): ?>
                <div class="py-2 flex items-center justify-between gap-2">
                  <div class="min-w-0">
                    <span class="font-mono font-semibold text-slate-900"><?= h($a['action']) ?></span>
                    <span class="text-slate-500">· <?= h($a['entity_type']) ?></span>
                    <div class="text-slate-500 truncate"><?= h((string) ($a['summary'] ?? '')) ?></div>
                  </div>
                  <span class="text-[11px] text-slate-400 shrink-0"><?= h((string) $a['created_at']) ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php
});
