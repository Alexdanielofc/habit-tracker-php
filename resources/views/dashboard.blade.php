@php
  use App\Services\HabitStatsService;
  use Carbon\Carbon;

  $stats ??= app(HabitStatsService::class)->forUser(auth()->user(), $habits);
  $remainingToday = max(0, $stats->totalHabits - $stats->completedToday);
@endphp
<x-layout title="Hoje">
  <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6">
    <x-navbar />

    <div class="mb-6 flex flex-col gap-1">
      <span class="text-xs font-semibold uppercase tracking-wider text-accent">
        Rotina de Hoje
      </span>
      <x-title>
        {{ Carbon::now()->locale('pt_BR')->translatedFormat('l, d \d\e F') }}
      </x-title>
    </div>

    {{-- PAINEL DE INDICADORES (KPIs) --}}
    @if ($stats->totalHabits > 0)
      <section aria-label="Indicadores de desempenho" class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        {{-- CARD 1: PROGRESSO DIÁRIO + BARRA --}}
        <div class="ht-card flex flex-col justify-between p-4 sm:p-5">
          <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-semibold uppercase tracking-wider text-ink-soft">
              Progresso Hoje
            </span>
            <span class="rounded-md bg-surface-2 px-2 py-0.5 font-mono text-xs font-semibold text-ink">
              {{ $stats->completedToday }}/{{ $stats->totalHabits }}
            </span>
          </div>

          <div class="mt-2 flex items-baseline gap-2">
            <span class="text-3xl font-bold tracking-tight text-ink">
              {{ $stats->todayPercentage }}%
            </span>
            <span class="text-xs font-medium text-ink-soft">
              @if ($stats->todayPercentage === 100)
                Meta diária completa!
              @else
                {{ $remainingToday === 1 ? 'Falta 1 hábito' : "Faltam {$remainingToday} hábitos" }}
              @endif
            </span>
          </div>

          <div
            role="progressbar"
            aria-label="Progresso dos hábitos de hoje"
            aria-valuenow="{{ $stats->todayPercentage }}"
            aria-valuemin="0"
            aria-valuemax="100"
            class="mt-3 h-2.5 w-full overflow-hidden rounded-full bg-surface-2"
          >
            <div
              @class([
                'h-full rounded-full transition-all duration-300',
                'bg-grn6' => $stats->todayPercentage === 100,
                'bg-blu6 dark:bg-blu5' => $stats->todayPercentage < 100,
              ])
              style="width: {{ $stats->todayPercentage }}%"
            ></div>
          </div>
        </div>

        {{-- CARD 2: STREAK ATUAL + MELHOR SEQUÊNCIA --}}
        <div class="ht-card flex flex-col justify-between p-4 sm:p-5">
          <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-semibold uppercase tracking-wider text-ink-soft">
              Sequência Atual
            </span>
            <span class="text-sm" aria-hidden="true">🔥</span>
          </div>

          <div class="mt-2 flex items-baseline gap-1.5">
            <span class="text-3xl font-bold tracking-tight text-ink">
              {{ $stats->currentStreak }}
            </span>
            <span class="text-sm font-semibold text-ink-soft">
              {{ $stats->currentStreak === 1 ? 'dia seguido' : 'dias seguidos' }}
            </span>
          </div>

          <p class="mt-3 text-xs font-medium text-ink-soft">
            Melhor sequência:
            <strong class="font-semibold text-ink">
              {{ $stats->bestStreak }} {{ $stats->bestStreak === 1 ? 'dia' : 'dias' }}
            </strong>
          </p>
        </div>

        {{-- CARD 3: CONSISTÊNCIA 30 DIAS --}}
        <div class="ht-card flex flex-col justify-between p-4 sm:p-5">
          <div class="flex items-center justify-between gap-2">
            <span class="text-xs font-semibold uppercase tracking-wider text-ink-soft">
              Consistência (30d)
            </span>
            <span class="font-mono text-xs font-semibold text-accent">
              30 dias
            </span>
          </div>

          <div class="mt-2 flex items-baseline gap-1.5">
            <span class="text-3xl font-bold tracking-tight text-ink">
              {{ $stats->consistencyLast30Days }}%
            </span>
          </div>

          <p class="mt-3 text-xs font-medium text-ink-soft">
            Taxa de cumprimento no último mês
          </p>
        </div>
      </section>
    @endif

    {{-- LISTA DE HÁBITOS DE HOJE --}}
    <ul class="flex flex-col gap-3">
      @forelse ($habits as $item)
        @php
          $completedToday = $item->wasCompletedToday();
          $habitStreak = $stats->streakForHabit($item->id);
        @endphp
        <li
          @class([
            'ht-card transition duration-150 hover:border-blu4/70',
            'border-grn6/40 bg-grn1/50' => $completedToday,
          ])
        >
          <form
            method="POST"
            action="{{ route('habit.toggle', $item->id) }}"
            id="form-{{ $item->id }}"
          >
            @csrf
            <label
              for="habit-check-{{ $item->id }}"
              class="flex cursor-pointer flex-wrap items-center justify-between gap-3 px-4 py-3.5"
            >
              <span class="flex items-center gap-3">
                <input
                  id="habit-check-{{ $item->id }}"
                  type="checkbox"
                  class="size-5 cursor-pointer rounded border-line accent-blu6"
                  {{ $completedToday ? 'checked' : '' }}
                  onchange="document.getElementById('form-{{ $item->id }}').submit()"
                />
                <span
                  @class([
                    'text-base font-semibold transition',
                    'text-ink-soft line-through' => $completedToday,
                    'text-ink' => ! $completedToday,
                  ])
                >
                  {{ $item->name }}
                </span>
              </span>

              <span class="flex flex-wrap items-center gap-2">
                @if ($habitStreak > 0)
                  <span
                    class="inline-flex items-center gap-1 rounded-full border border-yel2 bg-yel1 px-2 py-0.5 text-xs font-semibold text-yel8"
                    title="Sequência atual deste hábito: {{ $habitStreak }} {{ $habitStreak === 1 ? 'dia' : 'dias' }}"
                  >
                    <span aria-hidden="true">🔥</span>
                    <span>{{ $habitStreak }}d</span>
                  </span>
                @endif

                <x-habit-badge :habit="$item" />

                <span
                  @class([
                    'rounded-full px-2.5 py-0.5 text-xs font-semibold',
                    'border border-grn2 bg-grn1 text-grn7' => $completedToday,
                    'bg-surface-2 text-ink-soft' => ! $completedToday,
                  ])
                >
                  {{ $completedToday ? 'Concluído' : 'Pendente' }}
                </span>
              </span>
            </label>
          </form>
        </li>
      @empty
        <li class="ht-card flex flex-col items-center justify-center gap-3 p-8 text-center">
          <p class="text-base font-medium text-ink-soft">
            Você ainda não possui nenhum hábito cadastrado.
          </p>
          <a href="{{ route('habits.create') }}" class="ht-btn-primary">
            + Cadastrar meu primeiro hábito
          </a>
        </li>
      @endforelse
    </ul>
  </div>
</x-layout>
