<footer class="border-t border-chrome-line bg-chrome px-4 py-5 text-chrome-ink sm:px-6">
  <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 text-sm sm:flex-row">
    <div class="flex flex-wrap items-center justify-center gap-2 text-slate-300">
      <span class="font-bold text-white">Habit Tracker</span>
      <span class="text-slate-600" aria-hidden="true">&bull;</span>
      <a href="{{ route('site.privacy') }}" class="text-xs text-slate-400 transition hover:text-blu3">
        Privacidade (LGPD)
      </a>
      <span class="text-slate-600" aria-hidden="true">&bull;</span>
      <a href="{{ route('site.terms') }}" class="text-xs text-slate-400 transition hover:text-blu3">
        Termos de Uso
      </a>
    </div>

    <div class="flex flex-wrap items-center justify-center gap-3 text-xs text-slate-400">
      <span>Desenvolvido por</span>
      <a
        href="https://alexdanielofc.github.io/"
        target="_blank"
        rel="noopener noreferrer"
        class="group inline-flex items-center gap-0.5 font-bold tracking-tight text-slate-100 transition hover:text-white"
      >
        <span class="font-mono text-blu4 transition-transform group-hover:-translate-x-0.5" aria-hidden="true">&lt;</span>
        <span>Alex<span class="text-blu4">Nunes</span></span>
        <span class="font-mono text-blu4 transition-transform group-hover:translate-x-0.5" aria-hidden="true">/&gt;</span>
      </a>
      <span class="text-slate-600" aria-hidden="true">&bull;</span>
      <a
        href="https://github.com/Alexdanielofc/habit-tracker-php"
        target="_blank"
        rel="noopener noreferrer"
        class="inline-flex items-center gap-1 font-semibold text-slate-300 transition hover:text-blu3"
      >
        <x-icons.github class="size-3.5" />
        <span>GitHub</span>
      </a>
    </div>
  </div>
</footer>
