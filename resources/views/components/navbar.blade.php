<nav aria-label="Abas do painel" class="mb-6 flex flex-wrap items-center justify-between gap-3 border-b border-line pb-3">
  <ul class="flex flex-wrap items-center gap-1.5">
    <li>
      <a
        href="{{ route('habits.index') }}"
        @class([
          'inline-flex items-center rounded-lg px-3 py-1.5 text-sm font-semibold transition',
          'bg-blu6 text-white shadow-xs' => Route::is('habits.index'),
          'text-ink-soft hover:bg-surface-2 hover:text-ink' => ! Route::is('habits.index'),
        ])
      >
        Hoje
      </a>
    </li>
    <li>
      <a
        href="{{ route('habits.history') }}"
        @class([
          'inline-flex items-center rounded-lg px-3 py-1.5 text-sm font-semibold transition',
          'bg-blu6 text-white shadow-xs' => Route::is('habits.history'),
          'text-ink-soft hover:bg-surface-2 hover:text-ink' => ! Route::is('habits.history'),
        ])
      >
        Histórico
      </a>
    </li>
    <li>
      <a
        href="{{ route('habits.calendar') }}"
        @class([
          'inline-flex items-center rounded-lg px-3 py-1.5 text-sm font-semibold transition',
          'bg-blu6 text-white shadow-xs' => Route::is('habits.calendar'),
          'text-ink-soft hover:bg-surface-2 hover:text-ink' => ! Route::is('habits.calendar'),
        ])
      >
        Calendário
      </a>
    </li>
    <li>
      <a
        href="{{ route('habit.settings') }}"
        @class([
          'inline-flex items-center rounded-lg px-3 py-1.5 text-sm font-semibold transition',
          'bg-blu6 text-white shadow-xs' => Route::is('habit.settings'),
          'text-ink-soft hover:bg-surface-2 hover:text-ink' => ! Route::is('habit.settings'),
        ])
      >
        Gerenciar Hábitos
      </a>
    </li>
  </ul>

  <a href="{{ route('habits.create') }}" class="ht-btn-primary px-3 py-1.5 text-xs sm:text-sm">
    + Novo Hábito
  </a>
</nav>
