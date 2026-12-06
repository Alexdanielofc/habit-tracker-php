<?php

namespace App\Services;

use App\Data\MonthlyCalendarData;
use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class HabitCalendarService
{
    /**
     * Monta a estrutura mensal navegável e o resumo diário de hábitos cumpridos.
     *
     * @param  Collection<int, Habit>  $habits
     */
    public function buildMonth(
        User $user,
        Collection $habits,
        ?string $monthParam = null,
        ?string $selectedDateParam = null,
        ?Carbon $referenceToday = null,
    ): MonthlyCalendarData {
        $today = ($referenceToday ?? Carbon::today())->copy()->startOfDay();
        $monthStart = $this->resolveMonthStart($monthParam, $today);
        $monthEnd = $monthStart->copy()->endOfMonth()->startOfDay();

        $selectedDate = $this->resolveSelectedDate($selectedDateParam, $monthStart, $monthEnd, $today);

        $validHabitIds = [];
        foreach ($habits as $habit) {
            $validHabitIds[$habit->id] = true;
        }

        $rawLogs = HabitLog::query()
            ->toBase()
            ->where('user_id', $user->id)
            ->whereBetween('completed_at', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->get(['habit_id', 'completed_at']);

        /** @var array<string, array<int, true>> $logsByDate */
        $logsByDate = [];
        foreach ($rawLogs as $row) {
            $habitId = (int) $row->habit_id;
            if (! isset($validHabitIds[$habitId])) {
                continue;
            }

            $dateKey = substr((string) $row->completed_at, 0, 10);
            $logsByDate[$dateKey][$habitId] = true;
        }

        $weeks = [];
        $currentWeek = [];

        for ($pad = 0; $pad < $monthStart->dayOfWeek; $pad++) {
            $currentWeek[] = null;
        }

        $todayString = $today->toDateString();
        $selectedDateString = $selectedDate->toDateString();

        for ($cursor = $monthStart->copy(); $cursor->lte($monthEnd); $cursor->addDay()) {
            $dateString = $cursor->toDateString();
            $completedMap = $logsByDate[$dateString] ?? [];

            $currentWeek[] = [
                'date' => $cursor->copy(),
                'dateString' => $dateString,
                'dayNumber' => $cursor->day,
                'isToday' => $dateString === $todayString,
                'isSelected' => $dateString === $selectedDateString,
                'isFuture' => $cursor->gt($today),
                'completedCount' => count($completedMap),
                'completedHabitIds' => $completedMap,
            ];

            if ($cursor->isSaturday()) {
                $weeks[] = $currentWeek;
                $currentWeek = [];
            }
        }

        if ($currentWeek !== []) {
            while (count($currentWeek) < 7) {
                $currentWeek[] = null;
            }
            $weeks[] = $currentWeek;
        }

        $selectedDayCompletedMap = $logsByDate[$selectedDateString] ?? [];
        $rawMonthLabel = $monthStart->locale('pt_BR')->translatedFormat('F \d\e Y');
        $monthLabel = mb_strtoupper(mb_substr($rawMonthLabel, 0, 1)).mb_substr($rawMonthLabel, 1);

        return new MonthlyCalendarData(
            monthStart: $monthStart,
            monthLabel: $monthLabel,
            currentMonthParam: $monthStart->format('Y-m'),
            previousMonthParam: $monthStart->copy()->subMonth()->format('Y-m'),
            nextMonthParam: $monthStart->copy()->addMonth()->format('Y-m'),
            selectedDate: $selectedDate,
            isSelectedDateFuture: $selectedDate->gt($today),
            isCurrentMonth: $monthStart->format('Y-m') === $today->format('Y-m'),
            totalHabits: $habits->count(),
            selectedDayCompletedCount: count($selectedDayCompletedMap),
            weeks: $weeks,
            selectedDayCompletedMap: $selectedDayCompletedMap,
        );
    }

    private function resolveMonthStart(?string $monthParam, Carbon $today): Carbon
    {
        if (is_string($monthParam) && preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/', $monthParam, $matches) === 1) {
            $year = (int) $matches[1];
            $month = (int) $matches[2];

            if ($year >= 2000 && $year <= 2100) {
                return Carbon::createFromDate($year, $month, 1)->startOfDay();
            }
        }

        return Carbon::createFromDate($today->year, $today->month, 1)->startOfDay();
    }

    private function resolveSelectedDate(?string $selectedDateParam, Carbon $monthStart, Carbon $monthEnd, Carbon $today): Carbon
    {
        if (is_string($selectedDateParam) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $selectedDateParam) === 1) {
            try {
                $parsed = Carbon::createFromFormat('Y-m-d', $selectedDateParam)->startOfDay();
                if ($parsed->format('Y-m-d') === $selectedDateParam && $parsed->betweenIncluded($monthStart, $monthEnd)) {
                    return $parsed;
                }
            } catch (\Throwable) {
                // Fallback seguro abaixo
            }
        }

        if ($today->betweenIncluded($monthStart, $monthEnd)) {
            return $today->copy();
        }

        return $monthStart->copy();
    }
}
