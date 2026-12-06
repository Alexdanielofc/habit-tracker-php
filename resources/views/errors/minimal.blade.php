<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title') | {{ config('app.name', 'Habit Tracker') }}</title>
  <link rel="preload" href="{{ asset('fonts/ibm-plex-sans-latin-400-700.woff2') }}" as="font" type="font/woff2" crossorigin>
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
  <script>
    try {
      var storedTheme = localStorage.getItem('theme');
      var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
      if ((storedTheme || (prefersDark ? 'dark' : 'light')) === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
      }
    } catch (e) {}
  </script>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col font-sans text-ink antialiased">
  <main id="conteudo-principal" class="mx-auto flex flex-1 max-w-xl flex-col items-center justify-center px-4 py-16 text-center sm:px-6">
    <section class="ht-card w-full p-8 sm:p-10">
      <span class="inline-flex rounded-lg bg-blu1 px-3 py-1 font-mono text-sm font-bold text-blu6 dark:text-blu3">
        Erro @yield('code')
      </span>

      <h1 class="mt-4 text-2xl font-bold tracking-tight text-ink sm:text-3xl">
        @yield('heading')
      </h1>

      <p class="mt-3 text-sm leading-relaxed text-ink-soft sm:text-base">
        @yield('message')
      </p>

      <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
        @yield('actions')
      </div>
    </section>
  </main>
</body>
</html>
