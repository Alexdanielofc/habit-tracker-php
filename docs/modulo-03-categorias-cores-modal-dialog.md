# Módulo 3 — Categorias/Cores nos Hábitos + Modal Nativo `<dialog>` de Exclusão

## Objetivo
Permitir que o usuário organize seus hábitos por **categoria** (`Saúde`, `Estudos`, `Trabalho`, `Finanças`, `Pessoal`) e **cor visual** (`Azul`, `Esmeralda`, `Âmbar`, `Violeta`, `Rosa`), exibindo badges semânticos em todas as telas e protegendo a exclusão de hábitos com um modal acessível baseado no elemento HTML5 nativo `<dialog>`.

---

## Alterações Realizadas

### 1. Migration de Categorias e Cores
- **Arquivo:** `database/migrations/2026_12_06_103900_add_category_and_color_to_habits_table.php`
- **Colunas adicionadas em `habits`:**
  - `category` (`VARCHAR(32)`, padrão `'pessoal'`)
  - `color` (`VARCHAR(32)`, padrão `'blue'`)

### 2. Enums Tipados (`App\Enums`)
- **`app/Enums/HabitCategory.php`:** define as 5 categorias (`Saude`, `Estudos`, `Trabalho`, `Financas`, `Pessoal`), seus rótulos em Português (`label()`) e a cor sugerida padrão (`defaultColor()`).
- **`app/Enums/HabitColor.php`:** define as 5 cores (`Blue`, `Emerald`, `Amber`, `Violet`, `Rose`) e centraliza as classes Tailwind compatíveis com Light/Dark Mode (`badgeClasses()`, `dotClasses()`, `ringClasses()`).
- **`resources/css/app.css`:** registrado `@source '../../app/Enums/*.php';` para o compilador do Tailwind v4 incluir todas as variações estáticas de cor no bundle CSS.

### 3. Model, Factory e Validação (`Rule::enum`)
- **`app/Models/Habit.php`:** incluídos `category` e `color` em `$fillable`, `$attributes` padrão e `casts()` tipados para `HabitCategory` e `HabitColor`.
- **`database/factories/HabitFactory.php`:** gera automaticamente categorias e cores coerentes.
- **`app/Http/Requests/HabitRequest.php`:** valida `category` e `color` com `Rule::enum(...)` e mensagens personalizadas em Português, mantendo fallback seguro em `prepareForValidation()` para compatibilidade retroativa.

### 4. Badges Visuais e Seletores nos Formulários
- **`resources/views/components/habit-badge.blade.php`:** componente reutilizável exibindo ponto colorido + nome da categoria.
- **`resources/views/habits/create.blade.php` e `edit.blade.php`:** seletor de categoria + grade interativa de chips de cores (com sugestão automática da cor padrão ao trocar a categoria na tela de criação).
- **`resources/views/dashboard.blade.php`, `settings.blade.php` e `components/contribution.blade.php`:** exibição do badge de categoria e coloração personalizada dos quadrados concluídos no mapa anual de cada hábito.

### 5. Modal Nativo `<dialog>` de Exclusão
- **Arquivos:**
  - `resources/views/components/confirm-delete-modal.blade.php`
  - `resources/views/habits/settings.blade.php`
  - `resources/js/app.js`
- **Comportamento:**
  - Clicar no botão de lixeira abre `dialog.showModal()` exibindo o nome do hábito e alertando sobre a remoção permanente do histórico de conclusões (`cascadeOnDelete`).
  - Foco inicial posicionado no botão **"Cancelar"** (evitando exclusão acidental por `Enter`), suporte nativo a `Escape`, clique externo no `::backdrop` e restauração de foco ao botão acionador quando o modal fecha.

---

## Cobertura de Testes Automatizados
- `tests/Feature/ModuleThreeCategoriesAndDeleteModalTest.php`: criação e edição de hábitos com categoria e cor, bloqueio de valores fora dos Enums, renderização dos badges e presença/funcionamento do fluxo de exclusão com remoção em cascata dos `habit_logs`.
