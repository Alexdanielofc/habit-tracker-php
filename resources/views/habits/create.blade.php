@php
  use App\Enums\HabitCategory;
  use App\Enums\HabitColor;

  $selectedCategory = old('category', HabitCategory::Saude->value);
  $selectedColor = old('color', HabitColor::Emerald->value);
@endphp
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
            Defina o nome, a categoria e a cor visual para acompanhar sua evolução.
          </p>
        </div>

        <form action="{{ route('habits.store') }}" method="POST" class="flex flex-col gap-5">
          @csrf

          {{-- NOME --}}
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

          {{-- CATEGORIA --}}
          <div class="flex flex-col gap-1.5">
            <label for="category" class="text-sm font-semibold text-ink">
              Categoria
            </label>
            <select
              id="category"
              name="category"
              data-habit-category-select
              class="w-full @error('category') !border-red6 @enderror"
            >
              @foreach (HabitCategory::cases() as $cat)
                <option
                  value="{{ $cat->value }}"
                  data-default-color="{{ $cat->defaultColor()->value }}"
                  @selected($selectedCategory === $cat->value)
                >
                  {{ $cat->label() }}
                </option>
              @endforeach
            </select>
            @error('category')
              <p class="text-xs font-medium text-red6">
                {{ $message }}
              </p>
            @enderror
          </div>

          {{-- COR DO HÁBITO --}}
          <fieldset class="flex flex-col gap-2">
            <legend class="text-sm font-semibold text-ink">
              Cor de identificação
            </legend>
            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
              @foreach (HabitColor::cases() as $color)
                <label class="cursor-pointer">
                  <input
                    type="radio"
                    name="color"
                    value="{{ $color->value }}"
                    data-habit-color-radio
                    class="peer sr-only"
                    @checked($selectedColor === $color->value)
                  >
                  <span class="flex items-center gap-2 rounded-lg border border-line bg-surface px-3 py-2 text-xs font-semibold text-ink transition hover:bg-surface-2 {{ $color->ringClasses() }}">
                    <span class="size-3 shrink-0 rounded-full {{ $color->dotClasses() }}" aria-hidden="true"></span>
                    <span>{{ $color->label() }}</span>
                  </span>
                </label>
              @endforeach
            </div>
            @error('color')
              <p class="text-xs font-medium text-red6">
                {{ $message }}
              </p>
            @enderror
          </fieldset>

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
