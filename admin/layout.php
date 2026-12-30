<?php
declare(strict_types=1);

use Argal\Auth;

function admin_url(string $path = ''): string
{
    $base = rtrim(BASE_URL, '/');
    $p = ltrim($path, '/');
    return $p === '' ? "{$base}/admin" : "{$base}/admin/{$p}";
}

function admin_flash(string $msg, string $type = 'success'): void
{
    $_SESSION['admin_flash'] = ['msg' => $msg, 'type' => $type];
}

function admin_icon(string $name, string $cls = 'w-3.5 h-3.5'): string
{
    $paths = [
        'plus'   => '<path d="M12 5v14M5 12h14"/>',
        'edit'   => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>',
        'trash'  => '<path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>',
        'eye'    => '<path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>',
        'check'  => '<path d="M20 6 9 17l-5-5"/>',
        'search' => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
        'save'   => '<path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/><path d="M17 21v-8H7v8"/><path d="M7 3v5h8"/>',
        'upload' => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m17 8-5-5-5 5"/><path d="M12 3v12"/>',
        'download'=> '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/>',
        'archive'=> '<rect x="2" y="4" width="20" height="5" rx="1"/><path d="M4 9v9a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9"/><path d="M10 13h4"/>',
    ];
    $d = $paths[$name] ?? '';
    return '<svg class="' . h($cls) . ' shrink-0" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">' . $d . '</svg>';
}

function admin_render_layout(string $title, string $activeRoute, ?array $user, callable $contentFn): void
{
    $navGroups = [
        'Workspace' => [
            ['dashboard', 'Dashboard', 'dashboard.view'],
        ],
        'Website & Content' => [
            ['pages', 'Pages & Sections (70)', 'content.read'],
            ['projects', 'Projects Portfolio', 'content.read'],
            ['tenders', 'Tenders & EOI', 'tenders.manage'],
            ['news', 'News & Press', 'news.manage'],
            ['resources', 'Resources & Docs', 'resources.manage'],
            ['media', 'Media Library', 'media.manage'],
        ],
        'Leads & Operations' => [
            ['enquiries', 'Enquiries Inbox (8)', 'enquiries.read'],
            ['vendors', 'Vendors & Contractors', 'vendors.manage'],
            ['careers', 'Careers & Jobs', 'jobs.manage'],
            ['applications', 'Job Applications', 'applications.manage'],
        ],
        'Settings & Security' => [
            ['translations', 'Translations (EN/HI)', 'translations.manage'],
            ['settings', 'Site Settings', 'settings.selected'],
            ['users-roles', 'Users & RBAC', '*'],
            ['audit-logs', 'Audit Logs', 'audit.read'],
        ],
    ];
    $flash = $_SESSION['admin_flash'] ?? null;
    unset($_SESSION['admin_flash']);
    $initials = 'A';
    if ($user && !empty($user['full_name'])) {
        $parts = preg_split('/\s+/', trim((string) $user['full_name'])) ?: [];
        $initials = strtoupper(substr($parts[0] ?? 'A', 0, 1) . substr($parts[1] ?? '', 0, 1));
    }
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex,nofollow">
  <title><?= h($title) ?> | Argal Business Management CMS</title>
  <link rel="icon" type="image/svg+xml" href="<?= h(rtrim(BASE_URL, '/') . '/assets/images/favicon.svg') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <style>
    body { font-family: 'Inter', sans-serif; background: #F1F5F9; color: #0F172A; overflow-x: clip; }
    .font-display { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
    .adm-card { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 0.875rem; box-shadow: 0 1px 2px rgba(15,23,42,0.04); }
    .adm-scroll::-webkit-scrollbar { width: 5px; }
    .adm-scroll::-webkit-scrollbar-thumb { background: #334155; border-radius: 9999px; }
  </style>
</head>
<body class="min-h-screen flex bg-[#F1F5F9]">
  <?php if ($user !== null): ?>
    <!-- Desktop Enterprise Sidebar -->
    <aside class="w-64 shrink-0 bg-[#0F172A] text-slate-300 hidden lg:flex flex-col border-r border-slate-800 h-screen sticky top-0">
      <div class="p-4 border-b border-slate-800 flex items-center gap-3">
        <img src="<?= h(rtrim(BASE_URL, '/') . '/assets/images/argal-emblem.png') ?>" alt="Argal Logo" class="w-10 h-10 rounded-full bg-white p-0.5 object-contain border border-[#F59E0B]/60 shrink-0 shadow-sm">
        <div class="min-w-0">
          <div class="font-display font-extrabold text-sm text-white leading-none tracking-wide">ARGAL ERP</div>
          <div class="text-[10px] text-[#F59E0B] mt-1 font-semibold uppercase tracking-wider truncate">Business Console</div>
        </div>
      </div>

      <nav class="flex-1 overflow-y-auto adm-scroll p-3 space-y-4 text-xs" aria-label="Admin navigation">
        <?php foreach ($navGroups as $groupLabel => $items): ?>
          <?php
            $visible = array_filter($items, fn($it) => Auth::userCan($user, $it[2]));
            if (empty($visible)) continue;
          ?>
          <div>
            <div class="px-2.5 mb-1.5 text-[10px] font-bold uppercase tracking-widest text-slate-500"><?= h($groupLabel) ?></div>
            <div class="space-y-0.5">
              <?php foreach ($visible as [$slug, $label, $perm]): ?>
                <a href="<?= h(admin_url($slug)) ?>"
                   class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg transition <?= $activeRoute === $slug ? 'bg-[#F59E0B] text-slate-950 font-bold shadow-sm' : 'text-slate-300 hover:bg-[#1E293B] hover:text-white' ?>">
                  <span class="w-1.5 h-1.5 rounded-full shrink-0 <?= $activeRoute === $slug ? 'bg-slate-950' : 'bg-slate-600' ?>"></span>
                  <span class="truncate"><?= h($label) ?></span>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </nav>

      <div class="p-3 border-t border-slate-800 bg-[#0B1120] text-xs space-y-2.5">
        <div class="flex items-center gap-2.5 px-1">
          <div class="w-8 h-8 rounded-lg bg-[#1E293B] border border-[#F59E0B]/40 flex items-center justify-center font-display font-bold text-[#F59E0B] shrink-0"><?= h($initials) ?></div>
          <div class="min-w-0">
            <div class="text-white font-semibold truncate"><?= h((string) ($user['full_name'] ?? 'Admin')) ?></div>
            <div class="text-[10px] text-slate-400 truncate"><?= h((string) ($user['role_name'] ?? $user['role'])) ?></div>
          </div>
        </div>
        <div class="flex gap-2">
          <a href="<?= h(BASE_URL ?: '/') ?>/" target="_blank" class="flex-1 text-center py-1.5 rounded-lg border border-slate-700 hover:border-slate-500 text-slate-200 font-medium">Public Site</a>
          <form method="POST" action="<?= h(admin_url('logout')) ?>" class="flex-1">
            <?= csrf_field() ?>
            <button type="submit" class="w-full py-1.5 rounded-lg bg-red-600/20 text-red-300 hover:bg-red-600/35 border border-red-500/30 font-semibold">Sign Out</button>
          </form>
        </div>
      </div>
    </aside>

    <!-- Mobile Admin Drawer -->
    <div id="adminMobileDrawer" class="hidden fixed inset-0 z-50 bg-[#0F172A]/80 backdrop-blur-sm lg:hidden" role="dialog" aria-modal="true">
      <div class="absolute left-0 top-0 bottom-0 w-72 max-w-[86vw] bg-[#0F172A] text-slate-200 border-r border-slate-800 flex flex-col shadow-2xl">
        <div class="h-14 px-4 flex items-center justify-between border-b border-slate-800">
          <span class="font-display font-extrabold text-sm text-white">ARGAL ERP</span>
          <button type="button" onclick="document.getElementById('adminMobileDrawer').classList.add('hidden')" class="w-9 h-9 rounded-lg border border-slate-700 text-slate-200">✕</button>
        </div>
        <nav class="flex-1 overflow-y-auto p-3 space-y-4 text-xs">
          <?php foreach ($navGroups as $groupLabel => $items): ?>
            <?php
              $visible = array_filter($items, fn($it) => Auth::userCan($user, $it[2]));
              if (empty($visible)) continue;
            ?>
            <div>
              <div class="px-2 mb-1 text-[10px] font-bold uppercase tracking-widest text-slate-500"><?= h($groupLabel) ?></div>
              <?php foreach ($visible as [$slug, $label, $perm]): ?>
                <a href="<?= h(admin_url($slug)) ?>" class="block px-3 py-2 rounded-lg <?= $activeRoute === $slug ? 'bg-[#F59E0B] text-slate-950 font-bold' : 'text-slate-300 hover:bg-[#1E293B]' ?>"><?= h($label) ?></a>
              <?php endforeach; ?>
            </div>
          <?php endforeach; ?>
        </nav>
      </div>
    </div>
  <?php endif; ?>

  <div class="flex-1 flex flex-col min-w-0">
    <?php if ($user !== null): ?>
      <header class="bg-white/95 backdrop-blur-md border-b border-slate-200 px-4 sm:px-6 h-16 flex items-center justify-between gap-3 sticky top-0 z-30">
        <div class="flex items-center gap-3 min-w-0">
          <button type="button" onclick="document.getElementById('adminMobileDrawer').classList.remove('hidden')" aria-label="Open admin menu" class="lg:hidden w-9 h-9 inline-flex items-center justify-center rounded-lg border border-slate-300 text-slate-700">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
          </button>
          <div class="min-w-0">
            <h1 class="font-display font-bold text-base sm:text-lg text-slate-900 truncate leading-tight"><?= h($title) ?></h1>
            <div class="hidden sm:block text-[11px] text-slate-500">Argal Renewable Energy &amp; Infrastructure Development Pvt. Ltd.</div>
          </div>
        </div>
        <div class="flex items-center gap-2 shrink-0 text-xs">
          <span class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 font-semibold">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> RBAC Protected
          </span>
          <?php if (Auth::userCan($user, 'content.create')): ?>
            <a href="<?= h(admin_url('pages')) ?>" class="hidden sm:inline-flex items-center px-3 py-1.5 rounded-lg bg-[#0F172A] hover:bg-[#1E293B] text-white font-semibold transition">+ New Page</a>
          <?php endif; ?>
        </div>
      </header>
      <div class="h-0.5 w-full bg-gradient-to-r from-[#F59E0B] via-[#14B8A6] to-[#0F172A]"></div>
    <?php endif; ?>
    <main class="flex-1 p-4 sm:p-6">
      <?php if ($flash): ?>
        <div class="mb-4 px-4 py-3 rounded-lg border text-xs font-medium <?= $flash['type'] === 'error' ? 'bg-red-50 border-red-200 text-red-800' : 'bg-emerald-50 border-emerald-200 text-emerald-900' ?>" role="alert">
          <?= h($flash['msg']) ?>
        </div>
      <?php endif; ?>
      <?php $contentFn(); ?>
    </main>
  </div>
</body>
</html>
    <?php
}
