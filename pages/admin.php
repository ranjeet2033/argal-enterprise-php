<?php
// Handle Admin Auth & CMS Mutations
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $action = $_POST['action'] ?? '';
    if ($action === 'login') {
        $email = trim((string)($_POST['email'] ?? ''));
        $pass = (string)($_POST['password'] ?? '');
        $ok = ($email === ADMIN_EMAIL) && (ADMIN_PASSWORD_HASH !== '' ? password_verify($pass, ADMIN_PASSWORD_HASH) : ($pass === 'argal-setup-change-me'));
        if ($ok) { $_SESSION['is_admin'] = true; }
        else { $loginErr = 'Invalid credentials. Configure ADMIN_PASSWORD_HASH in .env for production.'; }
    } elseif ($action === 'logout') {
        unset($_SESSION['is_admin']);
    } elseif (!empty($_SESSION['is_admin']) && $action === 'add_project') {
        array_unshift($cms['projects'], [
            'id' => 'proj-' . time(),
            'name' => trim((string)$_POST['name']),
            'category' => trim((string)$_POST['category']),
            'status' => trim((string)$_POST['status']),
            'location' => trim((string)$_POST['location']),
            'country' => 'India',
            'capacity' => trim((string)$_POST['capacity']),
            'description' => trim((string)$_POST['description']),
            'scope' => 'CMS-managed scope.',
            'technical' => 'CMS-managed technical specs.',
            'image' => 'assets/images/campus.jpg',
        ]);
        save_cms($cms);
    } elseif (!empty($_SESSION['is_admin']) && $action === 'delete_project') {
        $delId = (string)($_POST['project_id'] ?? '');
        $cms['projects'] = array_values(array_filter($cms['projects'], fn($p) => $p['id'] !== $delId));
        save_cms($cms);
    }
}
?>
<section class="bg-[#F3F6F8] py-14">
  <div class="max-w-5xl mx-auto px-4 sm:px-6">
    <?php if (empty($_SESSION['is_admin'])): ?>
      <div class="max-w-md mx-auto bg-white border border-slate-200 rounded-xl p-8">
        <h1 class="font-display font-bold text-2xl text-slate-900">Argal PHP Admin CMS</h1>
        <?php if (!empty($loginErr)): ?><p class="mt-2 text-xs text-red-600"><?= h($loginErr) ?></p><?php endif; ?>
        <form method="POST" class="mt-5 space-y-4 text-sm">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="login">
          <input name="email" type="email" value="<?= h(ADMIN_EMAIL) ?>" required class="w-full px-3 py-2 rounded border border-slate-300">
          <input name="password" type="password" placeholder="Admin Password" required class="w-full px-3 py-2 rounded border border-slate-300">
          <button type="submit" class="w-full py-2.5 rounded bg-[#071321] text-white font-semibold">Sign In</button>
        </form>
      </div>
    <?php else: ?>
      <div class="flex justify-between items-center mb-6">
        <h1 class="font-display font-bold text-2xl text-slate-900">Admin CMS Dashboard</h1>
        <form method="POST"><?= csrf_field() ?><input type="hidden" name="action" value="logout"><button class="px-4 py-2 rounded bg-[#071321] text-white text-xs font-semibold">Sign Out</button></form>
      </div>
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white border border-slate-200 rounded-xl p-6 space-y-3">
          <h2 class="font-bold text-base">Projects (<?= count($cms['projects']) ?>)</h2>
          <?php foreach ($cms['projects'] as $p): ?>
            <div class="p-3 rounded bg-[#F3F6F8] flex justify-between items-center text-xs">
              <div><strong><?= h($p['name']) ?></strong> (<?= h($p['status']) ?>)</div>
              <form method="POST"><?= csrf_field() ?><input type="hidden" name="action" value="delete_project"><input type="hidden" name="project_id" value="<?= h($p['id']) ?>"><button class="text-red-600 font-semibold">Delete</button></form>
            </div>
          <?php endforeach; ?>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-6">
          <h2 class="font-bold text-base mb-3">Add Project</h2>
          <form method="POST" class="space-y-3 text-xs">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="add_project">
            <input name="name" required placeholder="Project Name" class="w-full px-3 py-2 rounded border border-slate-300">
            <div class="grid grid-cols-2 gap-2">
              <select name="category" class="px-3 py-2 rounded border border-slate-300 bg-white"><option>Solar</option><option>Wind</option><option>BESS</option><option>Infrastructure</option><option>International</option></select>
              <select name="status" class="px-3 py-2 rounded border border-slate-300 bg-white"><option>Proposed</option><option>Upcoming</option><option>Ongoing</option><option>Completed</option></select>
            </div>
            <input name="location" required placeholder="Location" class="w-full px-3 py-2 rounded border border-slate-300">
            <input name="capacity" required placeholder="Capacity" class="w-full px-3 py-2 rounded border border-slate-300">
            <textarea name="description" required rows="3" placeholder="Description" class="w-full px-3 py-2 rounded border border-slate-300"></textarea>
            <button type="submit" class="w-full py-2 rounded bg-[#13B98D] text-slate-950 font-semibold">Save Project</button>
          </form>
        </div>
      </div>
      <div class="mt-6 bg-white border border-slate-200 rounded-xl p-6">
        <h2 class="font-bold text-base mb-3">Submitted Enquiries &amp; Applications (<?= count($cms['enquiries']) ?>)</h2>
        <?php foreach ($cms['enquiries'] as $e): ?>
          <div class="p-3 mb-2 rounded bg-[#F3F6F8] text-xs"><strong><?= h($e['type']) ?></strong> — <?= h($e['fullName']) ?> (<?= h($e['email']) ?>): <?= h($e['message']) ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
