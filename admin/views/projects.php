<?php
declare(strict_types=1);

use Argal\AuditLog;
use Argal\Auth;
use Argal\Validator;

$canManage = Auth::userCan($user, 'projects.manage') || Auth::userCan($user, 'projects.edit');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    if (!$canManage) {
        admin_flash('Forbidden: insufficient permission to modify projects.', 'error');
    } else {
        $act = (string) ($_POST['action'] ?? '');
        if ($act === 'save_project') {
            $id = (int) ($_POST['id'] ?? 0);
            $name = trim((string) ($_POST['name'] ?? ''));
            $slug = strtolower(trim((string) ($_POST['slug'] ?? '')));
            $catId = (int) ($_POST['category_id'] ?? 0) ?: null;
            $locId = (int) ($_POST['location_id'] ?? 0) ?: null;
            $pStatus = (string) ($_POST['project_status'] ?? 'proposed');
            $aStatus = trim((string) ($_POST['award_status'] ?? '')) ?: null;
            $wfStatus = (string) ($_POST['workflow_status'] ?? 'draft');
            $cap = trim((string) ($_POST['capacity_label'] ?? ''));
            $desc = trim((string) ($_POST['description'] ?? ''));
            $scope = trim((string) ($_POST['scope_summary'] ?? ''));
            $tech = trim((string) ($_POST['technical_summary'] ?? ''));
            $confirmStatus = !empty($_POST['confirm_status_change']);

            if ($name === '' || !Validator::slug($slug)) {
                admin_flash('Project name and clean lowercase hyphenated slug are required.', 'error');
            } elseif (!in_array($wfStatus, Validator::CONTENT_STATUSES, true)) {
                admin_flash('Invalid workflow status.', 'error');
            } elseif ($wfStatus === 'published' && !Auth::canPublish($user) && !Auth::userCan($user, '*')) {
                admin_flash('Only Publisher/Approver or Super Admin may publish projects.', 'error');
            } else {
                $check = Validator::validateProjectStatus($pStatus, $aStatus);
                if (!$check['ok']) {
                    admin_flash($check['error'], 'error');
                } elseif ((in_array($pStatus, ['ongoing', 'completed'], true) || in_array($aStatus, ['awarded', 'contract_signed'], true)) && !$confirmStatus) {
                    admin_flash('Explicit confirmation checkbox is required before setting a project to Ongoing, Completed, or Awarded.', 'error');
                } else {
                    try {
                        if ($id > 0) {
                            $upd = $pdo->prepare(
                                "UPDATE projects SET slug=:s, category_id=:cat, location_id=:loc, name=:n, project_status=:ps,
                                 award_status=:as, status=:wf, capacity_label=:cap, description=:d, scope_summary=:sc, technical_summary=:tc, updated_by=:uid WHERE id=:id"
                            );
                            $upd->execute([
                                ':s' => $slug, ':cat' => $catId, ':loc' => $locId, ':n' => $name, ':ps' => $pStatus,
                                ':as' => $aStatus, ':wf' => $wfStatus, ':cap' => $cap, ':d' => $desc, ':sc' => $scope, ':tc' => $tech,
                                ':uid' => (int) $user['id'], ':id' => $id,
                            ]);
                            AuditLog::record($pdo, (int) $user['id'], $user['email'], 'project.update', 'projects', (string) $id, "Updated project '{$name}' ({$pStatus})");
                            admin_flash("Project '{$name}' updated in MySQL.");
                        } else {
                            $ins = $pdo->prepare(
                                "INSERT INTO projects (slug, locale, category_id, location_id, name, project_status, award_status, capacity_label, description, scope_summary, technical_summary, status, created_by, updated_by)
                                 VALUES (:s, 'en', :cat, :loc, :n, :ps, :as, :cap, :d, :sc, :tc, :wf, :uid1, :uid2)"
                            );
                            $ins->execute([
                                ':s' => $slug, ':cat' => $catId, ':loc' => $locId, ':n' => $name, ':ps' => $pStatus,
                                ':as' => $aStatus, ':cap' => $cap, ':d' => $desc, ':sc' => $scope, ':tc' => $tech,
                                ':wf' => $wfStatus, ':uid1' => (int) $user['id'], ':uid2' => (int) $user['id'],
                            ]);
                            $newId = (int) $pdo->lastInsertId();
                            AuditLog::record($pdo, (int) $user['id'], $user['email'], 'project.create', 'projects', (string) $newId, "Created project '{$name}' ({$pStatus})");
                            admin_flash("Project '{$name}' added to MySQL.");
                        }
                    } catch (PDOException $e) {
                        admin_flash('Could not save project (slug may already exist).', 'error');
                    }
                }
            }
        } elseif ($act === 'delete_project') {
            $delId = (int) ($_POST['id'] ?? 0);
            if ($delId > 0) {
                $del = $pdo->prepare("DELETE FROM projects WHERE id = :id");
                $del->execute([':id' => $delId]);
                AuditLog::record($pdo, (int) $user['id'], $user['email'], 'project.delete', 'projects', (string) $delId, "Deleted project #{$delId}");
                admin_flash('Project deleted from MySQL.');
            }
        }
    }
    header('Location: ' . admin_url('projects'));
    exit;
}

$editId = (int) ($_GET['edit'] ?? 0);
$editRow = null;
if ($editId > 0) {
    $st = $pdo->prepare("SELECT * FROM projects WHERE id = :id LIMIT 1");
    $st->execute([':id' => $editId]);
    $editRow = $st->fetch() ?: null;
}

$filterStatus = (string) ($_GET['status'] ?? 'all');
$params = [];
$where = '';
if (in_array($filterStatus, Validator::PROJECT_STATUSES, true)) {
    $where = 'WHERE p.project_status = :st';
    $params[':st'] = $filterStatus;
}
$stmt = $pdo->prepare(
    "SELECT p.*, c.name AS category_name, l.country_name
     FROM projects p
     LEFT JOIN project_categories c ON c.id = p.category_id
     LEFT JOIN project_locations l ON l.id = p.location_id
     {$where}
     ORDER BY p.updated_at DESC, p.id DESC"
);
$stmt->execute($params);
$projects = $stmt->fetchAll();
$cats = $pdo->query("SELECT id, name FROM project_categories ORDER BY sort_order")->fetchAll();
$locs = $pdo->query("SELECT id, country_name, state_region FROM project_locations ORDER BY id")->fetchAll();

admin_render_layout('Projects Portfolio CMS', 'projects', $user, function () use ($projects, $cats, $locs, $filterStatus, $canManage, $editRow): void {
    ?>
    <div class="space-y-6">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2 text-xs">
          <?php foreach (array_merge(['all'], Validator::PROJECT_STATUSES) as $st): ?>
            <a href="<?= h(admin_url('projects?status=' . $st)) ?>"
               class="px-3 py-1.5 rounded-lg border font-semibold capitalize <?= $filterStatus === $st ? 'bg-[#0F172A] text-white border-[#0F172A]' : 'bg-white text-slate-700 border-slate-300' ?>">
              <?= h(str_replace('_', ' ', $st)) ?>
            </a>
          <?php endforeach; ?>
        </div>
        <?php if ($editRow): ?>
          <a href="<?= h(admin_url('projects')) ?>" class="text-xs font-semibold text-amber-700 hover:underline">+ Add New Project</a>
        <?php endif; ?>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 adm-card p-5">
          <h2 class="font-display font-bold text-sm mb-3">Projects in MySQL (<?= count($projects) ?>)</h2>
          <div class="space-y-3 text-xs">
            <?php if (empty($projects)): ?>
              <p class="text-slate-500 py-4 text-center">No projects found for filter "<?= h($filterStatus) ?>".</p>
            <?php else: foreach ($projects as $p): ?>
              <div class="p-4 rounded-xl bg-[#F1F5F9] border <?= ($editRow && (int)$editRow['id']===(int)$p['id']) ? 'border-[#F59E0B] bg-amber-50/40' : 'border-slate-200' ?>">
                <div class="flex items-start justify-between gap-3">
                  <div>
                    <div class="font-bold text-slate-900"><?= h($p['name']) ?></div>
                    <div class="text-slate-500 mt-0.5"><?= h((string)$p['category_name']) ?> · <?= h((string)$p['capacity_label']) ?> · <?= h((string)$p['country_name']) ?> · <span class="uppercase font-semibold"><?= h($p['status']) ?></span></div>
                  </div>
                  <div class="flex flex-col items-end gap-1 shrink-0">
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-amber-100 text-amber-900 border border-amber-200"><?= h($p['project_status']) ?></span>
                    <?php if (!empty($p['award_status'])): ?>
                      <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-100 text-emerald-900"><?= h($p['award_status']) ?></span>
                    <?php endif; ?>
                  </div>
                </div>
                <?php if ($canManage): ?>
                  <div class="mt-3 pt-2.5 border-t border-slate-200 flex items-center gap-2">
                    <a href="<?= h(admin_url('projects?edit=' . (int)$p['id'])) ?>" class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-amber-100 text-amber-900 hover:bg-amber-200 font-semibold transition"><?= admin_icon('edit', 'w-3 h-3') ?> Edit</a>
                    <form method="POST" onsubmit="return confirm('Delete this project from MySQL?');">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="delete_project">
                      <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                      <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-red-50 text-red-700 border border-red-200 hover:bg-red-100 font-semibold transition"><?= admin_icon('trash', 'w-3 h-3') ?> Delete</button>
                    </form>
                  </div>
                <?php endif; ?>
              </div>
            <?php endforeach; endif; ?>
          </div>
        </div>

        <div class="lg:col-span-5 adm-card p-5 self-start">
          <h2 class="font-display font-bold text-sm mb-3"><?= $editRow ? 'Edit Project: ' . h($editRow['name']) : 'Add New Project' ?></h2>
          <?php if (!$canManage): ?>
            <p class="text-xs text-slate-500">Read-only access for your role.</p>
          <?php else: ?>
            <form method="POST" class="space-y-3 text-xs">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="save_project">
              <input type="hidden" name="id" value="<?= $editRow ? (int)$editRow['id'] : 0 ?>">
              <div><label class="font-semibold block mb-1">Project Name *</label><input name="name" required value="<?= h($editRow['name'] ?? '') ?>" class="w-full px-3 py-2 rounded-lg border border-slate-300"></div>
              <div><label class="font-semibold block mb-1">Slug *</label><input name="slug" required value="<?= h($editRow['slug'] ?? '') ?>" placeholder="project-slug" class="w-full px-3 py-2 rounded-lg border border-slate-300"></div>
              <div class="grid grid-cols-2 gap-2">
                <div><label class="font-semibold block mb-1">Category</label><select name="category_id" class="w-full px-2 py-2 rounded-lg border border-slate-300 bg-white"><?php foreach ($cats as $c): ?><option value="<?= (int)$c['id'] ?>" <?= ($editRow && (int)$editRow['category_id']===(int)$c['id'])?'selected':'' ?>><?= h($c['name']) ?></option><?php endforeach; ?></select></div>
                <div><label class="font-semibold block mb-1">Location</label><select name="location_id" class="w-full px-2 py-2 rounded-lg border border-slate-300 bg-white"><?php foreach ($locs as $l): ?><option value="<?= (int)$l['id'] ?>" <?= ($editRow && (int)$editRow['location_id']===(int)$l['id'])?'selected':'' ?>><?= h($l['country_name']) ?></option><?php endforeach; ?></select></div>
              </div>
              <div class="grid grid-cols-2 gap-2">
                <div><label class="font-semibold block mb-1">Project Status</label><select name="project_status" class="w-full px-2 py-2 rounded-lg border border-slate-300 bg-white"><?php foreach (Validator::PROJECT_STATUSES as $ps): ?><option value="<?= $ps ?>" <?= (($editRow['project_status']??'proposed')===$ps)?'selected':'' ?>><?= h(str_replace('_',' ',$ps)) ?></option><?php endforeach; ?></select></div>
                <div><label class="font-semibold block mb-1">Award Status</label><select name="award_status" class="w-full px-2 py-2 rounded-lg border border-slate-300 bg-white"><option value="">None / Unconfirmed</option><option value="loi_received" <?= (($editRow['award_status']??'')==='loi_received')?'selected':'' ?>>LOI Received</option><option value="awarded" <?= (($editRow['award_status']??'')==='awarded')?'selected':'' ?>>Awarded</option><option value="contract_signed" <?= (($editRow['award_status']??'')==='contract_signed')?'selected':'' ?>>Contract Signed</option></select></div>
              </div>
              <div class="grid grid-cols-2 gap-2">
                <div><label class="font-semibold block mb-1">CMS Publish Status</label><select name="workflow_status" class="w-full px-2 py-2 rounded-lg border border-slate-300 bg-white"><?php foreach (Validator::CONTENT_STATUSES as $ws): ?><option value="<?= $ws ?>" <?= (($editRow['status']??'draft')===$ws)?'selected':'' ?>><?= h(ucfirst(str_replace('_',' ',$ws))) ?></option><?php endforeach; ?></select></div>
                <div><label class="font-semibold block mb-1">Capacity Label</label><input name="capacity_label" value="<?= h($editRow['capacity_label'] ?? '') ?>" placeholder="250 MW (Proposed)" class="w-full px-3 py-2 rounded-lg border border-slate-300"></div>
              </div>
              <div><label class="font-semibold block mb-1">Description</label><textarea name="description" rows="2" class="w-full px-3 py-2 rounded-lg border border-slate-300"><?= h($editRow['description'] ?? '') ?></textarea></div>
              <div><label class="font-semibold block mb-1">Scope Summary</label><textarea name="scope_summary" rows="2" class="w-full px-3 py-2 rounded-lg border border-slate-300"><?= h($editRow['scope_summary'] ?? '') ?></textarea></div>
              <div><label class="font-semibold block mb-1">Technical Summary</label><textarea name="technical_summary" rows="2" class="w-full px-3 py-2 rounded-lg border border-slate-300"><?= h($editRow['technical_summary'] ?? '') ?></textarea></div>
              <label class="flex items-start gap-2 p-2.5 rounded-lg bg-amber-50 border border-amber-200 text-[11px] text-amber-900">
                <input type="checkbox" name="confirm_status_change" value="1" class="mt-0.5">
                <span>I confirm documentary evidence exists if marking this project Ongoing, Completed, or Awarded.</span>
              </label>
              <button type="submit" class="w-full py-2.5 rounded-lg bg-[#F59E0B] hover:bg-[#D97706] text-slate-950 font-bold"><?= $editRow ? 'Update Project' : 'Save New Project' ?></button>
            </form>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php
});
