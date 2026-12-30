<section class="bg-[#071321] text-white py-14">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <h1 class="font-display font-extrabold text-3xl sm:text-4xl">Investors, EPC Partners &amp; Vendor Registration</h1>
    <p class="mt-2 text-sm text-[#A5B2BF]">Validated PHP server-side forms for Investors, Clients, EPC Partners, Vendors, Suppliers, and Business Associates.</p>
  </div>
</section>
<section class="bg-[#F3F6F8] py-14">
  <div class="max-w-3xl mx-auto px-4 sm:px-6 bg-white border border-slate-200 rounded-xl p-6 sm:p-8">
    <?php if (!empty($_SESSION['flash_msg'])): ?>
      <div class="mb-4 p-4 rounded bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs"><?= h($_SESSION['flash_msg']); unset($_SESSION['flash_msg']); ?></div>
    <?php endif; ?>
    <form action="api/submit_form.php" method="POST" class="space-y-4 text-sm">
      <?= csrf_field() ?>
      <input type="hidden" name="redirect" value="../?page=investors-partners">
      <div>
        <label class="block text-xs font-semibold mb-1">Enquiry / Registration Type *</label>
        <select name="type" required class="w-full px-3 py-2 rounded border border-slate-300 bg-white">
          <option value="Investor Enquiry">Investor Enquiry</option>
          <option value="Client Enquiry">Client Enquiry</option>
          <option value="EPC Partnership">EPC Partnership</option>
          <option value="Vendor Registration">Vendor Registration</option>
          <option value="Supplier Registration">Supplier Registration</option>
          <option value="Business Associate Registration">Business Associate Registration</option>
        </select>
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <input name="fullName" required placeholder="Full Name *" class="px-3 py-2 rounded border border-slate-300">
        <input name="email" type="email" required placeholder="Official Email *" class="px-3 py-2 rounded border border-slate-300">
      </div>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <input name="phone" type="tel" required placeholder="Phone Number *" class="px-3 py-2 rounded border border-slate-300">
        <input name="organization" required placeholder="Organization / Fund *" class="px-3 py-2 rounded border border-slate-300">
      </div>
      <textarea name="message" rows="4" required placeholder="Proposal / Registration Details *" class="w-full px-3 py-2 rounded border border-slate-300"></textarea>
      <div class="p-3 rounded bg-[#F3F6F8] flex items-center justify-between text-xs">
        <span>Spam Protection: What is <strong><?= (int)$_SESSION['spam_a'] ?> + <?= (int)$_SESSION['spam_b'] ?></strong>?</span>
        <input name="spam" type="number" required class="w-24 px-2 py-1 rounded border border-slate-300 bg-white">
      </div>
      <button type="submit" class="px-6 py-2.5 rounded bg-[#13B98D] text-slate-950 font-semibold">Submit Registration</button>
    </form>
  </div>
</section>
