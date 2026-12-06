# Habit Tracker

Sistema web completo de acompanhamento de hábitos diários construído com **PHP 8.4+**, **Laravel 13**, **MySQL** e **Tailwind CSS v4**, projetado com arquitetura em camadas (Controllers enxutos, Form Requests, Policies, Enums, Services e DTOs imutáveis), identidade visual autoral **Slate + Azul** com **Light/Dark Mode** sem *FOUC*, tipografia local offline (`IBM Plex Sans`) e empacotamento **100% portátil em pasta única para Windows**.

---

## Principais Funcionalidades

- **Painel Diário ("Hoje") com KPIs em Tempo Real:** barra de progresso diário (`%`), **Streak atual** inteligente (preservada enquanto o dia atual está em andamento), **melhor sequência histórica**, **consistência nos últimos 30 dias** e badges individuais de sequência por hábito.
- **Categorias e Cores Personalizadas:** classifique hábitos em *Saúde*, *Estudos*, *Trabalho*, *Finanças* e *Pessoal* com paleta de 5 cores semânticas (`HabitCategory` e `HabitColor`) adaptadas ao modo claro e escuro.
- **Calendário Mensal Interativo:** navegue entre meses (`anterior`, `hoje`, `próximo`), acompanhe a proporção cumprida em cada dia e registre ajustes em datas passadas com bloqueio automático de datas futuras.
- **Mapa Anual estilo GitHub:** grade anual de 365/366 dias por hábito com busca indexada em $O(1)$ e coloração personalizada.
- **Conta Demo em 1 Clique:** experimente todos os recursos instantaneamente na tela inicial ou no login com 6 meses de histórico realista pré-populado via `DemoSeeder` idempotente.
- **Segurança OWASP &amp; Conformidade LGPD / WCAG 2.2:** cabeçalhos HTTP de segurança (`CSP` com `frame-ancestors 'self'`, `X-Content-Type-Options: nosniff`, `HSTS`), isolamento estrito via `HabitPolicy`, Rate Limiting (`throttle`), prevenção de enumeração de e-mails, opção **"Lembrar de mim"**, trava anti-clique duplo, *Skip Link* de teclado, páginas de **Privacidade (LGPD)** / **Termos** e exclusão definitiva de conta pelo titular (`<dialog>` nativo).
- **100% Offline-Ready & Portátil:** fonte variável `.woff2` auto-hospedada sem dependências externas e empacotador automático (`PHP + MySQL` portáteis em uma única pasta Windows).

---

## Stack Tecnológica

| Camada | Tecnologia |
| --- | --- |
| Linguagem | PHP 8.3+ / 8.5 |
| Framework | Laravel 13 |
| Banco de Dados | **MySQL 8.x** (aplicação e banco dedicado de testes `habit_tracker_test`) |
| Frontend & Estilo | Blade Components, Tailwind CSS v4 (Design Tokens CSS), Vanilla JS ES Modules, Vite |
| Tipografia | `IBM Plex Sans` Variable Font (`.woff2` auto-hospedada localmente) |
| Testes Automatizados | **Pest 5** (`pestphp/pest` + `pestphp/pest-plugin-laravel`) |
| Padronização | PSR-4, PSR-12, Laravel Pint |

---

## Arquitetura do Projeto

```text
app/
├── Data/                 # DTOs readonly imutáveis (DashboardStatsData, MonthlyCalendarData)
├── Enums/                # Backed Enums (HabitCategory, HabitColor)
├── Http/
│   ├── Controllers/      # Controllers enxutos (HabitController, SiteController, Auth/LoginController...)
│   └── Requests/         # Validação dedicada (HabitRequest, ToggleHabitDateRequest, LoginRequest...)
├── Models/               # Models Eloquent (User, Habit, HabitLog)
├── Policies/             # Isolamento estrito por proprietário (HabitPolicy)
└── Services/             # Regra de negócio e cálculos O(N)/O(1) (HabitStatsService, HabitCalendarService)
database/
├── migrations/           # Esquema relacional MySQL com índices compostos
└── seeders/              # Seeders incluindo DemoSeeder idempotente em lote
docs/                     # Documentação técnica detalhada dos 8 módulos
scripts/                  # Orquestradores PowerShell do pacote portátil Windows
tests/
├── Feature/              # Testes integrados Pest cobrindo Auth, CRUD, Policy, Stats, Calendário e Demo
└── Unit/                 # Testes unitários Pest de algoritmos de Streak, Grid anual e Enums
```

Consulte a documentação detalhada de cada etapa em [`docs/README.md`](docs/README.md).

---

## Como Executar em Ambiente de Desenvolvimento

### Pré-requisitos
- PHP 8.3+, Composer, MySQL 8.x e Node.js / npm.

```bash
# 1. Instalar dependências
composer install
npm install

# 2. Configurar variáveis de ambiente
cp .env.example .env
php artisan key:generate

# 3. Criar os bancos MySQL (habit_tracker e habit_tracker_test), migrar e popular Conta Demo
php artisan migrate
php artisan db:seed --class=DemoSeeder

# 4. Compilar assets e iniciar o servidor
npm run build
php artisan serve
```

Acesse `http://127.0.0.1:8000` e clique em **Entrar com Conta Demo** (ou crie sua conta).

---

## Executando os Testes Automatizados (Pest + MySQL)

Toda a suíte roda no **Pest 5** diretamente sobre o banco MySQL isolado `habit_tracker_test`:

```bash
php artisan test
# ou diretamente:
vendor/bin/pest
```

Para verificar/aplicar o estilo de código com **Laravel Pint**:

```bash
vendor/bin/pint
```

---

## Pacote Portátil em Pasta Única (Windows — Zero Instalação)

O projeto conta com um montador automatizado que empacota **PHP + MySQL + Aplicação + Assets + Conta Demo** em uma única pasta autocontida (`dist/HabitTracker` e `dist/HabitTracker.zip`), sem exigir instalação global de PHP, Composer, Node ou MySQL na máquina de destino:

```powershell
powershell -NoProfile -ExecutionPolicy Bypass -File .\scripts\montar-pacote.ps1
```

### Como usar o pacote gerado (`dist\HabitTracker\`):
1. Extraia a pasta `HabitTracker` em qualquer diretório local (ex.: `C:\HabitTracker`).
2. Dê dois cliques em **`iniciar.bat`** (ou execute `criar-atalho.bat` para criar os atalhos na Área de Trabalho).
   - Na primeira execução, o sistema inicializa o MySQL portátil em `data\mysql` em uma porta livre (`3307+`), cria credenciais exclusivas de menor privilégio, roda todas as migrations + `DemoSeeder` e abre o navegador automaticamente!
3. Para gerar ou restaurar backups verificados (`SHA-256`) com o sistema ativo, execute **`backup.bat`** ou **`restaurar.bat`** (arquivos salvos em `backups\`).
4. Para encerrar com segurança, execute **`parar.bat`** (ou o atalho **Desligar Habit Tracker**).

---

## Autor

Desenvolvido por **Alex Nunes** (`<AlexNunes />`)
- Portfólio: [alexdanielofc.github.io](https://alexdanielofc.github.io/)
- GitHub: [github.com/Alexdanielofc](https://github.com/Alexdanielofc)
