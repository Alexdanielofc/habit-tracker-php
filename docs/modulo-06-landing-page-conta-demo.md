# Módulo 6 — Nova Landing Page + Botão "Entrar com Conta Demo" em 1 Clique

## Objetivo
Renovar a página inicial pública apresentando os recursos reais construídos no **Habit Tracker** (*Streaks*, *Mapa Anual estilo GitHub*, *Calendário Mensal* e *Categorias/Cores*) e disponibilizar um acesso imediato de demonstração em **1 clique** com dados históricos realistas via `DemoSeeder` idempotente.

---

## Alterações Realizadas

### 1. `DemoSeeder` Rico e Idempotente
- **Arquivos:**
  - `database/seeders/DemoSeeder.php`
  - `database/seeders/DatabaseSeeder.php` (também corrigido `userSeeder::class` -> `UserSeeder::class` para conformidade PSR-4)
- **Dados gerados (`demo@habittracker.local` — `Visitante Demo`):**
  - 5 hábitos cobrindo todas as 5 categorias e 5 cores (`Beber 2L de água`, `Estudar PHP e Laravel (45 min)`, `Planejar prioridades do dia`, `Registrar gastos e orçamento` e `Ler 15 páginas de um livro`).
  - ~180 dias de histórico realista inserido em lotes com `insertOrIgnore()` (execução rápida em milissegundos e 100% idempotente).
  - Estado inicial calibrado com **3 de 5 hábitos concluídos hoje (`60%`)** e streaks ativas (até 18 dias seguidos), permitindo ao visitante marcar os 2 restantes ao vivo e ver a barra atingir `100%`.

### 2. Autenticação Demo em 1 Clique (`POST /login/demo`)
- **Arquivos:**
  - `routes/web.php` (`auth.demo`, protegido por `guest` e `throttle:10,1`)
  - `app/Http/Controllers/Auth/LoginController.php` (`demo()`)
- **Comportamento:**
  - Realiza autenticação via `POST` com `@csrf` e regeneração de sessão (`$request->session()->regenerate()`).
  - Auto-provisiona os dados da conta Demo caso o banco ainda esteja vazio, garantindo funcionamento sem erro em qualquer ambiente recém-instalado.

### 3. Nova Landing Page e Acesso Rápido no Login
- **Arquivos:**
  - `resources/views/home.blade.php`
  - `resources/views/login.blade.php`
- **Interface:**
  - *Hero section* em duas colunas com proposta de valor direta, botão primário **Entrar com Conta Demo** em 1 clique e mockup fiel em HTML/CSS adaptável a Light/Dark Mode.
  - Seção de destaque com os 4 pilares funcionais do sistema.
  - Botão **Entrar com Conta Demo** adicionado também na tela de Login para acesso sem fricção.

### 4. "Lembrar de Mim" (Sessão Persistente com `remember_token`)
- **Arquivos:**
  - `database/migrations/2026_12_06_154600_add_remember_token_to_users_table.php`
  - `app/Models/User.php`
  - `app/Http/Requests/LoginRequest.php`
  - `app/Http/Controllers/Auth/LoginController.php`
  - `resources/views/login.blade.php`
- **Comportamento:**
  - Adicionada a coluna `remember_token` na tabela `users`.
  - Quando o usuário marca **"Lembrar de mim neste dispositivo"**, `Auth::attempt($credentials, true)` grava o token no banco e emite o cookie criptografado de longa duração (`remember_web_*`), mantendo o acesso mesmo após expiração da sessão comum até que o usuário clique explicitamente em **Sair**.

---

## Cobertura de Testes Automatizados
- `tests/Feature/ModuleSixLandingAndDemoTest.php`: verifica renderização da nova Home e do botão Demo, idempotência do `DemoSeeder` (sem duplicar registros em execuções repetidas) e fluxo completo de login Demo em 1 clique.
