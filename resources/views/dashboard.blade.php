@php use Carbon\Carbon; @endphp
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

    <ul class="flex flex-col gap-3">
      @forelse ($habits as $item)
        @php $completedToday = $item->wasCompletedToday(); @endphp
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

              <span class="flex items-center gap-2">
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
