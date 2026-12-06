<x-layout title="Criar Conta">
  <div class="mx-auto max-w-md px-4 py-12 sm:px-6">
    <section class="ht-card p-6 sm:p-8">
      <div class="mb-6">
        <h1 class="text-2xl font-bold tracking-tight text-ink">
          Crie sua conta
        </h1>
        <p class="mt-1 text-sm text-ink-soft">
          Preencha os dados abaixo para começar a acompanhar seus hábitos.
        </p>
      </div>

      <form action="{{ route('auth.register') }}" method="POST" class="flex flex-col gap-4">
        @csrf

        <div class="flex flex-col gap-1.5">
          <label for="name" class="text-sm font-semibold text-ink">
            Nome completo
          </label>
          <input
            id="name"
            type="text"
            name="name"
            value="{{ old('name') }}"
            placeholder="Seu nome"
            autocomplete="name"
            class="w-full @error('name') !border-red6 @enderror"
          >
          @error('name')
            <p class="text-xs font-medium text-red6">
              {{ $message }}
            </p>
          @enderror
        </div>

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
            placeholder="Mínimo de 6 caracteres"
            autocomplete="new-password"
            class="w-full @error('password') !border-red6 @enderror"
          >
          @error('password')
            <p class="text-xs font-medium text-red6">
              {{ $message }}
            </p>
          @enderror
        </div>

        <div class="flex flex-col gap-1.5">
          <label for="password_confirmation" class="text-sm font-semibold text-ink">
            Confirme sua senha
          </label>
          <input
            id="password_confirmation"
            type="password"
            name="password_confirmation"
            placeholder="Repita a senha"
            autocomplete="new-password"
            class="w-full @error('password_confirmation') !border-red6 @enderror"
          >
        </div>

        <button type="submit" class="ht-btn-primary mt-2 w-full py-2.5">
          Criar Conta
        </button>

        <p class="mt-2 text-center text-sm text-ink-soft">
          Já possui uma conta?
          <a href="{{ route('site.login') }}" class="font-semibold text-accent hover:underline">
            Fazer login
          </a>
        </p>
      </form>
    </section>
  </div>
</x-layout>
