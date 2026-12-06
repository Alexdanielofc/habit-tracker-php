# Módulo 4 — Performance Eloquent (`withExists`), `HabitStatsService` e Indicadores no "Hoje"

## Objetivo
Eliminar gargalos de memória e CPU no carregamento de hábitos e no mapa anual de contribuições, além de introduzir uma **camada de serviço (`HabitStatsService`)** com **DTO imutável (`DashboardStatsData`)** para calcular e exibir indicadores de progresso diário, sequência (*Streak*) e consistência de 30 dias no painel **"Hoje"**.

---

## Alterações Realizadas

### 1. Otimização Eloquent com `withExists` no Painel Diário
- **Arquivos:**
  - `app/Http/Controllers/HabitController.php`
  - `app/Models/Habit.php`
- **O que mudou:**
  - Substituído `->with('habitLogs')` (que hidratava todo o histórico de anos em objetos Eloquent) por `->withExists(['habitLogs as completed_today' => fn ($query) => $query->whereDate('completed_at', $today)])`.
  - O método `Habit::wasCompletedToday()` lê diretamente o atributo booleano `completed_today` em $O(1)$ quando pré-carregado, mantendo fallback seguro via query `exists()` quando chamado isoladamente.

### 2. Busca Indexada $O(1)$ no Mapa Anual (`contribution.blade.php`)
- **Arquivo:** `resources/views/components/contribution.blade.php`
- **O que mudou:**
  - Antes do laço das semanas do ano, as datas concluídas são indexadas uma única vez em um *hash map* associativo PHP (`$completedDates['YYYY-MM-DD'] = true`).
  - Dentro do laço de 365 dias, cada célula verifica `isset($completedDates[$dateKey])` em tempo constante $O(1)$, substituindo 365 varreduras lineares sobre a `Collection`.
  - Adicionado contador do total de dias concluídos no ano no cabeçalho de cada card do histórico.

### 3. Camada de Serviço (`HabitStatsService`) e DTO (`DashboardStatsData`)
- **Arquivos:**
  - `app/Data/DashboardStatsData.php`
  - `app/Services/HabitStatsService.php`
- **Indicadores calculados com 1 única query base (`toBase()`):**
  - **Progresso Diário:** `completedToday`, `totalHabits` e `todayPercentage` (`0%` a `100%`).
  - **Streak Atual (`currentStreak`) e Melhor Sequência (`bestStreak`):** cálculo em $O(N)$ preservando a sequência ativa enquanto o dia atual ainda está em andamento (quando ontem foi concluído) e zerando apenas quando nem hoje nem ontem tiveram conclusão; calcula também o streak individual por hábito (`habitStreaks`).
  - **Consistência nos Últimos 30 Dias (`consistencyLast30Days`):** percentual de cumprimento sobre os dias elegíveis de cada hábito dentro da janela de 30 dias.

### 4. Indicadores Visuais no Painel "Hoje"
- **Arquivo:** `resources/views/dashboard.blade.php`
- **Interface adicionada:**
  - 3 cards de KPI no topo: **Progresso Hoje** (com barra de progresso acessível `role="progressbar"`), **Sequência Atual + Melhor Sequência** e **Consistência (30d)**.
  - Selo individual `🔥 Xd` em cada hábito com sequência ativa.

---

## Cobertura de Testes Automatizados
- `tests/Feature/ModuleFourPerformanceAndStatsTest.php`: valida ausência de hidratação da relação `habitLogs` no `index()`, contagem enxuta de queries SQL, cálculo de Streak (hoje concluído, ontem concluído com hoje em aberto, quebra de sequência e recorde histórico), consistência de 30 dias e renderização dos KPIs no painel.
