# Módulo 5 — Desbloqueio do Módulo "Calendário" Mensal Interativo

## Objetivo
Destravar o item **Calendário** da navegação e entregar uma visão mensal real e interativa, permitindo navegar entre meses (`Mês anterior`, `Voltar para Hoje`, `Próximo mês`), visualizar o resumo diário de hábitos cumpridos em cada dia do mês e marcar/desmarcar hábitos retroativamente com validação contra datas futuras e isolamento via `HabitPolicy`.

---

## Alterações Realizadas

### 1. Desbloqueio da Navegação
- **Arquivos:**
  - `resources/views/components/header.blade.php` (desktop e menu mobile)
  - `resources/views/components/navbar.blade.php`
- **O que mudou:**
  - Removido o cadeado `🔒` e habilitado o link ativo para `route('habits.calendar')`.

### 2. Rotas e Validação Temporal (`ToggleHabitDateRequest`)
- **Arquivos:**
  - `routes/web.php`
  - `app/Http/Requests/ToggleHabitDateRequest.php`
  - `app/Http/Controllers/HabitController.php` (`calendar()` e `toggleOnDate()`)
- **Segurança e Validação:**
  - Rota `GET /dashboard/habits/calendario` (`habits.calendar`) com suporte aos parâmetros `?month=YYYY-MM&date=YYYY-MM-DD`.
  - Rota `POST /dashboard/habits/{habit}/calendario/toggle` (`habits.calendar.toggle`) protegida por `HabitPolicy::toggle` (`403 Forbidden` para outros usuários) e `before_or_equal:today` (bloqueando marcações em datas futuras com a mensagem `"Não é permitido marcar hábitos em datas futuras."`).

### 3. Serviço e DTO de Calendário (`HabitCalendarService` + `MonthlyCalendarData`)
- **Arquivos:**
  - `app/Services/HabitCalendarService.php`
  - `app/Data/MonthlyCalendarData.php`
- **Engenharia:**
  - Ancoragem sempre no dia `1` de cada mês (`Carbon::createFromDate($year, $month, 1)->startOfDay()`), eliminando o bug clássico de *Month Overflow* em dias `31`.
  - Carregamento mensal enxuto com apenas 1 query base (`toBase()`) em `habit_logs` cobrindo o intervalo do mês e indexando `$logsByDate[$date][$habitId]` em memória.

### 4. Visão Mensal Interativa (`habits/calendar.blade.php`)
- **Arquivo:** `resources/views/habits/calendar.blade.php`
- **Interface:**
  - Grade de 7 colunas (`Dom` a `Sáb`) com indicador de **Hoje**, anel azul no **Dia Selecionado**, razão `X/Y` de cumprimento e bolinhas coloridas dos hábitos concluídos em cada dia.
  - Painel lateral/inferior de **Resumo do Dia** com checklist interativa para datas passadas/atuais e bloqueio explícito informativo quando uma data futura é selecionada.

---

## Cobertura de Testes Automatizados
- `tests/Feature/ModuleFiveCalendarTest.php`: cobre navegação mensal (incluindo prevenção de *month overflow*), resumo diário, marcação e desmarcação retroativa, rejeição de datas futuras e proteção `403 Forbidden` entre usuários distintos.
