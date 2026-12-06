@php
  use App\Enums\HabitCategory;
  use App\Enums\HabitColor;

  $currentCategory = $habit->category instanceof HabitCategory ? $habit->category->value : (string) $habit->category;
  $currentColor = $habit->color instanceof HabitColor ? $habit->color->value : (string) $habit->color;

  $selectedCategory = old('category', $currentCategory ?: HabitCategory::Pessoal->value);
  $selectedColor = old('color', $currentColor ?: HabitColor::Blue->value);
@endphp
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
            Atualize o nome, a categoria ou a cor do hábito selecionado.
          </p>
        </div>

        <form action="{{ route('habits.update', $habit->id) }}" method="POST" class="flex flex-col gap-5">
          @csrf
          @method('PUT')

          {{-- NOME --}}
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

          {{-- CATEGORIA --}}
          <div class="flex flex-col gap-1.5">
            <label for="category" class="text-sm font-semibold text-ink">
              Categoria
            </label>
            <select
              id="category"
              name="category"
              class="w-full @error('category') !border-red6 @enderror"
            >
              @foreach (HabitCategory::cases() as $cat)
                <option value="{{ $cat->value }}" @selected($selectedCategory === $cat->value)>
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
