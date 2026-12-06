# Módulo 7 — Migração e Expansão Completa de Testes com Pest

## Objetivo
Substituir as classes verbosas do PHPUnit pela sintaxe funcional expressiva do **Pest 5** (`pestphp/pest ^5.3` + `pestphp/pest-plugin-laravel ^5.0`), organizando os testes por **domínios de negócio** e expandindo a cobertura de **Unit** e **Feature Tests** em alinhamento com o padrão adotado no **Site Gerencial**.

---

## Alterações Realizadas

### 1. Configuração do Pest 5
- **`composer.json`:** substituído `phpunit/phpunit` por `pestphp/pest` (`^5.3`) e `pestphp/pest-plugin-laravel` (`^5.0`).
- **`tests/Pest.php`:** vinculado `TestCase::class` + `RefreshDatabase::class` automaticamente em `tests/Feature` e `TestCase::class` em `tests/Unit`.

### 2. Suíte de Testes Unitários (`tests/Unit/`)
- **`HabitEnumsTest.php`:** valida todos os casos de `HabitCategory` e `HabitColor` com *Datasets* (`->with(...)`), rótulos em Português, cores sugeridas e classes Light/Dark Mode.
- **`HabitStatsAlgorithmTest.php`:** valida casos de borda matemáticos de `calculateCurrentStreak()`, `calculateBestStreak()` (virada de ano, hoje aberto com ontem concluído, blocos disjuntos) e `Habit::generateYearGrid()` em anos regulares (365 dias) e bissextos (366 dias).

### 3. Suíte de Testes de Feature por Domínio (`tests/Feature/`)
- **`AuthAndSecurityTest.php`:** cadastro com hash de senha, login, logout, anti-enumeração de e-mail, persistência de `"Lembrar de mim"` (`remember_token` + cookie recaller), redirecionamentos `guest`/`auth` com *Datasets* e Rate Limiting (`throttle:5,1` -> `HTTP 429`).
- **`HabitCrudAndValidationTest.php`:** criação, edição, exclusão com remoção em cascata dos `habit_logs`, unicidade composta `(user_id, name)` entre usuários distintos vs mesmo usuário, *Datasets* de validação do `HabitRequest`, toggle diário, histórico anual e renderização do `<dialog>` nativo de exclusão.
- **`HabitPolicyIsolationTest.php`:** matriz completa de segurança garantindo `403 Forbidden` quando o Usuário B tenta editar, atualizar, excluir ou alternar hábitos do Usuário A (no painel ou no calendário), além da ausência de vazamento em todas as listagens.
- **`DashboardStatsAndPerformanceTest.php`:** comprova o uso de `withExists` sem hidratar a relação `habitLogs`, limite enxuto de queries SQL e precisão dos KPIs de progresso diário, streaks e consistência de 30 dias.
- **`HabitCalendarTest.php`:** navegação mensal destravada, imunidade a *month overflow* em dias `31`, marcação/desmarcação retroativa e bloqueio de datas futuras.
- **`LandingAndDemoAccountTest.php`:** fonte `IBM Plex Sans` `.woff2` local sem Google Fonts, script anti-FOUC, Dark Mode, assinatura `<AlexNunes />`, idempotência do `DemoSeeder` e login Demo em 1 clique.
