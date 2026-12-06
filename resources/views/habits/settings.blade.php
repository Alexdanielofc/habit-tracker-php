@php
  use Database\Seeders\DemoSeeder;

  $isDemoUser = auth()->user()?->email === DemoSeeder::DEMO_EMAIL;
@endphp
<x-layout title="Gerenciar Hábitos">
  <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6">
    <x-navbar />

    <div class="mb-6 flex flex-col gap-1">
      <span class="text-xs font-semibold uppercase tracking-wider text-accent">
        Configurações
      </span>
      <x-title class="!normal-case">
        Gerenciar Hábitos
      </x-title>
    </div>

    <ul class="flex flex-col gap-3">
      @forelse ($habits as $item)
        <li class="ht-card flex flex-wrap items-center justify-between gap-3 px-4 py-3.5">
          <div class="flex flex-wrap items-center gap-2.5">
            <p class="font-semibold text-ink">
              {{ $item->name }}
            </p>
            <x-habit-badge :habit="$item" />
          </div>

          <div class="flex shrink-0 items-center gap-2">
            {{-- EDITAR --}}
            <a
              href="{{ route('habits.edit', $item) }}"
              title="Editar hábito"
              aria-label="Editar {{ $item->name }}"
              class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-line bg-surface-2 text-ink-soft transition hover:border-blu4 hover:text-accent"
            >
              <x-icons.pen />
            </a>

            {{-- ABRIR MODAL NATIVO DE EXCLUSÃO --}}
            <button
              type="button"
              data-delete-habit
              data-habit-name="{{ $item->name }}"
              data-delete-url="{{ route('habits.destroy', $item) }}"
              title="Excluir hábito"
              aria-label="Excluir {{ $item->name }}"
              class="inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-lg border border-red2 bg-red1 text-red6 transition hover:bg-red2/60"
            >
              <x-icons.trash />
            </button>
          </div>
        </li>
      @empty
        <li class="ht-card flex flex-col items-center justify-center gap-3 p-8 text-center">
          <p class="text-base font-medium text-ink-soft">
            Você ainda não cadastrou nenhum hábito para gerenciar.
          </p>
          <a href="{{ route('habits.create') }}" class="ht-btn-primary">
            + Cadastrar novo hábito
          </a>
        </li>
      @endforelse
    </ul>

    {{-- SEÇÃO DE PRIVACIDADE E ELIMINAÇÃO DE DADOS (LGPD ART. 18) --}}
    <section aria-labelledby="lgpd-account-heading" class="mt-12 border-t border-line pt-8">
      <div class="ht-card border-red2/80 p-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
          <div>
            <span class="text-xs font-semibold uppercase tracking-wider text-red6">
              Privacidade &bull; LGPD (Art. 18, VI)
            </span>
            <h2 id="lgpd-account-heading" class="mt-1 text-lg font-bold text-ink">
              Excluir minha conta e todos os meus dados
            </h2>
            <p class="mt-1 max-w-xl text-sm text-ink-soft">
              Remove permanentemente seu cadastro, todos os hábitos criados e todo o histórico de conclusões do banco de dados. Esta ação não pode ser desfeita.
            </p>
          </div>

          @if ($isDemoUser)
            <span class="shrink-0 rounded-lg border border-yel2 bg-yel1 px-3.5 py-2 text-xs font-semibold text-yel8">
              Conta Demo protegida
            </span>
          @else
            <button
              type="button"
              data-open-delete-account
              class="inline-flex shrink-0 cursor-pointer items-center justify-center gap-2 rounded-lg border border-red2 bg-red1 px-4 py-2.5 text-sm font-semibold text-red7 transition hover:bg-red2/60"
            >
              <x-icons.trash class="size-4" />
              <span>Excluir minha conta</span>
            </button>
          @endif
        </div>
      </div>
    </section>
  </div>

  <x-confirm-delete-modal />

  @if (! $isDemoUser)
    <dialog
      id="confirm-delete-account-dialog"
      aria-labelledby="delete-account-title"
      aria-describedby="delete-account-desc"
      @if ($errors->deleteAccount->any()) data-open-on-load @endif
      class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-line bg-surface p-0 text-ink shadow-2xl backdrop:bg-slate-950/75 backdrop:backdrop-blur-xs"
    >
      <div class="p-6">
        <h2 id="delete-account-title" class="text-lg font-bold text-ink">
          Confirmar exclusão permanente da conta
        </h2>
        <p id="delete-account-desc" class="mt-1.5 text-sm leading-relaxed text-ink-soft">
          Digite sua senha atual para confirmar a exclusão definitiva da sua conta e de todos os seus hábitos e registros.
        </p>

        <form action="{{ route('account.destroy') }}" method="POST" class="mt-5 flex flex-col gap-4">
          @csrf
          @method('DELETE')

          <div class="flex flex-col gap-1.5">
            <label for="delete_account_password" class="text-sm font-semibold text-ink">
              Sua senha atual
            </label>
            <input
              id="delete_account_password"
              type="password"
              name="password"
              placeholder="••••••••"
              autocomplete="current-password"
              @if ($errors->deleteAccount->has('password')) aria-invalid="true" @endif
              class="w-full @if ($errors->deleteAccount->has('password')) !border-red6 @endif"
            >
            @if ($errors->deleteAccount->has('password'))
              <p class="text-xs font-medium text-red6">
                {{ $errors->deleteAccount->first('password') }}
              </p>
            @endif
          </div>

          <div class="mt-2 flex items-center justify-end gap-2.5">
            <button type="button" data-account-dialog-cancel class="ht-btn-secondary px-4 py-2 text-sm">
              Cancelar
            </button>
            <button
              type="submit"
              data-loading-text="Excluindo..."
              class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-lg bg-red6 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-red7"
            >
              <x-icons.trash class="size-4" />
              <span>Excluir conta definitivamente</span>
            </button>
          </div>
        </form>
      </div>
    </dialog>
  @endif
</x-layout>
