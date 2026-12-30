<?php
declare(strict_types=1);

use Argal\AuditLog;
use Argal\Env;
use Argal\Validator;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $act = (string) ($_POST['action'] ?? '');
    if ($act === 'upload' && !empty($_FILES['file'])) {
        $visibility = ($_POST['visibility'] ?? 'public') === 'private' ? 'private' : 'public';
        $allowedExts = $visibility === 'private' ? ['pdf', 'doc', 'docx'] : ['jpg', 'jpeg', 'png', 'webp', 'pdf', 'doc', 'docx'];
        $maxBytes = Env::int('MAX_UPLOAD_BYTES', 5242880);
        $check = Validator::validateUpload($_FILES['file'], $allowedExts, $maxBytes);
        if (!$check['ok']) {
            admin_flash($check['error'], 'error');
        } else {
            $ext = $check['ext'];
            $safeName = 'asset_' . bin2hex(random_bytes(8)) . '.' . $ext;
            $baseDir = $visibility === 'private' ? dirname(__DIR__, 2) . '/storage/private_uploads' : dirname(__DIR__, 2) . '/uploads';
            if (!is_dir($baseDir)) {
                mkdir($baseDir, 0770, true);
            }
            $dest = $baseDir . '/' . $safeName;
            if (is_uploaded_file($_FILES['file']['tmp_name']) && move_uploaded_file($_FILES['file']['tmp_name'], $dest)) {
                $relPath = ($visibility === 'private' ? 'storage/private_uploads/' : 'uploads/') . $safeName;
                $slug = 'media-' . bin2hex(random_bytes(6));
                $mime = function_exists('mime_content_type') ? (mime_content_type($dest) ?: 'application/octet-stream') : 'application/octet-stream';
                $ins = $pdo->prepare(
                    "INSERT INTO media_assets (slug, filename, original_name, storage_path, mime_type, file_size_bytes, alt_text, tags, visibility, status, verification_status, created_by, updated_by)
                     VALUES (:s, :fn, :orig, :path, :mime, :sz, :alt, :tags, :vis, 'published', 'unverified', :uid1, :uid2)"
                );
                $ins->execute([
                    ':s' => $slug, ':fn' => $safeName, ':orig' => basename((string) $_FILES['file']['name']),
                    ':path' => $relPath, ':mime' => $mime, ':sz' => (int) filesize($dest),
                    ':alt' => trim((string) ($_POST['alt_text'] ?? '')), ':tags' => trim((string) ($_POST['tags'] ?? '')),
                    ':vis' => $visibility, ':uid1' => (int) $user['id'], ':uid2' => (int) $user['id'],
                ]);
                AuditLog::record($pdo, (int) $user['id'], $user['email'], 'media.upload', 'media_assets', (string) $pdo->lastInsertId(), "Uploaded {$visibility} file {$safeName}");
                admin_flash('File uploaded securely.');
            } else {
                admin_flash('Failed to store uploaded file.', 'error');
            }
        }
    } elseif ($act === 'update_meta') {
        $id = (int) ($_POST['id'] ?? 0);
        $upd = $pdo->prepare("UPDATE media_assets SET alt_text=:alt, tags=:tags, updated_by=:uid WHERE id=:id");
        $upd->execute([':alt' => trim((string) ($_POST['alt_text'] ?? '')), ':tags' => trim((string) ($_POST['tags'] ?? '')), ':uid' => (int) $user['id'], ':id' => $id]);
        AuditLog::record($pdo, (int) $user['id'], $user['email'], 'media.update', 'media_assets', (string) $id, 'Updated media metadata');
        admin_flash('Media metadata updated in MySQL.');
    } elseif ($act === 'delete_media') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            try {
                $del = $pdo->prepare("DELETE FROM media_assets WHERE id = :id");
                $del->execute([':id' => $id]);
                AuditLog::record($pdo, (int) $user['id'], $user['email'], 'media.delete', 'media_assets', (string) $id, 'Deleted media record');
                admin_flash('Media record deleted.');
            } catch (PDOException $e) {
                admin_flash('Cannot delete media currently referenced by another record.', 'error');
            }
        }
    }
    header('Location: ' . admin_url('media'));
    exit;
}

$q = trim((string) ($_GET['q'] ?? ''));
if ($q !== '') {
    $st = $pdo->prepare("SELECT * FROM media_assets WHERE original_name LIKE :q OR alt_text LIKE :q OR tags LIKE :q ORDER BY id DESC LIMIT 100");
    $st->execute([':q' => "%{$q}%"]);
    $items = $st->fetchAll();
} else {
    $items = $pdo->query("SELECT * FROM media_assets ORDER BY id DESC LIMIT 100")->fetchAll();
}

admin_render_layout('Media Library', 'media', $user, function () use ($items, $q): void {
    ?>
    <div class="space-y-6">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-4 bg-white border border-slate-200 rounded-xl p-5">
          <h2 class="font-display font-bold text-sm mb-3">Upload Asset / Document</h2>
          <form method="POST" enctype="multipart/form-data" class="space-y-3 text-xs">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="upload">
            <div><label class="font-semibold block mb-1">File *</label><input name="file" type="file" required class="w-full text-xs"></div>
            <div><label class="font-semibold block mb-1">Storage Visibility</label><select name="visibility" class="w-full px-3 py-2 rounded border border-slate-300 bg-white"><option value="public">Public (Images / Brochures)</option><option value="private">Private (Resumes / Confidential Docs)</option></select></div>
            <div><label class="font-semibold block mb-1">Alt Text</label><input name="alt_text" placeholder="Descriptive alt text" class="w-full px-3 py-2 rounded border border-slate-300"></div>
            <div><label class="font-semibold block mb-1">Tags</label><input name="tags" placeholder="solar, hero, brochure" class="w-full px-3 py-2 rounded border border-slate-300"></div>
            <button type="submit" class="w-full py-2 rounded bg-[#F59E0B] text-slate-950 font-semibold">Upload File</button>
          </form>
        </div>

        <div class="lg:col-span-8 bg-white border border-slate-200 rounded-xl p-5 space-y-4">
          <form method="GET" class="flex gap-2 text-xs">
            <input name="q" value="<?= h($q) ?>" placeholder="Search by filename, alt text, or tags..." class="flex-1 px-3 py-2 rounded border border-slate-300">
            <button class="px-4 py-2 rounded bg-[#0F172A] text-white font-semibold">Search</button>
          </form>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
            <?php foreach ($items as $m): ?>
              <div class="p-3 rounded-lg bg-[#F1F5F9] border border-slate-200 space-y-2">
                <div class="flex items-start justify-between gap-2">
                  <div class="font-semibold text-slate-900 truncate"><?= h($m['original_name']) ?></div>
                  <span class="px-1.5 py-0.5 rounded text-[10px] font-bold uppercase <?= $m['visibility']==='private' ? 'bg-amber-100 text-amber-900' : 'bg-emerald-100 text-emerald-900' ?>"><?= h($m['visibility']) ?></span>
                </div>
                <div class="text-[11px] text-slate-500"><?= h($m['mime_type']) ?> · <?= number_format(((int)$m['file_size_bytes']) / 1024, 1) ?> KB</div>
                <?php if ($m['visibility'] === 'private'): ?>
                  <a href="<?= h(admin_url('download?id=' . (int)$m['id'])) ?>" class="inline-block text-amber-700 font-semibold hover:underline">Authenticated Download →</a>
                <?php else: ?>
                  <div class="text-[10px] text-slate-500 truncate">Path: <?= h($m['storage_path']) ?></div>
                <?php endif; ?>
                <form method="POST" class="space-y-1.5 pt-2 border-t border-slate-200">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="update_meta">
                  <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                  <input name="alt_text" value="<?= h((string)($m['alt_text'] ?? '')) ?>" placeholder="Alt text" class="w-full px-2 py-1 rounded border border-slate-300 bg-white text-[11px]">
                  <input name="tags" value="<?= h((string)($m['tags'] ?? '')) ?>" placeholder="tags, comma-separated" class="w-full px-2 py-1 rounded border border-slate-300 bg-white text-[11px]">
                  <div class="flex items-center justify-between pt-0.5">
                    <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-[#0F172A] text-white font-semibold text-[11px]"><?= admin_icon('save', 'w-3 h-3') ?> Update</button>
                  </div>
                </form>
                <form method="POST" onsubmit="return confirm('Delete this media record?');">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="delete_media">
                  <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                  <button type="submit" class="inline-flex items-center gap-1 px-2 py-1 rounded bg-red-50 text-red-700 border border-red-200 text-[11px] font-semibold"><?= admin_icon('trash', 'w-3 h-3') ?> Delete</button>
                </form>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
    <?php
});
