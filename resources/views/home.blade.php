<x-layout title="Início">
  <div class="mx-auto flex min-h-[75vh] max-w-4xl flex-col items-center justify-center px-4 py-16 text-center sm:px-6">
    <h1 class="max-w-2xl text-3xl font-bold tracking-tight text-ink sm:text-5xl">
      Veja seus hábitos ganharem <span class="text-blu6 dark:text-blu4">vida todos os dias</span>
    </h1>

    <p class="mt-4 max-w-xl text-base text-ink-soft sm:text-lg">
      Construa rotinas sólidas, acompanhe sua evolução diária e visualize seu histórico anual de consistência em um só lugar.
    </p>

    <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
      @auth
        <a href="{{ route('habits.index') }}" class="ht-btn-primary px-6 py-3 text-base">
          Acessar Meu Painel
        </a>
      @else
        <a href="{{ route('site.login') }}" class="ht-btn-primary px-6 py-3 text-base">
          Entrar na Conta
        </a>
        <a href="{{ route('site.register') }}" class="ht-btn-secondary px-6 py-3 text-base">
          Criar Conta Gratuita
        </a>
      @endauth
    </div>
  </div>
</x-layout>
