<x-layout title="Entrar">
  <div class="mx-auto max-w-md px-4 py-12 sm:px-6">
    <section class="ht-card p-6 sm:p-8">
      <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-ink">
          Entrar na sua conta
        </h1>
        <p class="mt-1 text-sm text-ink-soft">
          Insira seus dados para acessar seus hábitos diários.
        </p>
      </div>

      <form action="{{ route('auth.login') }}" method="POST" class="flex flex-col gap-4">
        @csrf

        <div class="flex flex-col gap-1.5">
          <label for="email" class="text-sm font-semibold text-ink">
            E-mail
          </label>
          <input
            id="email"
            type="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="seu@email.com"
            autocomplete="email"
            @error('email') aria-invalid="true" @enderror
            class="w-full @error('email') !border-red6 @enderror"
          >
          @error('email')
            <p class="text-xs font-medium text-red6">
              {{ $message }}
            </p>
          @enderror
        </div>

        <div class="flex flex-col gap-1.5">
          <label for="password" class="text-sm font-semibold text-ink">
            Senha
          </label>
          <input
            id="password"
            type="password"
            name="password"
            placeholder="••••••••"
            autocomplete="current-password"
            @error('password') aria-invalid="true" @enderror
            class="w-full @error('password') !border-red6 @enderror"
          >
          @error('password')
            <p class="text-xs font-medium text-red6">
              {{ $message }}
            </p>
          @enderror
        </div>

        <label for="remember" class="inline-flex w-fit cursor-pointer items-center gap-2.5 select-none">
          <input
            id="remember"
            type="checkbox"
            name="remember"
            value="1"
            @checked(old('remember'))
            class="size-4 cursor-pointer rounded border-line accent-blu6"
          >
          <span class="text-sm font-medium text-ink-soft">
            Lembrar de mim neste dispositivo
          </span>
        </label>

        <button type="submit" class="ht-btn-primary mt-1 w-full py-2.5">
          Entrar
        </button>
      </form>

      {{-- ACESSO RÁPIDO EM 1 CLIQUE COM CONTA DEMO --}}
      <div class="my-5 flex items-center gap-3">
        <span class="h-px flex-1 bg-line"></span>
        <span class="text-xs font-medium text-ink-soft">ou teste em 1 clique</span>
        <span class="h-px flex-1 bg-line"></span>
      </div>

      <form action="{{ route('auth.demo') }}" method="POST">
        @csrf
        <button type="submit" class="ht-btn-secondary w-full py-2.5">
          Entrar com Conta Demo
        </button>
      </form>

      <p class="mt-5 text-center text-sm text-ink-soft">
        Ainda não tem uma conta?
        <a href="{{ route('site.register') }}" class="font-semibold text-accent hover:underline">
          Cadastre-se agora
        </a>
      </p>
    </section>
  </div>
</x-layout>
