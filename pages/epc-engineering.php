<section class="bg-[#071321] text-white py-14">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="text-xs font-bold uppercase tracking-widest text-[#13B98D]">Business Vertical 04</div>
    <h1 class="mt-2 font-display font-extrabold text-3xl sm:text-4xl">EPC, PMC &amp; Lifecycle Engineering</h1>
    <p class="mt-3 text-sm text-[#A5B2BF] max-w-3xl">Concept → Engineering → Procurement → Construction → Commissioning → Operations &amp; Maintenance.</p>
  </div>
</section>
<section class="bg-[#F3F6F8] py-14">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
    <?php foreach (['01 Concept','02 Engineering','03 Procurement','04 Construction','05 Commissioning','06 O&M'] as $st): ?>
      <div class="bg-white border border-slate-200 rounded-xl p-5 font-display font-bold text-sm text-slate-900"><?= h($st) ?></div>
    <?php endforeach; ?>
  </div>
</section>
