<section class="bg-gradient-to-r from-[#1E3A5F] to-[#264D73] text-white py-14">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div class="text-xs font-bold uppercase tracking-widest text-[#FDE68A]">Business Vertical 04</div>
    <h1 class="mt-2 font-display font-extrabold text-3xl sm:text-4xl">EPC, PMC &amp; Lifecycle Engineering</h1>
    <p class="mt-3 text-sm text-slate-200 max-w-3xl">Concept → Engineering → Procurement → Construction → Commissioning → Operations &amp; Maintenance.</p>
  </div>
</section>
<section class="bg-[#F1F5F9] py-14">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-2 lg:grid-cols-6 gap-2.5 sm:gap-4">
    <?php
    $epcStages = [
      ['01', 'Concept'],
      ['02', 'Engineering'],
      ['03', 'Procurement'],
      ['04', 'Construction'],
      ['05', 'Commissioning'],
      ['06', 'O&M'],
    ];
    foreach ($epcStages as $idx => [$num, $label]):
        $isEven = ($idx % 2 === 0);
        $dotCls = $isEven ? 'bg-[#F59E0B] text-slate-950' : 'bg-[#14B8A6] text-slate-950';
        $topBar = $isEven ? 'border-t-[#F59E0B]' : 'border-t-[#14B8A6]';
        ?>
      <div class="argal-card p-3 sm:p-4 flex items-center gap-2.5 border-t-[3px] <?= $topBar ?> min-w-0">
        <span class="w-8 h-8 rounded-lg <?= $dotCls ?> font-display font-extrabold text-xs inline-flex items-center justify-center shrink-0"><?= h($num) ?></span>
        <span class="font-display font-bold text-xs sm:text-sm text-[#1E3A5F] break-words"><?= h($label) ?></span>
      </div>
    <?php endforeach; ?>
  </div>
</section>
