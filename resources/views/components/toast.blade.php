@php
  $type = session()->has('success') ? 'success'
      : (session()->has('error') ? 'error'
      : 'warning');

  $message = session($type);

  $styles = [
    'success' => 'border-grn2 bg-grn1 text-grn7',
    'error' => 'border-red2 bg-red1 text-red7',
    'warning' => 'border-yel2 bg-yel1 text-yel8',
  ];
@endphp

@if (session()->has('success') || session()->has('error') || session()->has('warning'))
  <div
    id="toast"
    role="status"
    aria-live="polite"
    class="fixed right-4 bottom-5 z-50 flex max-w-sm items-center gap-3 rounded-xl border px-4 py-3 text-sm font-medium shadow-lg transition duration-200 sm:top-20 sm:right-6 sm:bottom-auto {{ $styles[$type] }}"
  >
    <x-dynamic-component :component="'icons.' . $type" />

    <p class="flex-1 leading-snug">
      {{ $message }}
    </p>

    <button
      type="button"
      data-toast-close
      aria-label="Fechar notificação"
      class="cursor-pointer rounded p-1 opacity-70 transition hover:opacity-100"
    >
      &times;
    </button>
  </div>
@endif
