<section class="bg-gradient-to-r from-[#1E3A5F] to-[#264D73] text-white py-14">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <h1 class="font-display font-extrabold text-3xl sm:text-4xl">Contact Us &amp; Careers</h1>
    <p class="mt-2 text-sm text-slate-200">Official Email: <?= h($cms['companyEmail']) ?> | Phone: +91 7580800036, +91 7509835075 | CIN: U42201MP2026PTC088807</p>
  </div>
</section>
<section class="bg-[#F3F6F8] py-14">
  <div class="max-w-4xl mx-auto px-4 sm:px-6 bg-white border border-slate-200 rounded-xl p-6 sm:p-8">
    <?php if (!empty($_SESSION['flash_msg'])): ?>
      <div class="mb-4 p-4 rounded bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs"><?= h($_SESSION['flash_msg']); unset($_SESSION['flash_msg']); ?></div>
    <?php endif; ?>
    <form action="api/submit_form.php" method="POST" enctype="multipart/form-data" class="space-y-4 text-sm">
      <?= csrf_field() ?>
      <input type="hidden" name="redirect" value="../?page=contact-careers">
      <div>
        <label class="block text-xs font-semibold mb-1">Form Category *</label>
        <select name="type" required class="w-full px-3 py-2 rounded border border-slate-300 bg-white">
          <option value="Corporate Enquiry">Corporate Enquiry</option>
          <option value="Project Enquiry">Project Enquiry</option>
          <option value="Career Application">Career Application (Resume Upload)</option>
        </select>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <input name="fullName" required placeholder="Full Name *" class="px-3 py-2 rounded border border-slate-300">
        <input name="email" type="email" required placeholder="Email Address *" class="px-3 py-2 rounded border border-slate-300">
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <input name="phone" type="tel" required placeholder="Phone Number *" class="px-3 py-2 rounded border border-slate-300">
        <input name="organization" required placeholder="Organization / Target Role *" class="px-3 py-2 rounded border border-slate-300">
      </div>
      <div>
        <label class="block text-xs font-semibold mb-1">Optional Resume / Document (.pdf, .doc, .docx — Max 5MB)</label>
        <input name="attachment" type="file" accept=".pdf,.doc,.docx" class="text-xs">
      </div>
      <textarea name="message" rows="4" required placeholder="Message / Experience Summary *" class="w-full px-3 py-2 rounded border border-slate-300"></textarea>
      <div class="p-3 rounded bg-[#F3F6F8] flex items-center justify-between text-xs">
        <span>Spam Verification: <strong><?= (int)$_SESSION['spam_a'] ?> + <?= (int)$_SESSION['spam_b'] ?></strong> = ?</span>
        <input name="spam" type="number" required class="w-24 px-2 py-1 rounded border border-slate-300 bg-white">
      </div>
      <button type="submit" class="px-6 py-2.5 rounded bg-[#13B98D] text-slate-950 font-semibold">Submit Form</button>
    </form>
  </div>
</section>
