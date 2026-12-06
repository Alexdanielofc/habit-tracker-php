# Módulo 1 — Fundação, Correção de Bugs, Segurança e Padrão PSR-4

## Objetivo
Estabilizar a base arquitetural e de segurança do **Habit Tracker** corrigindo falhas de autorização, inconsistências de PSR-4 (case-sensitivity entre Windows e Linux), rotas com erro de digitação, enumeração de contas no login e estrutura HTML inválida no layout principal.

---

## Alterações Realizadas

### 1. Autorização e Feedback na Exclusão de Hábitos
- **Arquivo:** `app/Http/Controllers/HabitController.php`
- **O que mudou:**
  - No método `destroy()`, a verificação de permissão foi alterada de `$this->authorize('update', $habit)` para `$this->authorize('delete', $habit)`, respeitando a semântica da `HabitPolicy`.
  - A chave da mensagem flash após exclusão bem-sucedida foi corrigida de `error` para `success` (`Hábito deletado com sucesso!`), alinhando o comportamento do Toast com o teste de feature existente.

### 2. Correção de IDOR na `HabitPolicy`
- **Arquivo:** `app/Policies/HabitPolicy.php`
- **O que mudou:**
  - O método `view(User $user, Habit $habit)` deixou de retornar `true` fixo e passou a validar `$user->id === $habit->user_id`, impedindo acesso indevido entre usuários distintos.
  - Booleanos padronizados em minúsculo (`true`) conforme PSR-12.

### 3. Padronização PSR-4 (Compatibilidade Windows / Linux)
- **Arquivos:**
  - `app/Http/Controllers/RegisterController.php`
  - `database/seeders/UserSeeder.php`
  - `app/Http/Controllers/SiteController.php` (renomeado de `siteController.php`)
- **O que mudou:**
  - Corrigido o namespace `App\models\User` para `App\Models\User`.
  - Renomeado o arquivo e a classe `siteController` para `SiteController`.

### 4. Rotas, Middlewares e Segurança de Autenticação
- **Arquivos:**
  - `routes/web.php`
  - `bootstrap/app.php`
  - `app/Http/Controllers/Auth/LoginController.php`
  - `resources/views/login.blade.php`
- **O que mudou:**
  - Padronizadas todas as chamadas estáticas `Route::` em `routes/web.php`.
  - Corrigida a URI `/dashboard/habits/{habit}/toglle` para `/dashboard/habits/{habit}/toggle` (mantendo a rota nomeada `habit.toggle`).
  - Rotas públicas de autenticação (`/login` e `/register`) agrupadas sob `middleware(['guest'])`, com redirecionamentos explícitos configurados em `bootstrap/app.php` (`redirectGuestsTo` -> `site.login` e `redirectUsersTo` -> `habits.index`).
  - Adicionado Rate Limiting `throttle:5,1` no endpoint `POST /login` para proteção contra ataques de força bruta.
  - Substituídas as mensagens separadas de erro no login por mensagem única e genérica (`As credenciais informadas não conferem.`) com `onlyInput('email')`, evitando enumeração de e-mails cadastrados.

### 5. Unicidade Composta na Tabela `habits`
- **Migrations mantidas:**
  - `database/migrations/2026_09_18_024845_create_habits_table.php`
  - `database/migrations/2026_09_22_012412_change_habits_name_to_user_scoped_unique.php`
- **Comportamento:** Índice composto `UNIQUE(user_id, name)` ativo no banco de dados em sincronia com a regra do `HabitRequest`, permitindo que usuários diferentes cadastrem hábitos com o mesmo nome sem abrir mão da integridade por usuário.

### 6. HTML5 Semântico e Carregamento Único do Vite
- **Arquivo:** `resources/views/components/layout.blade.php`
- **O que mudou:**
  - Movidas todas as tags `<link>` e `<meta>` (favicons, manifest e fontes) para dentro de `<head>`.
  - Consolidado o carregamento de assets em uma única diretiva `@vite(['resources/css/app.css', 'resources/js/app.js'])` dentro do `<head>`, removendo a chamada `@vite` duplicada fora de `<head>` e a tag inválida `<script src="..." />` no final do `<body>`.

---

## Cobertura de Testes Automatizados
- `tests/Feature/HabitCrudTest.php`: CRUD, histórico anual, unicidade por usuário, exclusão com flash `success` e toggle.
- `tests/Feature/ModuleOneFoundationTest.php`: isolamento da `HabitPolicy` (`view`, `delete`, `toggle`), redirecionamentos de `guest`/`auth`, anti-enumeração no login, `throttle:5,1` (`HTTP 429`) e integridade do `<head>` no layout.

---

## ⚠️ Lembrete para o Módulo 8 (Pacote Final / Produção)
- No `.env` local (ignorado pelo Git), foram ativados temporariamente `SESSION_SAME_SITE=none`, `SESSION_SECURE_COOKIE=true` e `SESSION_PARTITIONED_COOKIE=true` para permitir login dentro do `<iframe>` do **Simple Browser** da IDE em `http://localhost:8000`.
- **Ação obrigatória no Módulo 8:** restaurar o padrão seguro `SESSION_SAME_SITE=lax` (sem `Partitioned`/`SameSite=none`) no `.env` e no `.env` do pacote portátil final.

