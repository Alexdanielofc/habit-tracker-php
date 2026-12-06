# Módulo 8 — MySQL Exclusivo, Pacote Portátil em Pasta Única e Documentação Final

## Objetivo
Consolidar o **Habit Tracker** como uma aplicação 100% **MySQL** (tanto na execução quanto na suíte de testes **Pest**), restaurar a política estrita de cookies `SESSION_SAME_SITE=lax`, empacotar uma distribuição **portátil em pasta única para Windows** (seguindo a arquitetura auditada do **Site Gerencial**) e concluir a documentação técnica do repositório.

---

## Alterações Realizadas

### 1. MySQL 100% Exclusivo e Paridade em Testes
- **`config/database.php`:** conexão padrão alterada para `'mysql'` (`habit_tracker`).
- **`.env.example` e `.env`:** padronizados em `DB_CONNECTION=mysql`, `APP_LOCALE=pt_BR` e `SESSION_SAME_SITE=lax` (removendo a configuração temporária de desenvolvimento em `<iframe>`).
- **`phpunit.xml` + `tests/Feature/TestDatabaseTest.php`:** suíte Pest configurada para executar diretamente contra o banco MySQL dedicado `habit_tracker_test`, garantindo paridade total de tipos, índices compostos e *collation* (`utf8mb4_unicode_ci`) com produção.

### 2. Arquitetura Portátil em Pasta Única (Windows)
- **Lançadores na raiz:**
  - `iniciar.bat`: verifica o estado `.bootstrap-state.json`; executa automaticamente a configuração inicial caso necessário e sobe os serviços abrindo o navegador.
  - `primeira-execucao.bat`: aciona `scripts/bootstrap.ps1`.
  - `parar.bat`: desliga com segurança os processos da pasta.
  - `criar-atalho.bat`: cria os atalhos **Habit Tracker** e **Desligar Habit Tracker** na Área de Trabalho.
  - `LEIA-ME.txt`: guia rápido para o usuário final.
- **Orquestradores PowerShell (`scripts/`):**
  - `bootstrap.ps1`: Máquina de Estados Finitos (FSM) com reserva atômica de portas livres (`MySQL 3307..3330`, `Web 8000..8050`), inicialização de `data/mysql`, criação dos usuários de menor privilégio (`habit_tracker_app` e `habit_tracker_admin` com senhas criptográficas aleatórias de 32 bytes), geração do `.env`, `key:generate`, `migrate --force` e população automática do `DemoSeeder`.
  - `iniciar-servicos.ps1`: verificações pré-voo, controle de lock (`instance.lock`) com auto-recuperação de *stale lock* e validação real TCP + HTTP antes de abrir o navegador.
  - `parar-servicos.ps1`: desligamento gracioso via `mysqladmin shutdown` validando `ExecutablePath` e `--datadir` via WMI para jamais interferir em outras instâncias MySQL da máquina.
  - `gerar-icone.ps1` e `criar-atalho.ps1`: geração programática dos ícones `.ico` e atalhos `.lnk`.
  - `montar-pacote.ps1`: empacotador automatizado que gera `dist/HabitTracker/` e `dist/HabitTracker.zip` com `runtime/php`, `runtime/mysql`, `vendor --no-dev`, assets Vite compilados e auditoria automática de segurança + SHA-256.

### 3. Documentação Final
- Criado índice geral em `docs/README.md` conectando os 8 módulos evolutivos.
- Atualizado o `README.md` principal em Português com guia completo de arquitetura, execução local, testes Pest em MySQL e geração/uso do pacote portátil.
