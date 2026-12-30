<?php
declare(strict_types=1);

use Argal\AuditLog;
use Argal\Auth;
use Argal\Validator;

$blockTypes = ['hero','intro','content','feature_grid','service_cards','project_showcase','verified_stats','image_gallery','downloads','quote_message','cta','faq','contact_form'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $act = (string) ($_POST['action'] ?? '');

    if ($act === 'save_page') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0 && !Auth::userCan($user, 'content.edit')) {
            admin_flash('You do not have permission to edit pages.', 'error');
        } elseif ($id === 0 && !Auth::userCan($user, 'content.create')) {
            admin_flash('You do not have permission to create pages.', 'error');
        } else {
            $slug = strtolower(trim((string) ($_POST['slug'] ?? '')));
            $routePath = '/' . ltrim(trim((string) ($_POST['route_path'] ?? $slug)), '/');
            $title = trim((string) ($_POST['title'] ?? ''));
            $locale = trim((string) ($_POST['locale'] ?? 'en'));
            $pageType = trim((string) ($_POST['page_type'] ?? 'core'));
            $summary = trim((string) ($_POST['summary'] ?? ''));
            $seoTitle = trim((string) ($_POST['seo_title'] ?? ''));
            $seoDesc = trim((string) ($_POST['seo_description'] ?? ''));
            $canonical = trim((string) ($_POST['canonical_url'] ?? ''));
            $schemaType = trim((string) ($_POST['schema_type'] ?? 'WebPage'));
            $publishAt = trim((string) ($_POST['publish_at'] ?? '')) ?: null;

            if ($title === '' || $slug === '' || !Validator::slug($slug)) {
                admin_flash('Title and a clean lowercase hyphenated slug are required.', 'error');
            } else {
                try {
                    if ($id > 0) {
                        $prev = $pdo->prepare("SELECT * FROM pages WHERE id = :id");
                        $prev->execute([':id' => $id]);
                        $oldRow = $prev->fetch();
                        if ($oldRow) {
                            AuditLog::saveRevision($pdo, 'pages', $id, (string) $oldRow['status'], $oldRow, (int) $user['id'], 'Before edit');
                        }
                        $upd = $pdo->prepare(
                            "UPDATE pages SET slug=:s, route_path=:rp, locale=:loc, page_type=:pt, title=:t, summary=:sum,
                             seo_title=:st, seo_description=:sd, canonical_url=:cu, schema_type=:sch, publish_at=:pa, updated_by=:uid
                             WHERE id=:id"
                        );
                        $upd->execute([
                            ':s' => $slug, ':rp' => $routePath, ':loc' => $locale, ':pt' => $pageType, ':t' => $title,
                            ':sum' => $summary, ':st' => $seoTitle, ':sd' => $seoDesc, ':cu' => $canonical,
                            ':sch' => $schemaType, ':pa' => $publishAt, ':uid' => (int) $user['id'], ':id' => $id,
                        ]);
                        AuditLog::record($pdo, (int) $user['id'], $user['email'], 'page.update', 'pages', (string) $id, "Updated page '{$title}'");
                        admin_flash('Page updated and revision snapshot saved.');
                    } else {
                        $ins = $pdo->prepare(
                            "INSERT INTO pages (slug, route_path, locale, page_type, title, summary, status, seo_title, seo_description, canonical_url, schema_type, publish_at, created_by, updated_by)
                             VALUES (:s, :rp, :loc, :pt, :t, :sum, 'draft', :st, :sd, :cu, :sch, :pa, :uid1, :uid2)"
                        );
                        $ins->execute([
                            ':s' => $slug, ':rp' => $routePath, ':loc' => $locale, ':pt' => $pageType, ':t' => $title,
                            ':sum' => $summary, ':st' => $seoTitle, ':sd' => $seoDesc, ':cu' => $canonical,
                            ':sch' => $schemaType, ':pa' => $publishAt, ':uid1' => (int) $user['id'], ':uid2' => (int) $user['id'],
                        ]);
                        $newId = (int) $pdo->lastInsertId();
                        AuditLog::record($pdo, (int) $user['id'], $user['email'], 'page.create', 'pages', (string) $newId, "Created draft page '{$title}'");
                        admin_flash("Draft page '{$title}' created.");
                    }
                } catch (PDOException $e) {
                    admin_flash('Database error (slug or route_path may already exist for this locale).', 'error');
                }
            }
        }
    } elseif ($act === 'transition_status') {
        $id = (int) ($_POST['id'] ?? 0);
        $to = (string) ($_POST['to_status'] ?? '');
        $stmt = $pdo->prepare("SELECT * FROM pages WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if ($row) {
            $check = Validator::canTransitionStatus((string) $row['status'], $to, $user);
            if (!$check['ok']) {
                admin_flash($check['error'], 'error');
            } else {
                AuditLog::saveRevision($pdo, 'pages', $id, (string) $row['status'], $row, (int) $user['id'], "Status {$row['status']} -> {$to}");
                $upd = $pdo->prepare("UPDATE pages SET status = :st, updated_by = :uid WHERE id = :id");
                $upd->execute([':st' => $to, ':uid' => (int) $user['id'], ':id' => $id]);
                AuditLog::record($pdo, (int) $user['id'], $user['email'], 'workflow.transition', 'pages', (string) $id, "{$row['status']} -> {$to}");
                admin_flash("Page status updated to '{$to}'.");
            }
        }
    } elseif ($act === 'duplicate_page' && Auth::userCan($user, 'content.create')) {
        $id = (int) ($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("SELECT * FROM pages WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if ($row) {
            $newSlug = $row['slug'] . '-copy-' . random_int(100, 999);
            $ins = $pdo->prepare(
                "INSERT INTO pages (slug, route_path, locale, page_type, title, summary, status, seo_title, seo_description, schema_type, created_by, updated_by)
                 VALUES (:s, :rp, :loc, :pt, :t, :sum, 'draft', :st, :sd, :sch, :uid1, :uid2)"
            );
            $ins->execute([
                ':s' => $newSlug, ':rp' => '/' . $newSlug, ':loc' => $row['locale'], ':pt' => $row['page_type'],
                ':t' => $row['title'] . ' (Copy)', ':sum' => $row['summary'], ':st' => $row['seo_title'],
                ':sd' => $row['seo_description'], ':sch' => $row['schema_type'], ':uid1' => (int) $user['id'], ':uid2' => (int) $user['id'],
            ]);
            admin_flash("Duplicated as draft '{$newSlug}'.");
        }
    } elseif ($act === 'add_section' && Auth::userCan($user, 'content.edit')) {
        $pageId = (int) ($_POST['page_id'] ?? 0);
        $secKey = strtolower(trim((string) ($_POST['section_key'] ?? '')));
        $bType = (string) ($_POST['block_type'] ?? 'content');
        $heading = trim((string) ($_POST['heading'] ?? ''));
        $body = trim((string) ($_POST['body'] ?? ''));
        if ($pageId > 0 && Validator::slug($secKey) && in_array($bType, $blockTypes, true)) {
            $maxSort = (int) $pdo->query("SELECT COALESCE(MAX(sort_order),0) FROM page_sections WHERE page_id = {$pageId}")->fetchColumn();
            try {
                $ins = $pdo->prepare(
                    "INSERT INTO page_sections (page_id, section_key, block_type, heading, content_json, sort_order, status, created_by, updated_by)
                     VALUES (:pid, :k, :bt, :h, :cj, :so, 'draft', :uid1, :uid2)"
                );
                $ins->execute([
                    ':pid' => $pageId, ':k' => $secKey, ':bt' => $bType, ':h' => $heading,
                    ':cj' => json_encode(['body' => $body], JSON_UNESCAPED_UNICODE),
                    ':so' => $maxSort + 1, ':uid1' => (int) $user['id'], ':uid2' => (int) $user['id'],
                ]);
                admin_flash('Section block added.');
            } catch (PDOException $e) {
                admin_flash('Section key must be unique per page.', 'error');
            }
        }
    } elseif ($act === 'reorder_section' && Auth::userCan($user, 'content.edit')) {
        $secId = (int) ($_POST['section_id'] ?? 0);
        $newOrder = max(0, (int) ($_POST['sort_order'] ?? 0));
        $upd = $pdo->prepare("UPDATE page_sections SET sort_order = :so, updated_by = :uid WHERE id = :id");
        $upd->execute([':so' => $newOrder, ':uid' => (int) $user['id'], ':id' => $secId]);
        admin_flash('Section order updated.');
    } elseif ($act === 'update_section' && Auth::userCan($user, 'content.edit')) {
        $secId = (int) ($_POST['section_id'] ?? 0);
        $heading = trim((string) ($_POST['heading'] ?? ''));
        $body = trim((string) ($_POST['body'] ?? ''));
        if ($secId > 0) {
            $cur = $pdo->prepare("SELECT content_json FROM page_sections WHERE id = :id LIMIT 1");
            $cur->execute([':id' => $secId]);
            $cj = json_decode((string) $cur->fetchColumn(), true) ?: [];
            $cj['body'] = $body;
            $upd = $pdo->prepare("UPDATE page_sections SET heading = :h, content_json = :cj, updated_by = :uid WHERE id = :id");
            $upd->execute([':h' => $heading, ':cj' => json_encode($cj, JSON_UNESCAPED_UNICODE), ':uid' => (int) $user['id'], ':id' => $secId]);
            AuditLog::record($pdo, (int) $user['id'], $user['email'], 'section.update', 'page_sections', (string) $secId, "Updated section '{$heading}'");
            admin_flash('Section updated in MySQL.');
        }
    } elseif ($act === 'delete_section' && Auth::userCan($user, 'content.edit')) {
        $secId = (int) ($_POST['section_id'] ?? 0);
        if ($secId > 0) {
            $del = $pdo->prepare("DELETE FROM page_sections WHERE id = :id");
            $del->execute([':id' => $secId]);
            AuditLog::record($pdo, (int) $user['id'], $user['email'], 'section.delete', 'page_sections', (string) $secId, "Deleted section #{$secId}");
            admin_flash('Section deleted from MySQL.');
        }
    } elseif ($act === 'delete_page' && (Auth::userCan($user, '*') || Auth::userCan($user, 'content.archive'))) {
        $delId = (int) ($_POST['id'] ?? 0);
        if ($delId > 0) {
            try {
                $del = $pdo->prepare("DELETE FROM pages WHERE id = :id");
                $del->execute([':id' => $delId]);
                AuditLog::record($pdo, (int) $user['id'], $user['email'], 'page.delete', 'pages', (string) $delId, "Deleted page #{$delId}");
                admin_flash('Page deleted from MySQL.');
            } catch (PDOException $e) {
                admin_flash('Cannot delete page referenced by other records.', 'error');
            }
        }
        header('Location: ' . admin_url('pages'));
        exit;
    } elseif ($act === 'restore_revision' && Auth::userCan($user, '*')) {
        $revId = (int) ($_POST['revision_id'] ?? 0);
        $stmt = $pdo->prepare("SELECT * FROM content_revisions WHERE id = :id AND entity_type = 'pages'");
        $stmt->execute([':id' => $revId]);
        $rev = $stmt->fetch();
        if ($rev) {
            $p = json_decode((string) $rev['payload_json'], true);
            if (is_array($p)) {
                $upd = $pdo->prepare("UPDATE pages SET title=:t, summary=:s, seo_title=:st, seo_description=:sd, updated_by=:uid WHERE id=:id");
                $upd->execute([
                    ':t' => $p['title'] ?? '', ':s' => $p['summary'] ?? '', ':st' => $p['seo_title'] ?? '',
                    ':sd' => $p['seo_description'] ?? '', ':uid' => (int) $user['id'], ':id' => (int) $rev['entity_id'],
                ]);
                AuditLog::record($pdo, (int) $user['id'], $user['email'], 'page.restore', 'pages', (string) $rev['entity_id'], "Restored revision v{$rev['version_no']}");
                admin_flash("Restored revision v{$rev['version_no']}.");
            }
        }
    }
    header('Location: ' . admin_url('pages' . (!empty($_POST['redirect_id']) ? '?edit=' . (int) $_POST['redirect_id'] : '')));
    exit;
}

$editId = (int) ($_GET['edit'] ?? 0);
$editPage = null;
$sections = [];
$revisions = [];
if ($editId > 0) {
    $st = $pdo->prepare("SELECT * FROM pages WHERE id = :id");
    $st->execute([':id' => $editId]);
    $editPage = $st->fetch() ?: null;
    if ($editPage) {
        $sections = $pdo->prepare("SELECT * FROM page_sections WHERE page_id = :pid ORDER BY sort_order ASC, id ASC");
        $sections->execute([':pid' => $editId]);
        $sections = $sections->fetchAll();

        $revisions = $pdo->prepare("SELECT id, version_no, status_snapshot, change_note, created_at FROM content_revisions WHERE entity_type='pages' AND entity_id=:pid ORDER BY version_no DESC LIMIT 10");
        $revisions->execute([':pid' => $editId]);
        $revisions = $revisions->fetchAll();
    }
}

$searchQ = trim((string) ($_GET['q'] ?? ''));
if ($searchQ !== '') {
    $ps = $pdo->prepare("SELECT id, title, slug, route_path, locale, page_type, status, updated_at FROM pages WHERE title LIKE :q OR route_path LIKE :q ORDER BY sort_order ASC, id ASC LIMIT 100");
    $ps->execute([':q' => "%{$searchQ}%"]);
    $pagesList = $ps->fetchAll();
} else {
    $pagesList = $pdo->query("SELECT id, title, slug, route_path, locale, page_type, status, updated_at FROM pages ORDER BY sort_order ASC, id ASC LIMIT 100")->fetchAll();
}

admin_render_layout('Pages & Section Blocks', 'pages', $user, function () use ($pagesList, $editPage, $sections, $revisions, $blockTypes, $user, $searchQ): void {
    ?>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
      <div class="lg:col-span-5 adm-card p-5 space-y-3">
        <div class="flex items-center justify-between">
          <h2 class="font-display font-bold text-sm">All Pages (<?= count($pagesList) ?>)</h2>
          <a href="<?= h(admin_url('pages')) ?>" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-[#F59E0B] hover:bg-[#D97706] text-slate-950 text-[11px] font-bold transition"><?= admin_icon('plus') ?> New Page</a>
        </div>
        <form method="GET" action="<?= h(admin_url('pages')) ?>" class="flex gap-2 text-xs">
          <input name="q" value="<?= h($searchQ) ?>" placeholder="Search 70 pages..." class="flex-1 px-3 py-1.5 rounded-lg border border-slate-300">
          <button class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#0F172A] text-white font-semibold"><?= admin_icon('search') ?> Search</button>
        </form>
        <div class="space-y-2 max-h-[65vh] overflow-y-auto text-xs pr-1">
          <?php if (empty($pagesList)): ?>
            <p class="text-slate-500 py-4 text-center">No CMS pages match.</p>
          <?php else: foreach ($pagesList as $pg): ?>
            <div class="p-3 rounded-lg border <?= ($editPage && (int)$editPage['id']===(int)$pg['id']) ? 'border-[#F59E0B] bg-amber-50/50' : 'border-slate-200 bg-[#F1F5F9]' ?>">
              <div class="flex items-center justify-between gap-2">
                <a href="<?= h(admin_url('pages?edit=' . (int)$pg['id'])) ?>" class="font-semibold text-slate-900 hover:text-amber-700 truncate"><?= h($pg['title']) ?></a>
                <span class="px-2 py-0.5 rounded text-[10px] font-semibold uppercase bg-white border border-slate-300 shrink-0"><?= h($pg['status']) ?></span>
              </div>
              <div class="text-[11px] text-slate-500 mt-1 truncate"><?= h($pg['route_path']) ?> · <?= h(strtoupper($pg['locale'])) ?></div>
              <div class="mt-2 pt-2 border-t border-slate-200/80 flex items-center gap-2 text-[11px]">
                <a href="<?= h(admin_url('pages?edit=' . (int)$pg['id'])) ?>" class="inline-flex items-center gap-1 px-2 py-1 rounded bg-amber-100 text-amber-900 hover:bg-amber-200 font-semibold transition"><?= admin_icon('edit', 'w-3 h-3') ?> Edit</a>
                <a href="<?= h(rtrim(BASE_URL, '/') . ($pg['route_path'] === '/' ? '/' : $pg['route_path'])) ?>" target="_blank" class="inline-flex items-center gap-1 px-2 py-1 rounded bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 font-medium transition"><?= admin_icon('eye', 'w-3 h-3') ?> View</a>
                <?php if (Auth::userCan($user, '*') || Auth::userCan($user, 'content.archive')): ?>
                  <form method="POST" class="inline ml-auto" onsubmit="return confirm('Delete this page and its sections from MySQL?');">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete_page">
                    <input type="hidden" name="id" value="<?= (int)$pg['id'] ?>">
                    <button type="submit" class="inline-flex items-center gap-1 px-2 py-1 rounded bg-red-50 text-red-700 border border-red-200 hover:bg-red-100 font-semibold transition"><?= admin_icon('trash', 'w-3 h-3') ?> Delete</button>
                  </form>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; endif; ?>
        </div>
      </div>

      <div class="lg:col-span-7 space-y-6">
        <div class="bg-white border border-slate-200 rounded-xl p-5">
          <h2 class="font-display font-bold text-sm mb-4"><?= $editPage ? 'Edit Page: ' . h($editPage['title']) : 'Create New Draft Page' ?></h2>
          <form method="POST" class="space-y-3 text-xs">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save_page">
            <input type="hidden" name="id" value="<?= $editPage ? (int)$editPage['id'] : 0 ?>">
            <input type="hidden" name="redirect_id" value="<?= $editPage ? (int)$editPage['id'] : 0 ?>">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div><label class="font-semibold block mb-1">Title *</label><input name="title" required value="<?= h($editPage['title'] ?? '') ?>" class="w-full px-3 py-2 rounded border border-slate-300"></div>
              <div><label class="font-semibold block mb-1">Slug *</label><input name="slug" required value="<?= h($editPage['slug'] ?? '') ?>" placeholder="solar-energy" class="w-full px-3 py-2 rounded border border-slate-300"></div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
              <div><label class="font-semibold block mb-1">Route Path</label><input name="route_path" value="<?= h($editPage['route_path'] ?? '') ?>" placeholder="/business/solar-energy" class="w-full px-3 py-2 rounded border border-slate-300"></div>
              <div><label class="font-semibold block mb-1">Locale</label><select name="locale" class="w-full px-3 py-2 rounded border border-slate-300 bg-white"><option value="en" <?= ($editPage['locale']??'en')==='en'?'selected':'' ?>>EN</option><option value="hi" <?= ($editPage['locale']??'')==='hi'?'selected':'' ?>>HI</option></select></div>
              <div><label class="font-semibold block mb-1">Page Type</label><select name="page_type" class="w-full px-3 py-2 rounded border border-slate-300 bg-white">
                <?php foreach (['core','about','vertical','service','model','technology','portfolio','government','investor','global','partner','career','news','resource','contact','legal'] as $pt): ?>
                  <option value="<?= $pt ?>" <?= ($editPage['page_type']??'core')===$pt?'selected':'' ?>><?= $pt ?></option>
                <?php endforeach; ?>
              </select></div>
            </div>
            <div><label class="font-semibold block mb-1">Summary</label><textarea name="summary" rows="2" class="w-full px-3 py-2 rounded border border-slate-300"><?= h($editPage['summary'] ?? '') ?></textarea></div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div><label class="font-semibold block mb-1">SEO Title</label><input name="seo_title" value="<?= h($editPage['seo_title'] ?? '') ?>" class="w-full px-3 py-2 rounded border border-slate-300"></div>
              <div><label class="font-semibold block mb-1">Schema Type</label><input name="schema_type" value="<?= h($editPage['schema_type'] ?? 'WebPage') ?>" class="w-full px-3 py-2 rounded border border-slate-300"></div>
            </div>
            <div><label class="font-semibold block mb-1">Meta Description</label><textarea name="seo_description" rows="2" class="w-full px-3 py-2 rounded border border-slate-300"><?= h($editPage['seo_description'] ?? '') ?></textarea></div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div><label class="font-semibold block mb-1">Canonical URL</label><input name="canonical_url" value="<?= h($editPage['canonical_url'] ?? '') ?>" class="w-full px-3 py-2 rounded border border-slate-300"></div>
              <div><label class="font-semibold block mb-1">Schedule Publish At</label><input name="publish_at" type="datetime-local" value="<?= h(isset($editPage['publish_at']) ? str_replace(' ', 'T', substr((string)$editPage['publish_at'], 0, 16)) : '') ?>" class="w-full px-3 py-2 rounded border border-slate-300"></div>
            </div>
            <button type="submit" class="px-5 py-2 rounded bg-[#0F172A] text-white font-semibold">Save Page</button>
          </form>

          <?php if ($editPage): ?>
            <div class="mt-5 pt-4 border-t border-slate-200 flex flex-wrap gap-2 text-xs">
              <?php foreach (['in_review' => 'Submit Review', 'approved' => 'Approve', 'published' => 'Publish', 'archived' => 'Archive', 'draft' => 'Return to Draft'] as $st => $lbl): ?>
                <form method="POST">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="transition_status">
                  <input type="hidden" name="id" value="<?= (int)$editPage['id'] ?>">
                  <input type="hidden" name="redirect_id" value="<?= (int)$editPage['id'] ?>">
                  <input type="hidden" name="to_status" value="<?= $st ?>">
                  <button type="submit" class="px-3 py-1.5 rounded border border-slate-300 hover:border-[#F59E0B] font-medium bg-white"><?= $lbl ?></button>
                </form>
              <?php endforeach; ?>
              <form method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="duplicate_page">
                <input type="hidden" name="id" value="<?= (int)$editPage['id'] ?>">
                <button type="submit" class="px-3 py-1.5 rounded border border-sky-300 text-sky-800 bg-sky-50 font-medium">Duplicate</button>
              </form>
              <?php if (Auth::userCan($user, '*') || Auth::userCan($user, 'content.archive')): ?>
                <form method="POST" onsubmit="return confirm('Delete this page and all its sections permanently from MySQL?');">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="delete_page">
                  <input type="hidden" name="id" value="<?= (int)$editPage['id'] ?>">
                  <button type="submit" class="px-3 py-1.5 rounded border border-red-300 text-red-700 bg-red-50 font-semibold">Delete Page</button>
                </form>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>

        <?php if ($editPage): ?>
          <div class="bg-white border border-slate-200 rounded-xl p-5 space-y-4">
            <h3 class="font-display font-bold text-sm">Structured Page Sections (<?= count($sections) ?>)</h3>
            <?php foreach ($sections as $sec):
              $secPayload = json_decode((string) ($sec['content_json'] ?? '{}'), true) ?: [];
              $secBody = (string) ($secPayload['body'] ?? '');
              ?>
              <div class="p-3.5 rounded-lg bg-[#F1F5F9] border border-slate-200 space-y-2 text-xs">
                <div class="flex flex-wrap items-center justify-between gap-2">
                  <div><strong class="text-slate-900"><?= h($sec['block_type']) ?></strong> · <span class="font-mono text-slate-500"><?= h($sec['section_key']) ?></span></div>
                  <div class="flex items-center gap-2">
                    <form method="POST" class="flex items-center gap-1">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="reorder_section">
                      <input type="hidden" name="section_id" value="<?= (int)$sec['id'] ?>">
                      <input type="hidden" name="redirect_id" value="<?= (int)$editPage['id'] ?>">
                      <input name="sort_order" type="number" value="<?= (int)$sec['sort_order'] ?>" class="w-14 px-2 py-1 rounded border border-slate-300 bg-white">
                      <button class="px-2 py-1 rounded bg-white border border-slate-300 font-medium">Order</button>
                    </form>
                    <form method="POST" onsubmit="return confirm('Delete this section?');">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="delete_section">
                      <input type="hidden" name="section_id" value="<?= (int)$sec['id'] ?>">
                      <input type="hidden" name="redirect_id" value="<?= (int)$editPage['id'] ?>">
                      <button class="px-2 py-1 rounded bg-red-50 text-red-600 border border-red-200 font-semibold">Delete</button>
                    </form>
                  </div>
                </div>
                <form method="POST" class="space-y-2">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="update_section">
                  <input type="hidden" name="section_id" value="<?= (int)$sec['id'] ?>">
                  <input type="hidden" name="redirect_id" value="<?= (int)$editPage['id'] ?>">
                  <input name="heading" value="<?= h((string)$sec['heading']) ?>" class="w-full px-2.5 py-1.5 rounded border border-slate-300 bg-white font-semibold">
                  <textarea name="body" rows="2" class="w-full px-2.5 py-1.5 rounded border border-slate-300 bg-white"><?= h($secBody) ?></textarea>
                  <button type="submit" class="px-3 py-1 rounded bg-[#0F172A] text-white font-semibold">Update Section</button>
                </form>
              </div>
            <?php endforeach; ?>
            <form method="POST" class="pt-3 border-t border-slate-200 space-y-2 text-xs">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="add_section">
              <input type="hidden" name="page_id" value="<?= (int)$editPage['id'] ?>">
              <input type="hidden" name="redirect_id" value="<?= (int)$editPage['id'] ?>">
              <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                <input name="section_key" required placeholder="section-key" class="px-2.5 py-1.5 rounded border border-slate-300">
                <select name="block_type" class="px-2.5 py-1.5 rounded border border-slate-300 bg-white">
                  <?php foreach ($blockTypes as $bt): ?><option value="<?= $bt ?>"><?= $bt ?></option><?php endforeach; ?>
                </select>
                <input name="heading" placeholder="Heading" class="px-2.5 py-1.5 rounded border border-slate-300">
              </div>
              <textarea name="body" rows="2" placeholder="Section content / JSON note" class="w-full px-2.5 py-1.5 rounded border border-slate-300"></textarea>
              <button type="submit" class="px-4 py-1.5 rounded bg-[#F59E0B] text-slate-950 font-semibold">+ Add Section Block</button>
            </form>
          </div>

          <div class="bg-white border border-slate-200 rounded-xl p-5">
            <h3 class="font-display font-bold text-sm mb-3">Revision History</h3>
            <?php if (empty($revisions)): ?>
              <p class="text-xs text-slate-500">No revisions saved yet.</p>
            <?php else: foreach ($revisions as $rev): ?>
              <div class="py-2 border-b border-slate-100 flex items-center justify-between text-xs">
                <div><strong>v<?= (int)$rev['version_no'] ?></strong> (<?= h($rev['status_snapshot']) ?>) — <?= h((string)$rev['change_note']) ?> · <span class="text-slate-400"><?= h($rev['created_at']) ?></span></div>
                <?php if (Auth::userCan($user, '*')): ?>
                  <form method="POST"><?= csrf_field() ?><input type="hidden" name="action" value="restore_revision"><input type="hidden" name="revision_id" value="<?= (int)$rev['id'] ?>"><input type="hidden" name="redirect_id" value="<?= (int)$editPage['id'] ?>"><button class="text-amber-700 font-semibold">Restore</button></form>
                <?php endif; ?>
              </div>
            <?php endforeach; endif; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
    <?php
});
