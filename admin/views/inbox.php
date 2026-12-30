<?php
declare(strict_types=1);

use Argal\AuditLog;
use Argal\Auth;

if ($adminRoute === 'enquiries' && isset($_GET['export']) && $_GET['export'] === 'csv') {
    if (!Auth::userCan($user, 'enquiries.export')) {
        http_response_code(403);
        exit('Forbidden: export permission required.');
    }
    $rows = $pdo->query("SELECT reference_code, form_type, full_name, email, phone, organization, workflow_status, created_at FROM enquiries ORDER BY id DESC")->fetchAll();
    AuditLog::record($pdo, (int) $user['id'], $user['email'], 'enquiries.export', 'enquiries', null, 'Exported enquiries CSV');
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="argal_enquiries_' . date('Ymd') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Reference', 'Form Type', 'Full Name', 'Email', 'Phone', 'Organization', 'Status', 'Created At']);
    foreach ($rows as $r) {
        fputcsv($out, array_values($r));
    }
    fclose($out);
    exit;
}

$tableMap = [
    'enquiries'    => ['title' => 'Enquiries Inbox', 'table' => 'enquiries', 'status_col' => 'workflow_status', 'statuses' => ['new','reviewed','assigned','in_progress','responded','closed','spam']],
    'investors'    => ['title' => 'Investor Enquiries', 'table' => 'investor_enquiries', 'status_col' => 'workflow_status', 'statuses' => ['new','reviewing','responded','closed','spam']],
    'partners'     => ['title' => 'Partners Registry', 'table' => 'partners_vendors', 'status_col' => 'registration_status', 'statuses' => ['submitted','under_review','approved','rejected','suspended','archived']],
    'vendors'      => ['title' => 'Vendors, Suppliers & Contractors', 'table' => 'partners_vendors', 'status_col' => 'registration_status', 'statuses' => ['submitted','under_review','approved','rejected','suspended','archived']],
    'applications' => ['title' => 'Job Applications', 'table' => 'job_applications', 'status_col' => 'application_status', 'statuses' => ['received','shortlisted','interviewing','offered','rejected','archived']],
];
$cfg = $tableMap[$adminRoute];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $id = (int) ($_POST['id'] ?? 0);
    $newStatus = (string) ($_POST['status'] ?? '');
    if ($id > 0 && in_array($newStatus, $cfg['statuses'], true)) {
        $upd = $pdo->prepare("UPDATE {$cfg['table']} SET {$cfg['status_col']} = :st WHERE id = :id");
        $upd->execute([':st' => $newStatus, ':id' => $id]);
        if ($adminRoute === 'enquiries' && isset($_POST['internal_notes'])) {
            $nUpd = $pdo->prepare("UPDATE enquiries SET internal_notes = :n WHERE id = :id");
            $nUpd->execute([':n' => trim((string) $_POST['internal_notes']), ':id' => $id]);
        }
        AuditLog::record($pdo, (int) $user['id'], $user['email'], "{$adminRoute}.status", $cfg['table'], (string) $id, "Status -> {$newStatus}");
        admin_flash('Record updated.');
    }
    header('Location: ' . admin_url($adminRoute));
    exit;
}

$q = trim((string) ($_GET['q'] ?? ''));
$stFilter = trim((string) ($_GET['status'] ?? ''));
$ftFilter = trim((string) ($_GET['form_type'] ?? ''));
$fromFilter = trim((string) ($_GET['from'] ?? ''));
$toFilter = trim((string) ($_GET['to'] ?? ''));
$clauses = [];
$params = [];
if ($adminRoute === 'partners') {
    $clauses[] = "entity_type IN ('partner','epc_partner','business_associate')";
} elseif ($adminRoute === 'vendors') {
    $clauses[] = "entity_type IN ('vendor','supplier','contractor')";
}
if ($stFilter !== '' && in_array($stFilter, $cfg['statuses'], true)) {
    $clauses[] = "{$cfg['status_col']} = :st";
    $params[':st'] = $stFilter;
}
if ($adminRoute === 'enquiries' && $ftFilter !== '') {
    $clauses[] = "form_type = :ft";
    $params[':ft'] = $ftFilter;
}
if ($fromFilter !== '') {
    $clauses[] = "created_at >= :dt_from";
    $params[':dt_from'] = $fromFilter . ' 00:00:00';
}
if ($toFilter !== '') {
    $clauses[] = "created_at <= :dt_to";
    $params[':dt_to'] = $toFilter . ' 23:59:59';
}
if ($q !== '') {
    $clauses[] = "(email LIKE :q OR " . ($adminRoute === 'partners' || $adminRoute === 'vendors' ? 'company_name' : 'full_name') . " LIKE :q)";
    $params[':q'] = "%{$q}%";
}
$where = !empty($clauses) ? 'WHERE ' . implode(' AND ', $clauses) : '';
$stmt = $pdo->prepare("SELECT * FROM {$cfg['table']} {$where} ORDER BY id DESC LIMIT 100");
$stmt->execute($params);
$rows = $stmt->fetchAll();

admin_render_layout($cfg['title'], $adminRoute, $user, function () use ($cfg, $rows, $adminRoute, $q, $stFilter, $ftFilter, $fromFilter, $toFilter, $user): void {
    $eightTypes = ['government_psu','project_epc','investor_funding','international_business','vendor_contractor','technology_partner','careers_recruitment','general_corporate'];
    ?>
    <div class="bg-white border border-slate-200 rounded-xl p-5 space-y-4">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex flex-wrap gap-2 text-xs">
          <input name="q" value="<?= h($q) ?>" placeholder="Search name or email..." class="px-3 py-1.5 rounded border border-slate-300">
          <?php if ($adminRoute === 'enquiries'): ?>
            <select name="form_type" class="px-3 py-1.5 rounded border border-slate-300 bg-white">
              <option value="">All 8 Form Types</option>
              <?php foreach ($eightTypes as $ft): ?><option value="<?= $ft ?>" <?= $ftFilter===$ft?'selected':'' ?>><?= h(ucwords(str_replace('_',' ',$ft))) ?></option><?php endforeach; ?>
            </select>
          <?php endif; ?>
          <select name="status" class="px-3 py-1.5 rounded border border-slate-300 bg-white">
            <option value="">All Statuses</option>
            <?php foreach ($cfg['statuses'] as $s): ?><option value="<?= $s ?>" <?= $stFilter===$s?'selected':'' ?>><?= h(str_replace('_',' ',$s)) ?></option><?php endforeach; ?>
          </select>
          <input name="from" type="date" value="<?= h($fromFilter) ?>" class="px-2.5 py-1.5 rounded border border-slate-300">
          <input name="to" type="date" value="<?= h($toFilter) ?>" class="px-2.5 py-1.5 rounded border border-slate-300">
          <button class="px-4 py-1.5 rounded bg-[#0F172A] text-white font-semibold">Filter</button>
        </form>
        <?php if ($adminRoute === 'enquiries' && Auth::userCan($user, 'enquiries.export')): ?>
          <a href="<?= h(admin_url('enquiries?export=csv')) ?>" class="px-3 py-1.5 rounded border border-amber-600 text-amber-700 text-xs font-semibold">Export CSV</a>
        <?php endif; ?>
      </div>

      <?php if (empty($rows)): ?>
        <p class="text-xs text-slate-500 py-8 text-center">No records found.</p>
      <?php else: ?>
        <div class="space-y-3 text-xs">
          <?php foreach ($rows as $r): ?>
            <div class="p-4 rounded-lg bg-[#F1F5F9] border border-slate-200 space-y-2">
              <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                  <div class="font-bold text-slate-900"><?= h((string) ($r['full_name'] ?? $r['company_name'] ?? '')) ?> <span class="text-slate-500 font-normal">· <?= h((string) ($r['email'] ?? '')) ?></span></div>
                  <div class="text-slate-500 mt-0.5"><?= h((string) ($r['reference_code'] ?? $r['entity_type'] ?? '')) ?> · <?= h((string) ($r['created_at'] ?? '')) ?></div>
                </div>
                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-white border border-slate-300"><?= h((string) ($r[$cfg['status_col']] ?? '')) ?></span>
              </div>
              <?php if (!empty($r['message'])): ?><p class="text-slate-700"><?= h((string) $r['message']) ?></p><?php endif; ?>
              <?php if (!empty($r['resume_media_id'])): ?>
                <a href="<?= h(admin_url('download?id=' . (int)$r['resume_media_id'])) ?>" class="inline-block text-amber-700 font-semibold hover:underline">Download Resume (Protected) →</a>
              <?php endif; ?>
              <form method="POST" class="flex flex-wrap items-center gap-2 pt-2 border-t border-slate-200">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <select name="status" class="px-2.5 py-1 rounded border border-slate-300 bg-white">
                  <?php foreach ($cfg['statuses'] as $s): ?><option value="<?= $s ?>" <?= ($r[$cfg['status_col']]??'')===$s?'selected':'' ?>><?= h(str_replace('_',' ',$s)) ?></option><?php endforeach; ?>
                </select>
                <?php if ($adminRoute === 'enquiries'): ?>
                  <input name="internal_notes" value="<?= h((string) ($r['internal_notes'] ?? '')) ?>" placeholder="Internal note..." class="flex-1 min-w-[160px] px-2.5 py-1 rounded border border-slate-300 bg-white">
                <?php endif; ?>
                <button class="px-3 py-1 rounded bg-[#F59E0B] text-slate-950 font-semibold">Update</button>
              </form>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
    <?php
});
