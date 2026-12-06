<x-layout title="Histórico Anual">
  <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6">
    <x-navbar />

    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
      <div class="flex flex-col gap-1">
        <span class="text-xs font-semibold uppercase tracking-wider text-accent">
          Mapa de Consistência
        </span>
        <x-title class="!normal-case">
          Histórico Anual
        </x-title>
      </div>

      {{-- SELEÇÃO DE ANO --}}
      <div class="flex flex-wrap items-center gap-1.5" role="group" aria-label="Selecionar ano">
        @foreach ($availableYears as $y)
          <a
            href="{{ route('habits.history', $y) }}"
            @class([
              'rounded-lg px-3.5 py-1.5 text-sm font-semibold transition',
              'bg-blu6 text-white shadow-xs' => $selectedYear == $y,
              'border border-line bg-surface text-ink-soft hover:bg-surface-2 hover:text-ink' => $selectedYear != $y,
            ])
          >
            {{ $y }}
          </a>
        @endforeach
      </div>
    </div>

    {{-- MAPAS DE CONTRIBUIÇÃO POR HÁBITO --}}
    <div class="flex flex-col gap-5">
      @forelse ($habits as $habit)
        <x-contribution :$habit :year="$selectedYear" />
      @empty
        <div class="ht-card flex flex-col items-center justify-center gap-3 p-8 text-center">
          <p class="text-base font-medium text-ink-soft">
            Nenhum hábito cadastrado para exibir o histórico anual.
          </p>
          <a href="{{ route('habits.create') }}" class="ht-btn-primary">
            + Criar meu primeiro hábito
          </a>
        </div>
      @endforelse
    </div>
  </div>
</x-layout>
