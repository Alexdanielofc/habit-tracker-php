@props([
  'title' => null,
  'description' => 'Habit Tracker — Gerencie hábitos diários por categorias, acompanhe sequências (streaks), calendário mensal interativo e mapa anual estilo GitHub.',
])
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="{{ $description }}">
  <title>{{ $title ? $title . ' | ' . config('app.name') : config('app.name') }}</title>

  {{-- Preload da fonte variável auto-hospedada --}}
  <link rel="preload" href="{{ asset('fonts/ibm-plex-sans-latin-400-700.woff2') }}" as="font" type="font/woff2" crossorigin>

  {{-- Favicons & Manifest --}}
  <link rel="apple-touch-icon" sizes="57x57" href="{{ asset('apple-icon-57x57.png') }}">
  <link rel="apple-touch-icon" sizes="60x60" href="{{ asset('apple-icon-60x60.png') }}">
  <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('apple-icon-72x72.png') }}">
  <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('apple-icon-76x76.png') }}">
  <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('apple-icon-114x114.png') }}">
  <link rel="apple-touch-icon" sizes="120x120" href="{{ asset('apple-icon-120x120.png') }}">
  <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('apple-icon-144x144.png') }}">
  <link rel="apple-touch-icon" sizes="152x152" href="{{ asset('apple-icon-152x152.png') }}">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-icon-180x180.png') }}">
  <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('android-icon-192x192.png') }}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
  <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('favicon-96x96.png') }}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
  <link rel="manifest" href="{{ asset('manifest.json') }}">
  <meta name="msapplication-TileColor" content="#0f172a">
  <meta name="msapplication-TileImage" content="{{ asset('ms-icon-144x144.png') }}">
  <meta name="theme-color" content="#0f172a">

  {{-- Script síncrono anti-FOUC para Light/Dark Mode --}}
  <script>
    try {
      var storedTheme = localStorage.getItem('theme');
      var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
      var activeTheme = storedTheme || (prefersDark ? 'dark' : 'light');
      if (activeTheme === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
      }
    } catch (e) {}
  </script>

  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col font-sans text-ink antialiased">
  {{-- SKIP LINK DE ACESSIBILIDADE POR TECLADO (WCAG 2.2 / ABNT NBR 17225) --}}
  <a
    href="#conteudo-principal"
    class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-blu6 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white focus:shadow-lg focus:outline-2 focus:outline-offset-2 focus:outline-blu3"
  >
    Pular para o conteúdo principal
  </a>

  {{-- HEADER --}}
  <x-header />

  <main id="conteudo-principal" tabindex="-1" class="flex-1 focus:outline-none">
    {{ $slot }}
  </main>

  {{-- FOOTER --}}
  <x-footer />

  {{-- TOAST --}}
  <x-toast />

</body>
</html>
