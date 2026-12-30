<section class="bg-gradient-to-r from-[#1E3A5F] to-[#264D73] text-white py-14">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <h1 class="font-display font-extrabold text-3xl sm:text-4xl">Global Presence &amp; Target Markets</h1>
    <p class="mt-2 text-sm text-[#94A3B8] max-w-3xl">India (Primary Home Market) alongside target international EPC &amp; project development corridors across Africa, the Middle East, and Asia.</p>
  </div>
</section>
<section class="bg-[#F1F5F9] py-10">
  <div class="max-w-7xl mx-auto px-4 sm:px-6">
    <div id="phpWorldMap" class="rounded-xl bg-[#1E3A5F] border border-slate-300 p-4 min-h-[360px] text-center text-xs text-slate-200 shadow-sm">Loading interactive vector world map...</div>
  </div>
</section>
<script>
(async function(){
  const wrap = document.getElementById('phpWorldMap');
  if (!wrap || !window.d3 || !window.topojson) return;
  try {
    const world = await (await fetch('https://cdn.jsdelivr.net/npm/world-atlas@2.0.2/countries-110m.json')).json();
    wrap.innerHTML = '';
    const w = wrap.clientWidth || 860, h = 380;
    const svg = d3.select(wrap).append('svg').attr('viewBox', `0 0 ${w} ${h}`).attr('class', 'w-full h-auto');
    const proj = d3.geoNaturalEarth1().fitSize([w-20, h-20], topojson.feature(world, world.objects.countries));
    const path = d3.geoPath(proj);
    const targets = new Set(['784','682','512','404','818','710','566','704','360','050']);
    svg.selectAll('path').data(topojson.feature(world, world.objects.countries).features).join('path')
      .attr('d', path).attr('fill', d => String(d.id)==='356' ? '#F59E0B' : (targets.has(String(d.id)) ? '#1E4B68' : '#122336'))
      .attr('stroke', '#1E3A5F').attr('stroke-width', 0.6);
  } catch(e) { wrap.textContent = 'Target Corridors: India (Primary), Middle East, Africa, Asia.'; }
})();
</script>
