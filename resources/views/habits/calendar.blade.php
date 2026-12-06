@php
  use App\Enums\HabitColor;

  $weekdays = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
  $habitsById = $habits->keyBy('id');
  $selectedDateFormatted = $calendar->selectedDate->locale('pt_BR')->translatedFormat('l, d \d\e F \d\e Y');
  $selectedDateTitle = mb_strtoupper(mb_substr($selectedDateFormatted, 0, 1)) . mb_substr($selectedDateFormatted, 1);
  $isTodaySelected = $calendar->selectedDate->isToday();
@endphp
<x-layout title="Calendário Mensal">
  <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6">
    <x-navbar />

    {{-- CABEÇALHO + NAVEGAÇÃO MENSAL --}}
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
      <div class="flex flex-col gap-1">
        <span class="text-xs font-semibold uppercase tracking-wider text-accent">
          Visão Mensal Interativa
        </span>
        <x-title class="!normal-case">
          {{ $calendar->monthLabel }}
        </x-title>
      </div>

      <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Navegação entre meses">
        <a
          href="{{ route('habits.calendar', ['month' => $calendar->previousMonthParam]) }}"
          class="ht-btn-secondary px-3 py-1.5 text-xs sm:text-sm"
        >
          &larr; Mês anterior
        </a>

        <a
          href="{{ route('habits.calendar') }}"
          @class([
            'rounded-lg px-3 py-1.5 text-xs font-semibold transition sm:text-sm',
            'bg-blu6 text-white shadow-xs hover:bg-blu7' => ! $calendar->isCurrentMonth || ! $isTodaySelected,
            'border border-line bg-surface-2 text-ink-soft' => $calendar->isCurrentMonth && $isTodaySelected,
          ])
        >
          Voltar para Hoje
        </a>

        <a
          href="{{ route('habits.calendar', ['month' => $calendar->nextMonthParam]) }}"
          class="ht-btn-secondary px-3 py-1.5 text-xs sm:text-sm"
        >
          Próximo mês &rarr;
        </a>
      </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
      {{-- COLUNA ESQUERDA: GRADE DO MÊS --}}
      <section aria-label="Calendário do mês" class="ht-card p-4 sm:p-5 lg:col-span-7">
        {{-- CABEÇALHO DOS DIAS DA SEMANA --}}
        <div class="mb-2 grid grid-cols-7 gap-1.5 text-center">
          @foreach ($weekdays as $weekday)
            <span class="py-1 text-xs font-bold uppercase tracking-wider text-ink-soft">
              {{ $weekday }}
            </span>
          @endforeach
        </div>

        {{-- SEMANAS DO MÊS --}}
        <div class="flex flex-col gap-1.5">
          @foreach ($calendar->weeks as $week)
            <div class="grid grid-cols-7 gap-1.5">
              @foreach ($week as $day)
                @if ($day === null)
                  <div class="min-h-18 rounded-xl border border-transparent bg-surface-2/30 sm:min-h-20"></div>
                @else
                  @php
                    $allDone = $calendar->totalHabits > 0 && $day['completedCount'] === $calendar->totalHabits;
                    $someDone = $day['completedCount'] > 0 && ! $allDone;
                  @endphp
                  <a
                    href="{{ route('habits.calendar', ['month' => $calendar->currentMonthParam, 'date' => $day['dateString']]) }}"
                    aria-label="Dia {{ $day['date']->format('d/m/Y') }}: {{ $day['completedCount'] }} de {{ $calendar->totalHabits }} hábitos concluídos"
                    @if ($day['isSelected']) aria-current="date" @endif
                    @class([
                      'group flex min-h-18 flex-col justify-between rounded-xl border p-2 text-left transition sm:min-h-20',
                      'ring-2 ring-blu6 border-blu5 bg-blu1/60' => $day['isSelected'],
                      'border-grn6/40 bg-grn1/45 hover:border-grn6' => ! $day['isSelected'] && $allDone,
                      'border-line bg-surface hover:border-blu4 hover:bg-surface-2/60' => ! $day['isSelected'] && ! $allDone && ! $day['isFuture'],
                      'border-line/60 bg-surface-2/40 opacity-60 hover:opacity-85' => ! $day['isSelected'] && $day['isFuture'],
                    ])
                  >
                    <div class="flex items-center justify-between gap-1">
                      <span
                        @class([
                          'inline-flex size-6 items-center justify-center rounded-full text-xs font-bold',
                          'bg-blu6 text-white' => $day['isToday'],
                          'text-ink' => ! $day['isToday'],
                        ])
                      >
                        {{ $day['dayNumber'] }}
                      </span>

                      @if ($calendar->totalHabits > 0 && ! $day['isFuture'])
                        <span
                          @class([
                            'font-mono text-[0.65rem] font-semibold',
                            'text-grn7' => $allDone,
                            'text-accent' => $someDone,
                            'text-ink-soft/70' => $day['completedCount'] === 0,
                          ])
                        >
                          {{ $day['completedCount'] }}/{{ $calendar->totalHabits }}
                        </span>
                      @endif
                    </div>

                    {{-- BOLINHAS DOS HÁBITOS CONCLUÍDOS NO DIA --}}
                    <div class="mt-1 flex flex-wrap items-center gap-1">
                      @foreach (array_slice(array_keys($day['completedHabitIds']), 0, 5) as $completedHabitId)
                        @php
                          $completedHabit = $habitsById->get($completedHabitId);
                          $dotColor = $completedHabit?->color instanceof HabitColor
                              ? $completedHabit->color
                              : HabitColor::Blue;
                        @endphp
                        <span class="size-2 rounded-full {{ $dotColor->dotClasses() }}" aria-hidden="true"></span>
                      @endforeach

                      @if (count($day['completedHabitIds']) > 5)
                        <span class="text-[0.6rem] font-bold text-ink-soft">
                          +{{ count($day['completedHabitIds']) - 5 }}
                        </span>
                      @endif
                    </div>
                  </a>
                @endif
              @endforeach
            </div>
          @endforeach
        </div>

        {{-- LEGENDA DO CALENDÁRIO --}}
        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-line pt-3 text-xs text-ink-soft">
          <div class="flex items-center gap-2">
            <span class="inline-flex size-5 items-center justify-center rounded-full bg-blu6 text-[0.65rem] font-bold text-white">1</span>
            <span>Hoje</span>
          </div>
          <div class="flex items-center gap-2">
            <span class="size-3.5 rounded border border-grn6/50 bg-grn1"></span>
            <span>100% concluído</span>
          </div>
          <div class="flex items-center gap-2">
            <span class="size-3.5 rounded border border-blu5 ring-2 ring-blu6/50"></span>
            <span>Dia selecionado</span>
          </div>
        </div>
      </section>

      {{-- COLUNA DIREITA: DETALHE E CHECKLIST DO DIA SELECIONADO --}}
      <section aria-label="Hábitos do dia selecionado" class="ht-card flex flex-col p-5 lg:col-span-5">
        <div class="mb-4 flex items-start justify-between gap-2 border-b border-line pb-4">
          <div>
            <div class="flex flex-wrap items-center gap-2">
              <span class="text-xs font-semibold uppercase tracking-wider text-accent">
                Resumo do Dia
              </span>
              @if ($isTodaySelected)
                <span class="rounded-full bg-blu1 px-2 py-0.5 text-[0.68rem] font-bold text-blu6 dark:text-blu3">
                  Hoje
                </span>
              @elseif ($calendar->isSelectedDateFuture)
                <span class="rounded-full border border-yel2 bg-yel1 px-2 py-0.5 text-[0.68rem] font-bold text-yel8">
                  Data futura
                </span>
              @endif
            </div>
            <h2 class="mt-1 text-base font-bold text-ink">
              {{ $selectedDateTitle }}
            </h2>
          </div>

          @if ($calendar->totalHabits > 0)
            <span class="shrink-0 rounded-lg bg-surface-2 px-2.5 py-1 font-mono text-xs font-bold text-ink">
              {{ $calendar->selectedDayCompletedCount }}/{{ $calendar->totalHabits }}
            </span>
          @endif
        </div>

        @if ($calendar->isSelectedDateFuture)
          <div class="mb-4 rounded-xl border border-yel2 bg-yel1 px-3.5 py-3 text-xs font-medium text-yel8">
            Datas futuras estão bloqueadas para marcação. Selecione hoje ou uma data anterior no calendário para registrar ou ajustar seus hábitos.
          </div>
        @endif

        <ul class="flex flex-1 flex-col gap-2.5">
          @forelse ($habits as $item)
            @php
              $doneOnSelected = $calendar->isHabitCompletedOnSelectedDay($item->id);
            @endphp
            <li
              @class([
                'rounded-xl border px-3.5 py-3 transition',
                'border-grn6/40 bg-grn1/45' => $doneOnSelected,
                'border-line bg-surface-2/40' => ! $doneOnSelected,
              ])
            >
              @if ($calendar->isSelectedDateFuture)
                <div class="flex items-center justify-between gap-2 opacity-65">
                  <span class="flex items-center gap-2.5">
                    <input
                      type="checkbox"
                      disabled
                      class="size-4 cursor-not-allowed rounded border-line"
                    >
                    <span class="text-sm font-semibold text-ink">{{ $item->name }}</span>
                  </span>
                  <x-habit-badge :habit="$item" />
                </div>
              @else
                <form
                  method="POST"
                  action="{{ route('habits.calendar.toggle', $item) }}"
                  id="cal-form-{{ $item->id }}"
                >
                  @csrf
                  <input type="hidden" name="date" value="{{ $calendar->selectedDate->toDateString() }}">

                  <label
                    for="cal-habit-{{ $item->id }}"
                    class="flex cursor-pointer flex-wrap items-center justify-between gap-2"
                  >
                    <span class="flex items-center gap-2.5">
                      <input
                        id="cal-habit-{{ $item->id }}"
                        type="checkbox"
                        class="size-4.5 cursor-pointer rounded border-line accent-blu6"
                        @checked($doneOnSelected)
                        onchange="document.getElementById('cal-form-{{ $item->id }}').submit()"
                      >
                      <span
                        @class([
                          'text-sm font-semibold transition',
                          'text-ink-soft line-through' => $doneOnSelected,
                          'text-ink' => ! $doneOnSelected,
                        ])
                      >
                        {{ $item->name }}
                      </span>
                    </span>

                    <x-habit-badge :habit="$item" />
                  </label>
                </form>
              @endif
            </li>
          @empty
            <li class="flex flex-1 flex-col items-center justify-center gap-3 py-8 text-center">
              <p class="text-sm font-medium text-ink-soft">
                Cadastre seus hábitos para acompanhar o calendário mensal.
              </p>
              <a href="{{ route('habits.create') }}" class="ht-btn-primary text-xs">
                + Novo Hábito
              </a>
            </li>
          @endforelse
        </ul>
      </section>
    </div>
  </div>
</x-layout>
