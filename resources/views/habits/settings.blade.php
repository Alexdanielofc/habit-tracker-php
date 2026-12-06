<x-layout title="Gerenciar Hábitos">
  <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6">
    <x-navbar />

    <div class="mb-6 flex flex-col gap-1">
      <span class="text-xs font-semibold uppercase tracking-wider text-accent">
        Configurações
      </span>
      <x-title class="!normal-case">
        Gerenciar Hábitos
      </x-title>
    </div>

    <ul class="flex flex-col gap-3">
      @forelse ($habits as $item)
        <li class="ht-card flex flex-wrap items-center justify-between gap-3 px-4 py-3.5">
          <div class="flex flex-wrap items-center gap-2.5">
            <p class="font-semibold text-ink">
              {{ $item->name }}
            </p>
            <x-habit-badge :habit="$item" />
          </div>

          <div class="flex shrink-0 items-center gap-2">
            {{-- EDITAR --}}
            <a
              href="{{ route('habits.edit', $item) }}"
              title="Editar hábito"
              aria-label="Editar {{ $item->name }}"
              class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-line bg-surface-2 text-ink-soft transition hover:border-blu4 hover:text-accent"
            >
              <x-icons.pen />
            </a>

            {{-- ABRIR MODAL NATIVO DE EXCLUSÃO --}}
            <button
              type="button"
              data-delete-habit
              data-habit-name="{{ $item->name }}"
              data-delete-url="{{ route('habits.destroy', $item) }}"
              title="Excluir hábito"
              aria-label="Excluir {{ $item->name }}"
              class="inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-lg border border-red2 bg-red1 text-red6 transition hover:bg-red2/60"
            >
              <x-icons.trash />
            </button>
          </div>
        </li>
      @empty
        <li class="ht-card flex flex-col items-center justify-center gap-3 p-8 text-center">
          <p class="text-base font-medium text-ink-soft">
            Você ainda não cadastrou nenhum hábito para gerenciar.
          </p>
          <a href="{{ route('habits.create') }}" class="ht-btn-primary">
            + Cadastrar novo hábito
          </a>
        </li>
      @endforelse
    </ul>
  </div>

  <x-confirm-delete-modal />
</x-layout>
