<?php
declare(strict_types=1);

use Argal\AuditLog;
use Argal\Auth;
use Argal\Validator;

$moduleConfigs = [
    'menus' => [
        'title' => 'Navigation Menus',
        'table' => 'navigation_menus',
        'perm'  => 'menus.manage',
        'fields' => [
            'name' => ['label' => 'Menu Name *', 'type' => 'text', 'required' => true],
            'slug' => ['label' => 'Slug *', 'type' => 'slug', 'required' => true],
            'location' => ['label' => 'Location', 'type' => 'select', 'options' => ['header_primary','header_utility','mega_menu','footer_col','mobile_drawer','sidebar']],
        ],
        'list_cols' => ['name', 'slug', 'location', 'status'],
    ],
    'services' => [
        'title' => 'Business Verticals & Services',
        'table' => 'business_verticals',
        'perm'  => 'services.manage',
        'fields' => [
            'name' => ['label' => 'Vertical / Service Name *', 'type' => 'text', 'required' => true],
            'slug' => ['label' => 'Slug *', 'type' => 'slug', 'required' => true],
            'category_group' => ['label' => 'Category Group', 'type' => 'select', 'options' => ['renewable_energy','power_grid','infrastructure','business_model']],
            'summary' => ['label' => 'Summary', 'type' => 'textarea'],
        ],
        'list_cols' => ['name', 'slug', 'category_group', 'status'],
    ],
    'technology-divisions' => [
        'title' => 'Technology & Innovation Divisions',
        'table' => 'technology_divisions',
        'perm'  => 'tech.manage',
        'fields' => [
            'name' => ['label' => 'Division Name *', 'type' => 'text', 'required' => true],
            'slug' => ['label' => 'Slug *', 'type' => 'slug', 'required' => true],
            'concept_status' => ['label' => 'Stage', 'type' => 'select', 'options' => ['concept','framework','pilot','active']],
            'summary' => ['label' => 'Summary', 'type' => 'textarea'],
        ],
        'list_cols' => ['name', 'slug', 'concept_status', 'status'],
    ],
    'tenders' => [
        'title' => 'Tenders, EOI, RFQ & RFP',
        'table' => 'tenders',
        'perm'  => 'tenders.manage',
        'fields' => [
            'title' => ['label' => 'Tender Title *', 'type' => 'text', 'required' => true],
            'slug' => ['label' => 'Slug *', 'type' => 'slug', 'required' => true],
            'reference_no' => ['label' => 'Reference No.', 'type' => 'text'],
            'tender_type' => ['label' => 'Type', 'type' => 'select', 'options' => ['tender','eoi','rfq','rfp','prequalification']],
            'tender_status' => ['label' => 'Tender Status', 'type' => 'select', 'options' => ['upcoming','open','under_evaluation','closed','cancelled']],
            'issuing_authority' => ['label' => 'Issuing Authority', 'type' => 'text'],
            'summary' => ['label' => 'Summary', 'type' => 'textarea'],
        ],
        'list_cols' => ['title', 'tender_type', 'tender_status', 'status'],
    ],
    'news' => [
        'title' => 'News, Press Releases & Announcements',
        'table' => 'news_articles',
        'perm'  => 'news.manage',
        'fields' => [
            'title' => ['label' => 'Headline *', 'type' => 'text', 'required' => true],
            'slug' => ['label' => 'Slug *', 'type' => 'slug', 'required' => true],
            'article_type' => ['label' => 'Type', 'type' => 'select', 'options' => ['news','press_release','announcement','event','insight']],
            'excerpt' => ['label' => 'Excerpt', 'type' => 'text'],
            'body' => ['label' => 'Body Content *', 'type' => 'textarea', 'required' => true],
        ],
        'list_cols' => ['title', 'article_type', 'status', 'created_at'],
    ],
    'resources' => [
        'title' => 'Corporate Resources & Downloads',
        'table' => 'corporate_resources',
        'perm'  => 'resources.manage',
        'fields' => [
            'title' => ['label' => 'Resource Title *', 'type' => 'text', 'required' => true],
            'slug' => ['label' => 'Slug *', 'type' => 'slug', 'required' => true],
            'resource_category' => ['label' => 'Category', 'type' => 'select', 'options' => ['brochure','company_profile','presentation','credentials','policy','report','other']],
            'version_label' => ['label' => 'Version', 'type' => 'text'],
            'description' => ['label' => 'Description', 'type' => 'textarea'],
        ],
        'list_cols' => ['title', 'resource_category', 'version_label', 'status'],
    ],
    'careers' => [
        'title' => 'Careers & Job Openings',
        'table' => 'job_openings',
        'perm'  => 'jobs.manage',
        'fields' => [
            'title' => ['label' => 'Job Title *', 'type' => 'text', 'required' => true],
            'slug' => ['label' => 'Slug *', 'type' => 'slug', 'required' => true],
            'department' => ['label' => 'Department *', 'type' => 'text', 'required' => true],
            'location_label' => ['label' => 'Location *', 'type' => 'text', 'required' => true],
            'employment_type' => ['label' => 'Employment Type', 'type' => 'select', 'options' => ['full_time','part_time','contract','internship','consultant']],
            'summary' => ['label' => 'Summary', 'type' => 'textarea'],
        ],
        'list_cols' => ['title', 'department', 'location_label', 'status'],
    ],
];

$cfg = $moduleConfigs[$adminRoute] ?? null;
if (!$cfg) {
    http_response_code(404);
    exit('Unknown CMS module.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $act = (string) ($_POST['action'] ?? '');
    if ($act === 'save') {
        $id = (int) ($_POST['id'] ?? 0);
        $values = [];
        $ok = true;
        foreach ($cfg['fields'] as $f => $meta) {
            $v = trim((string) ($_POST[$f] ?? ''));
            if ($meta['type'] === 'slug') {
                $v = strtolower($v);
                if (!Validator::slug($v)) {
                    admin_flash('Valid lowercase hyphenated slug is required.', 'error');
                    $ok = false;
                    break;
                }
            }
            if (!empty($meta['required']) && $v === '') {
                admin_flash("Field '{$meta['label']}' is required.", 'error');
                $ok = false;
                break;
            }
            $values[$f] = $v;
        }
        if ($ok) {
            try {
                if ($id > 0) {
                    $sets = [];
                    $bind = [':id' => $id, ':uid' => (int) $user['id']];
                    foreach ($values as $f => $v) {
                        $sets[] = "`{$f}` = :{$f}";
                        $bind[":{$f}"] = $v;
                    }
                    $sets[] = "`updated_by` = :uid";
                    $sql = "UPDATE {$cfg['table']} SET " . implode(', ', $sets) . " WHERE id = :id";
                    $st = $pdo->prepare($sql);
                    $st->execute($bind);
                    AuditLog::record($pdo, (int) $user['id'], $user['email'], "{$adminRoute}.update", $cfg['table'], (string) $id, 'Updated record');
                    admin_flash('Record updated in MySQL.');
                } else {
                    $cols = array_keys($values);
                    $placeholders = array_map(fn($c) => ":{$c}", $cols);
                    $bind = [];
                    foreach ($values as $f => $v) {
                        $bind[":{$f}"] = $v;
                    }
                    $cols[] = 'status';
                    $placeholders[] = "'draft'";
                    $cols[] = 'created_by';
                    $placeholders[] = ':uid';
                    $bind[':uid'] = (int) $user['id'];
                    $sql = "INSERT INTO {$cfg['table']} (" . implode(',', array_map(fn($c) => "`{$c}`", $cols)) . ") VALUES (" . implode(',', $placeholders) . ")";
                    $st = $pdo->prepare($sql);
                    $st->execute($bind);
                    AuditLog::record($pdo, (int) $user['id'], $user['email'], "{$adminRoute}.create", $cfg['table'], (string) $pdo->lastInsertId(), 'Created draft record');
                    admin_flash('Record added to MySQL as draft.');
                }
            } catch (PDOException $e) {
                admin_flash('Could not save record (check unique slug and valid values).', 'error');
            }
        }
    } elseif ($act === 'set_status') {
        $id = (int) ($_POST['id'] ?? 0);
        $to = (string) ($_POST['to_status'] ?? 'draft');
        if ($to === 'published' && !Auth::canPublish($user)) {
            admin_flash('Only Publisher/Approver or Super Admin may publish.', 'error');
        } elseif (in_array($to, Validator::CONTENT_STATUSES, true)) {
            $upd = $pdo->prepare("UPDATE {$cfg['table']} SET status = :st, updated_by = :uid WHERE id = :id");
            $upd->execute([':st' => $to, ':uid' => (int) $user['id'], ':id' => $id]);
            AuditLog::record($pdo, (int) $user['id'], $user['email'], "{$adminRoute}.status", $cfg['table'], (string) $id, "Status -> {$to}");
            admin_flash("Status updated to '{$to}'.");
        }
    } elseif ($act === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $del = $pdo->prepare("DELETE FROM {$cfg['table']} WHERE id = :id");
            $del->execute([':id' => $id]);
            AuditLog::record($pdo, (int) $user['id'], $user['email'], "{$adminRoute}.delete", $cfg['table'], (string) $id, 'Deleted record');
            admin_flash('Record deleted from MySQL.');
        }
    }
    header('Location: ' . admin_url($adminRoute));
    exit;
}

$editId = (int) ($_GET['edit'] ?? 0);
$editRow = null;
if ($editId > 0) {
    $st = $pdo->prepare("SELECT * FROM {$cfg['table']} WHERE id = :id LIMIT 1");
    $st->execute([':id' => $editId]);
    $editRow = $st->fetch() ?: null;
}

$rows = $pdo->query("SELECT * FROM {$cfg['table']} ORDER BY id DESC LIMIT 100")->fetchAll();

admin_render_layout($cfg['title'], $adminRoute, $user, function () use ($cfg, $rows, $user, $adminRoute, $editRow): void {
    ?>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
      <div class="lg:col-span-7 adm-card p-5 overflow-x-auto">
        <div class="flex items-center justify-between mb-3">
          <h2 class="font-display font-bold text-sm">MySQL Records (<?= count($rows) ?>)</h2>
          <?php if ($editRow): ?><a href="<?= h(admin_url($adminRoute)) ?>" class="text-xs font-semibold text-amber-700 hover:underline">+ New Record</a><?php endif; ?>
        </div>
        <?php if (empty($rows)): ?>
          <p class="text-xs text-slate-500 py-6 text-center">No records yet. Use the form to add one.</p>
        <?php else: ?>
          <table class="w-full text-xs text-left">
            <thead>
              <tr class="border-b border-slate-200 text-slate-500">
                <?php foreach ($cfg['list_cols'] as $col): ?><th class="py-2 pr-3 font-semibold uppercase text-[10px]"><?= h($col) ?></th><?php endforeach; ?>
                <th class="py-2 font-semibold uppercase text-[10px]">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <?php foreach ($rows as $r): ?>
                <tr class="<?= ($editRow && (int)$editRow['id']===(int)$r['id']) ? 'bg-amber-50/50' : '' ?>">
                  <?php foreach ($cfg['list_cols'] as $col): ?>
                    <td class="py-2.5 pr-3 text-slate-800 max-w-[180px] truncate"><?= h((string) ($r[$col] ?? '')) ?></td>
                  <?php endforeach; ?>
                  <td class="py-2.5 whitespace-nowrap">
                    <div class="flex items-center gap-1.5">
                      <a href="<?= h(admin_url($adminRoute . '?edit=' . (int)$r['id'])) ?>" class="inline-flex items-center gap-1 px-2 py-1 rounded bg-amber-100 text-amber-900 hover:bg-amber-200 font-semibold transition" title="Edit"><?= admin_icon('edit', 'w-3 h-3') ?> Edit</a>
                      <form method="POST" class="inline">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="set_status">
                        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                        <?php if (Auth::canPublish($user) && ($r['status'] ?? '') !== 'published'): ?>
                          <button name="to_status" value="published" class="inline-flex items-center gap-1 px-2 py-1 rounded bg-emerald-50 text-emerald-800 border border-emerald-200 hover:bg-emerald-100 font-semibold transition" title="Publish"><?= admin_icon('check', 'w-3 h-3') ?> Publish</button>
                        <?php else: ?>
                          <button name="to_status" value="draft" class="inline-flex items-center gap-1 px-2 py-1 rounded bg-slate-100 text-slate-700 border border-slate-200 hover:bg-slate-200 font-medium transition" title="Move to Draft"><?= admin_icon('archive', 'w-3 h-3') ?> Draft</button>
                        <?php endif; ?>
                      </form>
                      <form method="POST" class="inline" onsubmit="return confirm('Delete this record from MySQL?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                        <button type="submit" class="inline-flex items-center gap-1 px-2 py-1 rounded bg-red-50 text-red-700 border border-red-200 hover:bg-red-100 font-semibold transition" title="Delete"><?= admin_icon('trash', 'w-3 h-3') ?> Delete</button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        <?php endif; ?>
      </div>

      <div class="lg:col-span-5 adm-card p-5 self-start">
        <h2 class="font-display font-bold text-sm mb-3"><?= $editRow ? 'Edit Record #' . (int)$editRow['id'] : 'Add New Record' ?></h2>
        <form method="POST" class="space-y-3 text-xs">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="save">
          <input type="hidden" name="id" value="<?= $editRow ? (int)$editRow['id'] : 0 ?>">
          <?php foreach ($cfg['fields'] as $field => $meta): $val = (string) ($editRow[$field] ?? ''); ?>
            <div>
              <label class="font-semibold block mb-1"><?= h($meta['label']) ?></label>
              <?php if ($meta['type'] === 'textarea'): ?>
                <textarea name="<?= h($field) ?>" rows="3" <?= !empty($meta['required']) ? 'required' : '' ?> class="w-full px-3 py-2 rounded-lg border border-slate-300"><?= h($val) ?></textarea>
              <?php elseif ($meta['type'] === 'select'): ?>
                <select name="<?= h($field) ?>" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white">
                  <?php foreach ($meta['options'] as $opt): ?>
                    <option value="<?= h($opt) ?>" <?= $val === $opt ? 'selected' : '' ?>><?= h(ucwords(str_replace('_', ' ', $opt))) ?></option>
                  <?php endforeach; ?>
                </select>
              <?php else: ?>
                <input name="<?= h($field) ?>" value="<?= h($val) ?>" <?= !empty($meta['required']) ? 'required' : '' ?> class="w-full px-3 py-2 rounded-lg border border-slate-300">
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
          <button type="submit" class="w-full py-2.5 rounded-lg bg-[#F59E0B] hover:bg-[#D97706] text-slate-950 font-bold"><?= $editRow ? 'Update Record' : 'Save Draft' ?></button>
        </form>
      </div>
    </div>
    <?php
});
