@php
  use App\Enums\HabitCategory;
  use App\Enums\HabitColor;
@endphp
@props(['habit'])

@php
  $category = $habit->category instanceof HabitCategory
      ? $habit->category
      : (HabitCategory::tryFrom((string) $habit->category) ?? HabitCategory::Pessoal);

  $color = $habit->color instanceof HabitColor
      ? $habit->color
      : (HabitColor::tryFrom((string) $habit->color) ?? HabitColor::Blue);
@endphp

<span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $color->badgeClasses() }}">
  <span class="size-2 rounded-full {{ $color->dotClasses() }}" aria-hidden="true"></span>
  <span>{{ $category->label() }}</span>
</span>
