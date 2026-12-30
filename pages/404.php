<section class="bg-gradient-to-r from-[#1E3A5F] to-[#264D73] text-white py-20">
  <div class="max-w-3xl mx-auto px-4 sm:px-6 text-center">
    <div class="inline-flex items-center px-3 py-1 rounded bg-white/10 border border-white/15 text-xs font-semibold text-[#F59E0B]">HTTP 404</div>
    <h1 class="mt-4 font-display font-extrabold text-3xl sm:text-5xl">Page Not Found</h1>
    <p class="mt-4 text-sm sm:text-base text-[#94A3B8]">The requested URL could not be found on this server. It may have been moved or is not yet published.</p>
    <div class="mt-8 flex flex-wrap justify-center gap-3">
      <a href="<?= h(BASE_URL ?: '/') ?>/" class="px-6 py-2.5 rounded bg-[#F59E0B] text-slate-950 font-semibold text-sm">Return Home</a>
      <a href="<?= h(BASE_URL) ?>/?page=projects" class="px-6 py-2.5 rounded border border-white/25 text-white font-semibold text-sm">Explore Projects</a>
    </div>
  </div>
</section>
