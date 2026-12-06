<x-layout title="Aviso de Privacidade (LGPD)" description="Saiba quais dados mínimos o Habit Tracker coleta, como os protege e como excluir sua conta a qualquer momento.">
  <div class="mx-auto max-w-3xl px-4 py-12 sm:px-6">
    <article class="ht-card p-6 sm:p-10">
      <span class="text-xs font-semibold uppercase tracking-wider text-accent">
        Transparência &bull; Lei nº 13.709/2018 (LGPD)
      </span>
      <h1 class="mt-1 text-2xl font-bold tracking-tight text-ink sm:text-3xl">
        Aviso de Privacidade
      </h1>
      <p class="mt-2 text-xs text-ink-soft">
        Última atualização: Dezembro de 2026
      </p>

      <div class="mt-6 flex flex-col gap-6 text-sm leading-relaxed text-ink-soft">
        <section>
          <h2 class="text-base font-bold text-ink">1. Minimização e Dados Coletados</h2>
          <p class="mt-1.5">
            O <strong>Habit Tracker</strong> adota o princípio de coleta mínima necessária (<em>Privacy by Design</em>). Coletamos apenas os dados informados diretamente por você para funcionamento da conta:
          </p>
          <ul class="mt-2 list-disc space-y-1 pl-5">
            <li><strong>Dados cadastrais:</strong> nome e endereço de e-mail (execução do serviço solicitado pelo titular — Art. 7º, V da LGPD).</li>
            <li><strong>Credencial de acesso:</strong> senha armazenada exclusivamente sob hash criptográfico unidirecional (<code>bcrypt</code>), jamais em texto puro.</li>
            <li><strong>Dados de uso da rotina:</strong> nomes, categorias, cores e datas de conclusão dos hábitos cadastrados por você.</li>
          </ul>
        </section>

        <section>
          <h2 class="text-base font-bold text-ink">2. Cookies e Armazenamento Local</h2>
          <p class="mt-1.5">
            Utilizamos <strong>exclusivamente cookies estritamente necessários</strong> de sessão, proteção contra CSRF e, quando solicitado por você, o cookie criptografado de permanência conectado (<em>"Lembrar de mim"</em>), além da chave <code>theme</code> no <code>localStorage</code> para lembrar sua preferência entre modo claro e escuro.
          </p>
          <p class="mt-1.5">
            <strong>Não utilizamos cookies publicitários, pixels de rastreamento, Google Fonts externo ou analytics de terceiros.</strong>
          </p>
        </section>

        <section>
          <h2 class="text-base font-bold text-ink">3. Isolamento e Segurança</h2>
          <p class="mt-1.5">
            Cada hábito e histórico pertence exclusivamente ao titular autenticado, protegido por políticas de autorização no servidor (<code>HabitPolicy</code>), limitação de tentativas de login (<em>Rate Limiting</em>) e cabeçalhos HTTP de segurança. Na versão portátil para Windows, 100% do banco de dados permanece localmente no computador do próprio usuário.
          </p>
        </section>

        <section>
          <h2 class="text-base font-bold text-ink">4. Direitos do Titular e Eliminação Imediata (Art. 18 da LGPD)</h2>
          <p class="mt-1.5">
            Você pode consultar, corrigir ou excluir qualquer hábito individualmente a qualquer momento, bem como exercer a <strong>eliminação completa e imediata da sua conta e de todo o seu histórico</strong> diretamente no menu <strong>Gerenciar Hábitos &rarr; Excluir minha conta</strong>. Para dúvidas adicionais, entre em contato pelo portfólio oficial listado no rodapé.
          </p>
        </section>
      </div>
    </article>
  </div>
</x-layout>
