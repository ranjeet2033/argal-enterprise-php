<?php
declare(strict_types=1);

use Argal\Auth;

$loginError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $loginError = 'Security token expired. Please refresh and try again.';
    } else {
        $res = Auth::attemptLogin(
            $pdo,
            (string) ($_POST['email'] ?? ''),
            (string) ($_POST['password'] ?? ''),
            (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown')
        );
        if ($res['ok']) {
            header('Location: ' . admin_url('dashboard'));
            exit;
        }
        $loginError = (string) ($res['error'] ?? 'Login failed.');
    }
}

admin_render_layout('Sign In', 'login', null, function () use ($loginError): void {
    ?>
    <div class="min-h-[88vh] flex items-center justify-center p-2 sm:p-6">
      <div class="w-full max-w-4xl grid grid-cols-1 lg:grid-cols-12 rounded-2xl overflow-hidden shadow-2xl border border-slate-200 bg-white">
        <!-- Left Brand Panel -->
        <div class="lg:col-span-6 bg-[#0F172A] text-white p-8 sm:p-10 flex flex-col justify-between relative overflow-hidden">
          <div class="absolute -right-20 -top-20 w-64 h-64 rounded-full bg-[#F59E0B]/15 blur-3xl pointer-events-none"></div>
          <div class="absolute -left-20 -bottom-20 w-64 h-64 rounded-full bg-[#14B8A6]/15 blur-3xl pointer-events-none"></div>
          <div class="relative z-10">
            <div class="flex items-center gap-3">
              <img src="<?= h(rtrim(BASE_URL, '/') . '/assets/images/argal-emblem.png') ?>" alt="Argal Logo" class="w-12 h-12 rounded-full bg-white p-0.5 object-contain border border-[#F59E0B]/60 shrink-0">
              <div>
                <div class="font-display font-extrabold text-lg tracking-wide text-white leading-none">ARGAL ERP</div>
                <div class="text-[11px] text-[#F59E0B] font-semibold mt-1">Business Management Console</div>
              </div>
            </div>
            <h2 class="mt-8 font-display font-extrabold text-2xl sm:text-3xl leading-tight">Centralized Corporate, Project &amp; Lead Governance</h2>
            <p class="mt-3 text-xs sm:text-sm text-slate-300 leading-relaxed">Argal Renewable Energy &amp; Infrastructure Development Pvt. Ltd. — unified CMS, enquiries inbox, projects portfolio, RBAC, and audit logs.</p>
          </div>
          <div class="relative z-10 mt-8 pt-6 border-t border-slate-700/80 grid grid-cols-2 gap-3 text-[11px] text-slate-300">
            <div class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-[#F59E0B]"></span>7 RBAC Roles</div>
            <div class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-[#14B8A6]"></span>Audit Logging</div>
            <div class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-[#14B8A6]"></span>CSRF + Rate Limit</div>
            <div class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-[#F59E0B]"></span>Private Doc Vault</div>
          </div>
        </div>

        <!-- Right Login Form -->
        <div class="lg:col-span-6 p-7 sm:p-10 flex flex-col justify-center">
          <div class="text-[11px] font-bold uppercase tracking-widest text-amber-700">Authorized Access</div>
          <h1 class="mt-1 font-display font-extrabold text-2xl text-slate-900">Sign In to Admin Console</h1>
          <p class="mt-1.5 text-xs text-slate-500">Use your verified company administrator credentials.</p>

          <?php if ($loginError !== ''): ?>
            <div class="mt-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs font-medium" role="alert"><?= h($loginError) ?></div>
          <?php endif; ?>

          <form method="POST" action="<?= h(admin_url('login')) ?>" class="mt-6 space-y-4 text-sm">
            <?= csrf_field() ?>
            <div>
              <label for="login-email" class="block text-xs font-semibold text-slate-700 mb-1.5">Official Email</label>
              <input id="login-email" name="email" type="email" required autocomplete="username" placeholder="name@argalrenewableenergy.com" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:border-[#F59E0B] min-h-[44px]">
            </div>
            <div>
              <label for="login-password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
              <input id="login-password" name="password" type="password" required autocomplete="current-password" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:border-[#F59E0B] min-h-[44px]">
            </div>
            <button type="submit" class="w-full py-3 rounded-lg bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-sm transition min-h-[46px]">Sign In Securely →</button>
          </form>

          <div class="mt-6 p-3.5 rounded-lg bg-[#F1F5F9] border border-slate-200 text-[11px] text-slate-600 leading-relaxed">
            <strong>First-time setup (no default password):</strong><br>
            <code class="text-[10px] text-slate-800">php database/create_super_admin.php &lt;email&gt; &lt;password&gt;</code>
          </div>
          <a href="<?= h(BASE_URL ?: '/') ?>/" class="mt-4 inline-block text-xs font-semibold text-amber-700 hover:underline">← Back to Public Website</a>
        </div>
      </div>
    </div>
    <?php
});
