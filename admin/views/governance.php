<?php
declare(strict_types=1);

use Argal\AuditLog;
use Argal\Auth;

if ($adminRoute === 'translations') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
        $key = trim((string) ($_POST['key'] ?? ''));
        $group = trim((string) ($_POST['group'] ?? 'ui'));
        $enVal = trim((string) ($_POST['en_value'] ?? ''));
        $hiVal = trim((string) ($_POST['hi_value'] ?? ''));
        if ($key !== '') {
            $up = $pdo->prepare(
                "INSERT INTO translations (locale, translation_group, translation_key, translation_value, updated_by)
                 VALUES (:loc, :g, :k, :v, :uid)
                 ON DUPLICATE KEY UPDATE translation_value = VALUES(translation_value), updated_by = VALUES(updated_by)"
            );
            $up->execute([':loc' => 'en', ':g' => $group, ':k' => $key, ':v' => $enVal, ':uid' => (int) $user['id']]);
            if ($hiVal !== '') {
                $up->execute([':loc' => 'hi', ':g' => $group, ':k' => $key, ':v' => $hiVal, ':uid' => (int) $user['id']]);
            }
            admin_flash("Translation key '{$key}' saved.");
        }
        header('Location: ' . admin_url('translations'));
        exit;
    }

    $rows = $pdo->query("SELECT translation_group, translation_key, locale, translation_value FROM translations ORDER BY translation_key")->fetchAll();
    $map = [];
    foreach ($rows as $r) {
        $map[$r['translation_key']]['group'] = $r['translation_group'];
        $map[$r['translation_key']][$r['locale']] = $r['translation_value'];
    }
    admin_render_layout('Translations (EN / HI)', 'translations', $user, function () use ($map): void {
        ?>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
          <div class="lg:col-span-5 bg-white border border-slate-200 rounded-xl p-5">
            <h2 class="font-display font-bold text-sm mb-3">Add / Update Translation Key</h2>
            <form method="POST" class="space-y-3 text-xs">
              <?= csrf_field() ?>
              <input name="group" value="ui" placeholder="Group (ui, nav, seo)" class="w-full px-3 py-2 rounded border border-slate-300">
              <input name="key" required placeholder="translation_key" class="w-full px-3 py-2 rounded border border-slate-300">
              <textarea name="en_value" required rows="2" placeholder="English text" class="w-full px-3 py-2 rounded border border-slate-300"></textarea>
              <textarea name="hi_value" rows="2" placeholder="हिन्दी अनुवाद (leave blank to flag missing)" class="w-full px-3 py-2 rounded border border-slate-300"></textarea>
              <button class="w-full py-2 rounded bg-[#F59E0B] text-slate-950 font-semibold">Save Translation</button>
            </form>
          </div>
          <div class="lg:col-span-7 bg-white border border-slate-200 rounded-xl p-5 space-y-2 text-xs">
            <h2 class="font-display font-bold text-sm mb-2">Translation Coverage (<?= count($map) ?> keys)</h2>
            <?php if (empty($map)): ?>
              <p class="text-slate-500 py-4 text-center">No database translation overrides yet. Add keys on the left.</p>
            <?php else: foreach ($map as $k => $v): ?>
              <div class="p-3 rounded bg-[#F1F5F9] border border-slate-200 flex justify-between gap-3">
                <div>
                  <div class="font-mono font-semibold text-slate-900"><?= h($k) ?></div>
                  <div class="text-slate-600 mt-0.5">EN: <?= h((string)($v['en'] ?? '')) ?></div>
                  <div class="text-slate-600">HI: <?= h((string)($v['hi'] ?? '—')) ?></div>
                </div>
                <?php if (empty($v['hi'])): ?>
                  <span class="self-start px-2 py-0.5 rounded bg-amber-100 text-amber-900 text-[10px] font-bold">MISSING HI</span>
                <?php else: ?>
                  <span class="self-start px-2 py-0.5 rounded bg-emerald-100 text-emerald-900 text-[10px] font-bold">COMPLETE</span>
                <?php endif; ?>
              </div>
            <?php endforeach; endif; ?>
          </div>
        </div>
        <?php
    });
    return;
}

if ($adminRoute === 'seo') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
        $act = (string) ($_POST['action'] ?? '');
        if ($act === 'delete_redirect') {
            $delId = (int) ($_POST['id'] ?? 0);
            $pdo->prepare("DELETE FROM seo_redirects WHERE id = :id")->execute([':id' => $delId]);
            admin_flash('Redirect deleted.');
            header('Location: ' . admin_url('seo'));
            exit;
        }
        $src = '/' . ltrim(trim((string) ($_POST['source_path'] ?? '')), '/');
        $tgt = trim((string) ($_POST['target_url'] ?? ''));
        $code = in_array((int) ($_POST['http_code'] ?? 301), [301, 302], true) ? (int) $_POST['http_code'] : 301;
        if ($src !== '/' && $tgt !== '') {
            try {
                $ins = $pdo->prepare("INSERT INTO seo_redirects (source_path, target_url, http_code, created_by) VALUES (:s, :t, :c, :uid)");
                $ins->execute([':s' => $src, ':t' => $tgt, ':c' => $code, ':uid' => (int) $user['id']]);
                admin_flash('Redirect added.');
            } catch (PDOException $e) {
                admin_flash('Source path already has a redirect.', 'error');
            }
        }
        header('Location: ' . admin_url('seo'));
        exit;
    }
    $redirects = $pdo->query("SELECT * FROM seo_redirects ORDER BY id DESC LIMIT 100")->fetchAll();
    admin_render_layout('SEO & Redirects', 'seo', $user, function () use ($redirects): void {
        ?>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
          <div class="lg:col-span-5 bg-white border border-slate-200 rounded-xl p-5">
            <h2 class="font-display font-bold text-sm mb-3">Add Redirect Rule</h2>
            <form method="POST" class="space-y-3 text-xs">
              <?= csrf_field() ?>
              <input name="source_path" required placeholder="/old-slug" class="w-full px-3 py-2 rounded border border-slate-300">
              <input name="target_url" required placeholder="/new-slug" class="w-full px-3 py-2 rounded border border-slate-300">
              <select name="http_code" class="w-full px-3 py-2 rounded border border-slate-300 bg-white"><option value="301">301 Permanent</option><option value="302">302 Temporary</option></select>
              <button class="w-full py-2 rounded bg-[#F59E0B] text-slate-950 font-semibold">Add Redirect</button>
            </form>
          </div>
          <div class="lg:col-span-7 bg-white border border-slate-200 rounded-xl p-5 space-y-2 text-xs">
            <h2 class="font-display font-bold text-sm mb-2">Active Redirects (<?= count($redirects) ?>)</h2>
            <?php foreach ($redirects as $r): ?>
              <div class="p-3 rounded bg-[#F1F5F9] flex justify-between items-center gap-2">
                <span><strong><?= h($r['source_path']) ?></strong> → <?= h($r['target_url']) ?> <span class="font-mono text-slate-500">(<?= (int)$r['http_code'] ?>)</span></span>
                <form method="POST"><?= csrf_field() ?><input type="hidden" name="action" value="delete_redirect"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><button class="text-red-600 font-semibold hover:underline">Delete</button></form>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php
    });
    return;
}

if ($adminRoute === 'settings') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
        $upd = $pdo->prepare("UPDATE site_settings SET setting_value = :v, updated_by = :uid WHERE setting_key = :k");
        foreach (($_POST['settings'] ?? []) as $k => $v) {
            $upd->execute([':v' => trim((string) $v), ':uid' => (int) $user['id'], ':k' => (string) $k]);
        }
        AuditLog::record($pdo, (int) $user['id'], $user['email'], 'settings.update', 'site_settings', null, 'Updated site settings');
        admin_flash('Site settings saved.');
        header('Location: ' . admin_url('settings'));
        exit;
    }
    $settings = $pdo->query("SELECT * FROM site_settings ORDER BY setting_group, setting_key")->fetchAll();
    admin_render_layout('Site Settings & Integrations', 'settings', $user, function () use ($settings): void {
        ?>
        <div class="bg-white border border-slate-200 rounded-xl p-6 max-w-3xl">
          <form method="POST" class="space-y-4 text-xs">
            <?= csrf_field() ?>
            <?php foreach ($settings as $s): ?>
              <div>
                <label class="block font-semibold text-slate-700 mb-1"><?= h($s['setting_key']) ?> <span class="text-slate-400 font-normal">(<?= h($s['setting_group']) ?>)</span></label>
                <input name="settings[<?= h($s['setting_key']) ?>]" value="<?= h((string) $s['setting_value']) ?>" class="w-full px-3 py-2 rounded border border-slate-300">
              </div>
            <?php endforeach; ?>
            <button class="px-6 py-2.5 rounded bg-[#0F172A] text-white font-semibold">Save Settings</button>
          </form>
        </div>
        <?php
    });
    return;
}

if ($adminRoute === 'users-roles') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $name = trim((string) ($_POST['full_name'] ?? ''));
        $roleId = (int) ($_POST['role_id'] ?? 0);
        $pass = (string) ($_POST['password'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $name === '' || strlen($pass) < 12) {
            admin_flash('Valid email, name, and password (min 12 chars) are required.', 'error');
        } else {
            try {
                $ins = $pdo->prepare("INSERT INTO users (role_id, email, full_name, password_hash, status, created_by) VALUES (:r, :e, :n, :h, 'active', :uid)");
                $ins->execute([':r' => $roleId, ':e' => $email, ':n' => $name, ':h' => password_hash($pass, PASSWORD_BCRYPT), ':uid' => (int) $user['id']]);
                AuditLog::record($pdo, (int) $user['id'], $user['email'], 'user.create', 'users', (string) $pdo->lastInsertId(), "Created user {$email}");
                admin_flash("User '{$email}' created.");
            } catch (PDOException $e) {
                admin_flash('Email already exists.', 'error');
            }
        }
        header('Location: ' . admin_url('users-roles'));
        exit;
    }
    $users = $pdo->query("SELECT u.id, u.email, u.full_name, u.status, u.last_login_at, r.name AS role_name FROM users u JOIN roles r ON r.id = u.role_id ORDER BY u.id DESC")->fetchAll();
    $roles = $pdo->query("SELECT id, slug, name, description FROM roles ORDER BY id")->fetchAll();
    admin_render_layout('Users & RBAC Roles', 'users-roles', $user, function () use ($users, $roles): void {
        ?>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
          <div class="lg:col-span-7 space-y-6">
            <div class="bg-white border border-slate-200 rounded-xl p-5">
              <h2 class="font-display font-bold text-sm mb-3">Users (<?= count($users) ?>)</h2>
              <div class="space-y-2 text-xs">
                <?php foreach ($users as $u): ?>
                  <div class="p-3 rounded bg-[#F1F5F9] flex justify-between"><div><strong><?= h($u['full_name']) ?></strong> · <?= h($u['email']) ?></div><span class="px-2 py-0.5 rounded bg-white border border-slate-300 font-medium"><?= h($u['role_name']) ?></span></div>
                <?php endforeach; ?>
              </div>
            </div>
            <div class="bg-white border border-slate-200 rounded-xl p-5">
              <h2 class="font-display font-bold text-sm mb-3">System Roles (<?= count($roles) ?>)</h2>
              <div class="space-y-2 text-xs">
                <?php foreach ($roles as $r): ?>
                  <div class="p-2.5 rounded bg-[#F1F5F9]"><strong><?= h($r['name']) ?></strong> <span class="text-slate-400">(<?= h($r['slug']) ?>)</span> — <?= h((string)$r['description']) ?></div>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
          <div class="lg:col-span-5 bg-white border border-slate-200 rounded-xl p-5 self-start">
            <h2 class="font-display font-bold text-sm mb-3">Create Admin User</h2>
            <form method="POST" class="space-y-3 text-xs">
              <?= csrf_field() ?>
              <input name="full_name" required placeholder="Full Name" class="w-full px-3 py-2 rounded border border-slate-300">
              <input name="email" type="email" required placeholder="Official Email" class="w-full px-3 py-2 rounded border border-slate-300">
              <select name="role_id" class="w-full px-3 py-2 rounded border border-slate-300 bg-white">
                <?php foreach ($roles as $r): ?><option value="<?= (int)$r['id'] ?>"><?= h($r['name']) ?></option><?php endforeach; ?>
              </select>
              <input name="password" type="password" required minlength="12" placeholder="Strong Password (12+ chars)" class="w-full px-3 py-2 rounded border border-slate-300">
              <button class="w-full py-2 rounded bg-[#0F172A] text-white font-semibold">Create User</button>
            </form>
          </div>
        </div>
        <?php
    });
    return;
}

if ($adminRoute === 'audit-logs') {
    $logs = $pdo->query("SELECT * FROM audit_logs ORDER BY id DESC LIMIT 150")->fetchAll();
    admin_render_layout('Audit Logs', 'audit-logs', $user, function () use ($logs): void {
        ?>
        <div class="bg-white border border-slate-200 rounded-xl p-5 overflow-x-auto">
          <table class="w-full text-xs text-left">
            <thead>
              <tr class="border-b border-slate-200 text-slate-500 text-[10px] uppercase">
                <th class="py-2 pr-3">Time</th><th class="py-2 pr-3">User</th><th class="py-2 pr-3">Action</th><th class="py-2 pr-3">Entity</th><th class="py-2 pr-3">Summary</th><th class="py-2">IP</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <?php foreach ($logs as $l): ?>
                <tr>
                  <td class="py-2 pr-3 whitespace-nowrap text-slate-500"><?= h($l['created_at']) ?></td>
                  <td class="py-2 pr-3"><?= h((string)($l['user_email'] ?? 'system')) ?></td>
                  <td class="py-2 pr-3 font-mono font-semibold text-slate-900"><?= h($l['action']) ?></td>
                  <td class="py-2 pr-3"><?= h($l['entity_type']) ?> <?= $l['entity_id'] ? '#'.h($l['entity_id']) : '' ?></td>
                  <td class="py-2 pr-3"><?= h((string)($l['summary'] ?? '')) ?></td>
                  <td class="py-2 text-slate-400"><?= h((string)($l['ip_address'] ?? '')) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php
    });
}
