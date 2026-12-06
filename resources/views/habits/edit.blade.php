<x-layout title="Editar Hábito">
  <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6">
    <x-navbar />

    <div class="mx-auto max-w-lg">
      <section class="ht-card p-6 sm:p-8">
        <div class="mb-6">
          <h1 class="text-2xl font-bold tracking-tight text-ink">
            Editar hábito
          </h1>
          <p class="mt-1 text-sm text-ink-soft">
            Atualize a descrição do hábito selecionado.
          </p>
        </div>

        <form action="{{ route('habits.update', $habit->id) }}" method="POST" class="flex flex-col gap-5">
          @csrf
          @method('PUT')

          <div class="flex flex-col gap-1.5">
            <label for="name" class="text-sm font-semibold text-ink">
              Nome do hábito
            </label>
            <input
              id="name"
              type="text"
              name="name"
              value="{{ old('name', $habit->name) }}"
              placeholder="Ex.: Beber 2L de água"
              class="w-full @error('name') !border-red6 @enderror"
            >

            @error('name')
              <p class="text-xs font-medium text-red6">
                {{ $message }}
              </p>
            @enderror
          </div>

          <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('habit.settings') }}" class="ht-btn-secondary">
              Voltar
            </a>
            <button type="submit" class="ht-btn-primary">
              Salvar Alterações
            </button>
          </div>
        </form>
      </section>
    </div>
  </div>
</x-layout>
