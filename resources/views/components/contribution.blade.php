@php
  use App\Enums\HabitColor;
  use App\Models\Habit;
@endphp
@props([
  'habit',
  'year' => null,
])

@php
  $selectedYear = $year ?? now()->year;
  $weeks = Habit::generateYearGrid($selectedYear);
  $habitColor = $habit->color instanceof HabitColor
      ? $habit->color
      : (HabitColor::tryFrom((string) $habit->color) ?? HabitColor::Blue);
  $doneSquareClasses = $habitColor->dotClasses();

  // Pré-indexação O(1) em hash map evitando 365 varreduras lineares na Collection por hábito
  $completedDates = [];
  foreach ($habit->habitLogs as $log) {
      $completedDates[substr((string) $log->completed_at, 0, 10)] = true;
  }
  $yearTotalCompleted = count($completedDates);
@endphp

<section class="ht-card p-5">
  <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
    <div class="flex flex-wrap items-center gap-2.5">
      <h2 class="text-base font-bold text-ink">
        {{ $habit->name }}
      </h2>
      <x-habit-badge :habit="$habit" />
    </div>
    <div class="flex items-center gap-2 text-xs text-ink-soft">
      <span class="rounded-md bg-surface-2 px-2 py-0.5 font-semibold text-ink">
        {{ $yearTotalCompleted }} {{ $yearTotalCompleted === 1 ? 'dia concluído' : 'dias concluídos' }}
      </span>
      <span class="font-mono font-medium">
        {{ $selectedYear }}
      </span>
    </div>
  </div>

  {{-- GRADE ANUAL DE CONTRIBUIÇÃO --}}
  <div class="overflow-x-auto rounded-lg border border-line bg-surface-2/70 p-3">
    <div class="flex min-w-min justify-between gap-1">
      @foreach ($weeks as $week)
        <div class="flex flex-col gap-1">
          @foreach ($week as $day)
            @if ($day === null)
              <div class="size-3"></div>
            @else
              @php
                $dateKey = $day->format('Y-m-d');
                $done = isset($completedDates[$dateKey]);
              @endphp
              <div
                class="size-3 rounded-[3px] transition hover:ring-2 hover:ring-blu4 {{ $done ? $doneSquareClasses : 'bg-slate-200 dark:bg-slate-800' }}"
                title="{{ $day->format('d/m/Y') }} - {{ $day->locale('pt_BR')->translatedFormat('l') }}{{ $done ? ' (Concluído)' : '' }}"
              ></div>
            @endif
          @endforeach
        </div>
      @endforeach
    </div>
  </div>

  {{-- LEGENDA --}}
  <div class="mt-3 flex items-center justify-end gap-4 text-xs font-medium text-ink-soft">
    <div class="flex items-center gap-1.5">
      <span class="size-3 rounded-[3px] bg-slate-200 dark:bg-slate-800"></span>
      <span>Não concluído</span>
    </div>
    <div class="flex items-center gap-1.5">
      <span class="size-3 rounded-[3px] {{ $doneSquareClasses }}"></span>
      <span>Concluído</span>
    </div>
  </div>
</section>
