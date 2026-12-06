<x-layout title="Início">
  <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16">
    {{-- HERO SECTION --}}
    <section class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
      {{-- COLUNA ESQUERDA: PROPOSTA DE VALOR + CTAS --}}
      <div class="flex flex-col items-start text-left lg:col-span-7">
        <h1 class="text-3xl font-bold tracking-tight text-ink sm:text-5xl sm:leading-[1.12]">
          Construa hábitos sólidos e visualize sua <span class="text-blu6 dark:text-blu4">consistência real</span>
        </h1>

        <p class="mt-4 max-w-xl text-base leading-relaxed text-ink-soft sm:text-lg">
          Gerencie sua rotina diária por categorias, acompanhe sequências de dias ativos, navegue pelo calendário mensal interativo e enxergue seu ano inteiro em mapas de contribuição estilo GitHub.
        </p>

        <div class="mt-8 flex flex-wrap items-center gap-3">
          @auth
            <a href="{{ route('habits.index') }}" class="ht-btn-primary px-6 py-3 text-base">
              Acessar Meu Painel
            </a>
            <a href="{{ route('habits.calendar') }}" class="ht-btn-secondary px-5 py-3 text-base">
              Abrir Calendário
            </a>
          @else
            <form action="{{ route('auth.demo') }}" method="POST">
              @csrf
              <button type="submit" class="ht-btn-primary px-6 py-3 text-base">
                Entrar com Conta Demo
              </button>
            </form>

            <a href="{{ route('site.register') }}" class="ht-btn-secondary px-5 py-3 text-base">
              Criar Conta
            </a>

            <a href="{{ route('site.login') }}" class="px-3 py-2 text-sm font-semibold text-ink-soft transition hover:text-accent">
              Já tenho conta &rarr;
            </a>
          @endauth
        </div>

        @guest
          <p class="mt-3 text-xs text-ink-soft">
            A Conta Demo entra em 1 clique com 6 meses de histórico realista já preenchido.
          </p>
        @endguest
      </div>

      {{-- COLUNA DIREITA: PRÉVIA REAL DA INTERFACE --}}
      <div class="lg:col-span-5">
        <div class="ht-card p-5" aria-hidden="true">
          <div class="mb-4 flex items-center justify-between border-b border-line pb-3">
            <div>
              <p class="text-xs font-semibold uppercase tracking-wider text-accent">Painel Hoje</p>
              <p class="text-sm font-bold text-ink">Resumo de Consistência</p>
            </div>
            <span class="rounded-full border border-yel2 bg-yel1 px-2.5 py-0.5 text-xs font-bold text-yel8">
              🔥 18 dias
            </span>
          </div>

          {{-- MINI BARRA DE PROGRESSO --}}
          <div class="mb-4 rounded-xl border border-line bg-surface-2/60 p-3.5">
            <div class="flex items-center justify-between text-xs font-semibold">
              <span class="text-ink-soft">Progresso Diário</span>
              <span class="font-mono text-ink">4/5 &bull; 80%</span>
            </div>
            <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-surface">
              <div class="h-full w-4/5 rounded-full bg-blu6 dark:bg-blu5"></div>
            </div>
          </div>

          {{-- MINI LISTA DE HÁBITOS CATEGORIZADOS --}}
          <div class="flex flex-col gap-2">
            <div class="flex items-center justify-between rounded-lg border border-grn6/35 bg-grn1/45 px-3 py-2 text-xs">
              <span class="font-semibold text-ink-soft line-through">Beber 2L de água</span>
              <span class="inline-flex items-center gap-1 rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 font-semibold text-emerald-700 dark:border-emerald-800/70 dark:bg-emerald-950/60 dark:text-emerald-300">
                <span class="size-1.5 rounded-full bg-emerald-500"></span>Saúde
              </span>
            </div>

            <div class="flex items-center justify-between rounded-lg border border-grn6/35 bg-grn1/45 px-3 py-2 text-xs">
              <span class="font-semibold text-ink-soft line-through">Estudar PHP e Laravel</span>
              <span class="inline-flex items-center gap-1 rounded-full border border-blue-200 bg-blue-50 px-2 py-0.5 font-semibold text-blue-700 dark:border-blue-800/70 dark:bg-blue-950/60 dark:text-blue-300">
                <span class="size-1.5 rounded-full bg-blue-500"></span>Estudos
              </span>
            </div>

            <div class="flex items-center justify-between rounded-lg border border-line bg-surface px-3 py-2 text-xs">
              <span class="font-semibold text-ink">Registrar gastos do dia</span>
              <span class="inline-flex items-center gap-1 rounded-full border border-amber-200 bg-amber-50 px-2 py-0.5 font-semibold text-amber-800 dark:border-amber-800/70 dark:bg-amber-950/60 dark:text-amber-300">
                <span class="size-1.5 rounded-full bg-amber-500"></span>Finanças
              </span>
            </div>
          </div>

          {{-- MINI MAPA ESTILO GITHUB --}}
          <div class="mt-4 border-t border-line pt-3">
            <div class="mb-2 flex items-center justify-between text-[0.7rem] font-medium text-ink-soft">
              <span>Mapa Anual de Contribuições</span>
              <span class="font-mono text-accent">Consistência 84%</span>
            </div>
            <div class="grid grid-cols-14 gap-1">
              @php
                $pattern = [1,1,0,1,1,1,1,0,1,1,1,0,1,1, 1,0,1,1,1,1,0,1,1,1,1,1,0,1];
              @endphp
              @foreach ($pattern as $cell)
                <span
                  @class([
                    'h-2.5 rounded-[2px]',
                    'bg-blu6 dark:bg-blu5' => $cell === 1,
                    'bg-slate-200 dark:bg-slate-800' => $cell === 0,
                  ])
                ></span>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </section>

    {{-- SEÇÃO DE RECURSOS REAIS --}}
    <section aria-labelledby="features-heading" class="mt-16 border-t border-line pt-12">
      <div class="mb-8 max-w-2xl">
        <h2 id="features-heading" class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">
          Tudo o que você precisa para manter o ritmo
        </h2>
        <p class="mt-2 text-sm text-ink-soft sm:text-base">
          Ferramentas pensadas para dar visibilidade imediata ao seu progresso diário, mensal e anual.
        </p>
      </div>

      <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <article class="ht-card p-5">
          <div class="mb-3 inline-flex size-9 items-center justify-center rounded-lg bg-blu1 font-mono text-sm font-bold text-blu6 dark:text-blu3">
            01
          </div>
          <h3 class="text-base font-bold text-ink">
            Streaks &amp; Progresso
          </h3>
          <p class="mt-1.5 text-sm leading-relaxed text-ink-soft">
            Acompanhe sua barra diária, sequência atual de dias seguidos, recorde histórico e consistência nos últimos 30 dias.
          </p>
        </article>

        <article class="ht-card p-5">
          <div class="mb-3 inline-flex size-9 items-center justify-center rounded-lg bg-blu1 font-mono text-sm font-bold text-blu6 dark:text-blu3">
            02
          </div>
          <h3 class="text-base font-bold text-ink">
            Mapa Anual estilo GitHub
          </h3>
          <p class="mt-1.5 text-sm leading-relaxed text-ink-soft">
            Visualize os 365 dias do ano de cada hábito com a cor personalizada escolhida e contagem anual de conclusões.
          </p>
        </article>

        <article class="ht-card p-5">
          <div class="mb-3 inline-flex size-9 items-center justify-center rounded-lg bg-blu1 font-mono text-sm font-bold text-blu6 dark:text-blu3">
            03
          </div>
          <h3 class="text-base font-bold text-ink">
            Calendário Mensal
          </h3>
          <p class="mt-1.5 text-sm leading-relaxed text-ink-soft">
            Navegue entre meses, inspecione o resumo de cada dia e registre hábitos passados com proteção contra datas futuras.
          </p>
        </article>

        <article class="ht-card p-5">
          <div class="mb-3 inline-flex size-9 items-center justify-center rounded-lg bg-blu1 font-mono text-sm font-bold text-blu6 dark:text-blu3">
            04
          </div>
          <h3 class="text-base font-bold text-ink">
            Categorias &amp; Cores
          </h3>
          <p class="mt-1.5 text-sm leading-relaxed text-ink-soft">
            Separe metas de Saúde, Estudos, Trabalho, Finanças e Pessoal com badges semânticos em modo claro e escuro.
          </p>
        </article>
      </div>
    </section>
  </div>
</x-layout>
