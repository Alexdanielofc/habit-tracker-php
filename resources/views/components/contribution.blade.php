@php use App\Models\Habit; @endphp
@props([
  'habit',
  'year' => null,
])

@php
  $selectedYear = $year ?? now()->year;
  $weeks = Habit::generateYearGrid($selectedYear);
@endphp

<section class="ht-card p-5">
  <div class="mb-3 flex items-center justify-between gap-2">
    <h2 class="text-base font-bold text-ink">
      {{ $habit->name }}
    </h2>
    <span class="font-mono text-xs font-medium text-ink-soft">
      {{ $selectedYear }}
    </span>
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
              @php $done = $habit->wasCompletedOn($day); @endphp
              <div
                @class([
                  'size-3 rounded-[3px] transition hover:ring-2 hover:ring-blu4',
                  'bg-blu6 dark:bg-blu5' => $done,
                  'bg-slate-200 dark:bg-slate-800' => ! $done,
                ])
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
      <span class="size-3 rounded-[3px] bg-blu6 dark:bg-blu5"></span>
      <span>Concluído</span>
    </div>
  </div>
</section>
