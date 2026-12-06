<dialog
  id="confirm-delete-dialog"
  aria-labelledby="confirm-delete-title"
  aria-describedby="confirm-delete-description"
  class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-line bg-surface p-0 text-ink shadow-2xl backdrop:bg-slate-950/75 backdrop:backdrop-blur-xs"
>
  <div class="p-6">
    <div class="flex items-start gap-3.5">
      <div class="flex size-10 shrink-0 items-center justify-center rounded-xl border border-red2 bg-red1 text-red6">
        <x-icons.warning class="size-5" />
      </div>

      <div class="flex-1">
        <h2 id="confirm-delete-title" class="text-lg font-bold text-ink">
          Excluir hábito?
        </h2>

        <p id="confirm-delete-description" class="mt-1.5 text-sm leading-relaxed text-ink-soft">
          Tem certeza de que deseja excluir o hábito
          <strong id="confirm-delete-habit-name" class="font-bold text-ink"></strong>?
          Todo o histórico de dias concluídos deste hábito também será removido permanentemente.
        </p>
      </div>
    </div>

    <form id="confirm-delete-form" method="POST" action="" class="mt-6 flex items-center justify-end gap-2.5">
      @csrf
      @method('DELETE')

      <button
        type="button"
        data-dialog-cancel
        class="ht-btn-secondary px-4 py-2 text-sm"
      >
        Cancelar
      </button>

      <button
        type="submit"
        class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-lg bg-red6 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-red7 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red6"
      >
        <x-icons.trash class="size-4" />
        <span>Sim, excluir</span>
      </button>
    </form>
  </div>
</dialog>
