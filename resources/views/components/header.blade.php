<header class="sticky top-0 z-30 border-b border-chrome-line bg-chrome/95 text-chrome-ink backdrop-blur-md">
  <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6">
    {{-- MARCA + ASSINATURA --}}
    <div class="flex items-center gap-3">
      <a
        href="{{ auth()->check() ? route('habits.index') : route('site.index') }}"
        class="group flex items-center gap-3 transition-colors hover:text-blu3"
        aria-label="Habit Tracker, início"
      >
        <span class="starter-mark flex size-10 items-center justify-center rounded-lg bg-blu6 font-mono text-sm font-bold text-white transition-transform group-hover:-rotate-6">
          HT
        </span>
        <span class="flex flex-col">
          <span class="text-base font-bold leading-tight text-white">Habit Tracker</span>
          <span class="font-mono text-[0.7rem] tracking-wider text-slate-400">
            <span class="text-blu4">&lt;</span>Alex<span class="text-blu4">Nunes</span><span class="text-blu4"> /&gt;</span>
          </span>
        </span>
      </a>
    </div>

    {{-- NAVEGAÇÃO DESKTOP --}}
    <nav aria-label="Navegação principal" class="hidden items-center gap-1 md:flex">
      @auth
        <a
          href="{{ route('habits.index') }}"
          @class([
            'rounded-lg px-3 py-1.5 text-sm font-medium transition-colors',
            'bg-blu6/20 font-semibold text-blu3 ring-1 ring-blu5/40' => request()->routeIs('habits.index'),
            'text-slate-300 hover:bg-slate-800/80 hover:text-white' => ! request()->routeIs('habits.index'),
          ])
          @if (request()->routeIs('habits.index')) aria-current="page" @endif
        >
          Hoje
        </a>

        <a
          href="{{ route('habits.history') }}"
          @class([
            'rounded-lg px-3 py-1.5 text-sm font-medium transition-colors',
            'bg-blu6/20 font-semibold text-blu3 ring-1 ring-blu5/40' => request()->routeIs('habits.history'),
            'text-slate-300 hover:bg-slate-800/80 hover:text-white' => ! request()->routeIs('habits.history'),
          ])
          @if (request()->routeIs('habits.history')) aria-current="page" @endif
        >
          Histórico
        </a>

        <a
          href="{{ route('habits.calendar') }}"
          @class([
            'rounded-lg px-3 py-1.5 text-sm font-medium transition-colors',
            'bg-blu6/20 font-semibold text-blu3 ring-1 ring-blu5/40' => request()->routeIs('habits.calendar'),
            'text-slate-300 hover:bg-slate-800/80 hover:text-white' => ! request()->routeIs('habits.calendar'),
          ])
          @if (request()->routeIs('habits.calendar')) aria-current="page" @endif
        >
          Calendário
        </a>

        <a
          href="{{ route('habit.settings') }}"
          @class([
            'rounded-lg px-3 py-1.5 text-sm font-medium transition-colors',
            'bg-blu6/20 font-semibold text-blu3 ring-1 ring-blu5/40' => request()->routeIs('habit.settings', 'habits.edit', 'habits.create'),
            'text-slate-300 hover:bg-slate-800/80 hover:text-white' => ! request()->routeIs('habit.settings', 'habits.edit', 'habits.create'),
          ])
          @if (request()->routeIs('habit.settings')) aria-current="page" @endif
        >
          Gerenciar
        </a>
      @else
        <a
          href="{{ route('site.index') }}"
          @class([
            'rounded-lg px-3 py-1.5 text-sm font-medium transition-colors',
            'bg-blu6/20 font-semibold text-blu3 ring-1 ring-blu5/40' => request()->routeIs('site.index'),
            'text-slate-300 hover:bg-slate-800/80 hover:text-white' => ! request()->routeIs('site.index'),
          ])
        >
          Início
        </a>
      @endauth
    </nav>

    {{-- AÇÕES DIREITA (TEMA + GITHUB + AUTH + HAMBÚRGUER MOBILE) --}}
    <div class="flex items-center gap-2">
      <x-theme-toggle />

      <a
        target="_blank"
        rel="noopener noreferrer"
        href="https://github.com/Alexdanielofc/habit-tracker-php"
        aria-label="Repositório no GitHub"
        title="Código-fonte no GitHub"
        class="hidden h-9 w-9 items-center justify-center rounded-lg border border-slate-700/80 bg-slate-800/80 text-slate-200 transition hover:border-blu4 hover:bg-slate-800 hover:text-blu3 sm:inline-flex"
      >
        <x-icons.github class="size-4" />
      </a>

      @auth
        <div class="hidden items-center gap-2 md:flex">
          <span class="max-w-36 truncate text-xs font-medium text-slate-400" title="{{ auth()->user()->name }}">
            {{ auth()->user()->name }}
          </span>
          <form action="{{ route('auth.logout') }}" method="POST">
            @csrf
            <button
              type="submit"
              class="cursor-pointer rounded-lg border border-slate-700 bg-slate-800/90 px-3 py-1.5 text-xs font-semibold text-slate-200 transition hover:border-red-500/60 hover:bg-red-950/60 hover:text-red-200"
            >
              Sair
            </button>
          </form>
        </div>
      @else
        <div class="hidden items-center gap-2 md:flex">
          <a
            href="{{ route('site.login') }}"
            class="rounded-lg px-3 py-1.5 text-sm font-semibold text-slate-200 transition hover:bg-slate-800 hover:text-white"
          >
            Entrar
          </a>
          <a
            href="{{ route('site.register') }}"
            class="rounded-lg bg-blu6 px-3.5 py-1.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blu7"
          >
            Cadastrar
          </a>
        </div>
      @endauth

      {{-- BOTÃO MENU MOBILE --}}
      <button
        type="button"
        data-mobile-menu-toggle
        aria-label="Abrir ou fechar menu de navegação"
        aria-expanded="false"
        aria-controls="mobile-menu"
        class="inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-lg border border-slate-700/80 bg-slate-800/80 text-slate-200 transition hover:border-blu4 hover:text-blu3 md:hidden"
      >
        <svg data-menu-icon-open xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <line x1="4" x2="20" y1="6" y2="6" />
          <line x1="4" x2="20" y1="12" y2="12" />
          <line x1="4" x2="20" y1="18" y2="18" />
        </svg>
        <svg data-menu-icon-close class="hidden" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M18 6 6 18" />
          <path d="m6 6 12 12" />
        </svg>
      </button>
    </div>
  </div>

  {{-- MENU MOBILE EXPANSÍVEL --}}
  <div id="mobile-menu" class="hidden border-t border-slate-800 bg-chrome px-4 py-3 md:hidden">
    <div class="flex flex-col gap-1">
      @auth
        <div class="mb-2 border-b border-slate-800 pb-2 text-xs text-slate-400">
          Conectado como <strong class="text-slate-200">{{ auth()->user()->name }}</strong>
        </div>

        <a
          href="{{ route('habits.index') }}"
          @class([
            'rounded-lg px-3 py-2 text-sm font-medium transition',
            'bg-blu6/20 font-semibold text-blu3' => request()->routeIs('habits.index'),
            'text-slate-200 hover:bg-slate-800' => ! request()->routeIs('habits.index'),
          ])
        >
          Hoje
        </a>

        <a
          href="{{ route('habits.history') }}"
          @class([
            'rounded-lg px-3 py-2 text-sm font-medium transition',
            'bg-blu6/20 font-semibold text-blu3' => request()->routeIs('habits.history'),
            'text-slate-200 hover:bg-slate-800' => ! request()->routeIs('habits.history'),
          ])
        >
          Histórico
        </a>

        <a
          href="{{ route('habits.calendar') }}"
          @class([
            'rounded-lg px-3 py-2 text-sm font-medium transition',
            'bg-blu6/20 font-semibold text-blu3' => request()->routeIs('habits.calendar'),
            'text-slate-200 hover:bg-slate-800' => ! request()->routeIs('habits.calendar'),
          ])
        >
          Calendário
        </a>

        <a
          href="{{ route('habit.settings') }}"
          @class([
            'rounded-lg px-3 py-2 text-sm font-medium transition',
            'bg-blu6/20 font-semibold text-blu3' => request()->routeIs('habit.settings'),
            'text-slate-200 hover:bg-slate-800' => ! request()->routeIs('habit.settings'),
          ])
        >
          Gerenciar Hábitos
        </a>

        <a
          href="{{ route('habits.create') }}"
          class="mt-1 rounded-lg bg-blu6 px-3 py-2 text-center text-sm font-semibold text-white transition hover:bg-blu7"
        >
          + Novo Hábito
        </a>

        <form action="{{ route('auth.logout') }}" method="POST" class="mt-2 border-t border-slate-800 pt-2">
          @csrf
          <button
            type="submit"
            class="w-full cursor-pointer rounded-lg px-3 py-2 text-left text-sm font-semibold text-red-300 transition hover:bg-red-950/50"
          >
            Sair da conta
          </button>
        </form>
      @else
        <a href="{{ route('site.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-200 hover:bg-slate-800">
          Início
        </a>
        <a href="{{ route('site.login') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-200 hover:bg-slate-800">
          Entrar
        </a>
        <a href="{{ route('site.register') }}" class="mt-1 rounded-lg bg-blu6 px-3 py-2 text-center text-sm font-semibold text-white hover:bg-blu7">
          Criar Conta
        </a>
      @endauth

      <a
        target="_blank"
        rel="noopener noreferrer"
        href="https://github.com/Alexdanielofc/habit-tracker-php"
        class="mt-1 inline-flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-medium text-slate-400 hover:bg-slate-800 hover:text-slate-200"
      >
        <x-icons.github class="size-4" />
        <span>Ver repositório no GitHub</span>
      </a>
    </div>
  </div>
</header>
