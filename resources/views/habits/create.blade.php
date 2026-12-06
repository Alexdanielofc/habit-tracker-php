<x-layout title="Novo Hábito">
  <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6">
    <x-navbar />

    <div class="mx-auto max-w-lg">
      <section class="ht-card p-6 sm:p-8">
        <div class="mb-6">
          <h1 class="text-2xl font-bold tracking-tight text-ink">
            Cadastrar novo hábito
          </h1>
          <p class="mt-1 text-sm text-ink-soft">
            Defina uma meta diária clara e objetiva para acompanhar sua evolução.
          </p>
        </div>

        <form action="{{ route('habits.store') }}" method="POST" class="flex flex-col gap-5">
          @csrf

          <div class="flex flex-col gap-1.5">
            <label for="name" class="text-sm font-semibold text-ink">
              Nome do hábito
            </label>
            <input
              id="name"
              type="text"
              name="name"
              value="{{ old('name') }}"
              placeholder="Ex.: Beber 2L de água"
              autofocus
              class="w-full @error('name') !border-red6 @enderror"
            >

            @error('name')
              <p class="text-xs font-medium text-red6">
                {{ $message }}
              </p>
            @enderror
          </div>

          <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('habits.index') }}" class="ht-btn-secondary">
              Cancelar
            </a>
            <button type="submit" class="ht-btn-primary">
              Cadastrar Hábito
            </button>
          </div>
        </form>
      </section>
    </div>
  </div>
</x-layout>
