# Documentação Técnica — Habit Tracker

Índice completo da evolução arquitetural, visual, funcional e operacional do **Habit Tracker** dividida em 8 módulos:

1. [Módulo 1 — Fundação, Correção de Bugs, Segurança e Padrão PSR-4](modulo-01-fundacao-seguranca-psr4.md)
   - Correção da `HabitPolicy`, exclusão semântica, compatibilidade PSR-4 Linux/Windows, middlewares `guest`/`auth`, Rate Limiting (`throttle:5,1`), anti-enumeração de contas, índice composto `UNIQUE(user_id, name)` e HTML5 válido.
2. [Módulo 2 — Identidade Visual Autoral, Dark Mode e Fonte Local](modulo-02-identidade-visual-dark-mode.md)
   - Tipografia variável `IBM Plex Sans` `.woff2` auto-hospedada offline, paleta Slate + Azul com tokens semânticos no Tailwind CSS v4, Light/Dark Mode com script anti-FOUC, navbar responsiva e assinatura `<AlexNunes />`.
3. [Módulo 3 — Categorias/Cores nos Hábitos + Modal Nativo `<dialog>` de Exclusão](modulo-03-categorias-cores-modal-dialog.md)
   - Enums tipados (`HabitCategory` e `HabitColor`), badges semânticos nos cards/mapas anuais e modal acessível com `<dialog>` HTML5 nativo alertando sobre exclusão em cascata.
4. [Módulo 4 — Performance Eloquent (`withExists`), `HabitStatsService` e Indicadores no "Hoje"](modulo-04-performance-eloquent-habit-stats-service.md)
   - Eliminação de hidratação desnecessária com `withExists`, busca indexada $O(1)$ no mapa anual, camada `HabitStatsService` + DTO `DashboardStatsData` e KPIs diários (progresso, *streaks* e consistência 30d).
5. [Módulo 5 — Desbloqueio do Módulo "Calendário" Mensal Interativo](modulo-05-calendario-mensal-interativo.md)
   - Visão mensal navegável imune a *month overflow*, `HabitCalendarService` + `MonthlyCalendarData` e marcação retroativa validada com bloqueio de datas futuras (`ToggleHabitDateRequest`).
6. [Módulo 6 — Nova Landing Page, Conta Demo em 1 Clique e "Lembrar de Mim"](modulo-06-landing-page-conta-demo.md)
   - Landing Page autoral, `DemoSeeder` idempotente (~180 dias de histórico em lote), login Demo via `POST` em 1 clique e persistência segura de sessão com `remember_token`.
7. [Módulo 7 — Migração e Expansão Completa de Testes com Pest](modulo-07-migracao-expansao-testes-pest.md)
   - Suíte completa de testes Unitários e de Feature migrada e expandida para **Pest 5** com *Datasets* e matriz de isolamento entre usuários.
8. [Módulo 8 — MySQL Exclusivo, Pacote Portátil em Pasta Única e Documentação Final](modulo-08-mysql-exclusivo-pacote-portatil.md)
   - Paridade 100% MySQL (aplicação e `habit_tracker_test`), empacotamento portátil autocontido para Windows (`PHP + MySQL` em pasta única) e documentação consolidada.
9. [Módulo 9 — Blindagem Pré-Publicação (OWASP 2025 + LGPD + WCAG 2.2 + Backup)](modulo-09-hardening-pre-publicacao.md)
   - Cabeçalhos HTTP de segurança (`CSP`, `nosniff`, `frame-ancestors`, `HSTS`), `composer audit` zerado, páginas LGPD/Termos + exclusão de conta pelo titular, *Skip Link* WCAG 2.2, proteção anti-clique duplo, páginas de erro customizadas (`403`/`404`/`419`/`429`/`500`) e backup/restauração com hash `SHA-256`.
