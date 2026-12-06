<?php

namespace App\Services;

use App\Data\DashboardStatsData;
use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class HabitStatsService
{
    /**
     * Calcula todos os indicadores do painel diário ("Hoje") do usuário.
     *
     * @param  Collection<int, Habit>|null  $habits
     */
    public function forUser(User $user, ?Collection $habits = null, ?Carbon $referenceDate = null): DashboardStatsData
    {
        $today = ($referenceDate ?? Carbon::today())->copy()->startOfDay();
        $todayString = $today->toDateString();

        if ($habits === null) {
            $habits = $user->habits()
                ->withExists([
                    'habitLogs as completed_today' => fn ($query) => $query->whereDate('completed_at', $todayString),
                ])
                ->get();
        }

        $totalHabits = $habits->count();

        if ($totalHabits === 0) {
            return new DashboardStatsData(
                totalHabits: 0,
                completedToday: 0,
                todayPercentage: 0,
                currentStreak: 0,
                bestStreak: 0,
                consistencyLast30Days: 0,
                habitStreaks: [],
            );
        }

        $completedToday = $habits
            ->filter(fn (Habit $habit): bool => $habit->wasCompletedToday($today))
            ->count();

        $todayPercentage = (int) round(($completedToday / $totalHabits) * 100);

        // 1 única query enxuta (sem hidratar models Eloquent) para calcular streaks e consistência
        $rawLogs = HabitLog::query()
            ->toBase()
            ->where('user_id', $user->id)
            ->whereDate('completed_at', '<=', $todayString)
            ->orderBy('completed_at')
            ->get(['habit_id', 'completed_at']);

        /** @var array<string, true> $globalDateMap */
        $globalDateMap = [];
        /** @var array<int, array<string, true>> $datesByHabit */
        $datesByHabit = [];

        foreach ($rawLogs as $row) {
            $dateKey = substr((string) $row->completed_at, 0, 10);
            $habitId = (int) $row->habit_id;

            $globalDateMap[$dateKey] = true;
            $datesByHabit[$habitId][$dateKey] = true;
        }

        $sortedGlobalDates = array_keys($globalDateMap);
        sort($sortedGlobalDates);

        $currentStreak = $this->calculateCurrentStreak($globalDateMap, $today);
        $bestStreak = $this->calculateBestStreak($sortedGlobalDates);

        /** @var array<int, int> $habitStreaks */
        $habitStreaks = [];
        foreach ($habits as $habit) {
            $habitDateMap = $datesByHabit[$habit->id] ?? [];
            $habitStreaks[$habit->id] = $this->calculateCurrentStreak($habitDateMap, $today);
        }

        $consistencyLast30Days = $this->calculateConsistencyLast30Days($habits, $datesByHabit, $today);

        return new DashboardStatsData(
            totalHabits: $totalHabits,
            completedToday: $completedToday,
            todayPercentage: $todayPercentage,
            currentStreak: $currentStreak,
            bestStreak: $bestStreak,
            consistencyLast30Days: $consistencyLast30Days,
            habitStreaks: $habitStreaks,
        );
    }

    /**
     * Calcula a sequência atual mantendo-a viva enquanto o dia de hoje ainda está aberto.
     *
     * @param  array<string, true>  $dateMap
     */
    public function calculateCurrentStreak(array $dateMap, ?Carbon $referenceDate = null): int
    {
        if ($dateMap === []) {
            return 0;
        }

        $today = ($referenceDate ?? Carbon::today())->copy()->startOfDay();
        $yesterday = $today->copy()->subDay();

        if (isset($dateMap[$today->toDateString()])) {
            $cursor = $today;
        } elseif (isset($dateMap[$yesterday->toDateString()])) {
            $cursor = $yesterday;
        } else {
            return 0;
        }

        $streak = 0;

        while (isset($dateMap[$cursor->toDateString()])) {
            $streak++;
            $cursor->subDay();
        }

        return $streak;
    }

    /**
     * Calcula a maior sequência histórica de dias consecutivos em O(N).
     *
     * @param  array<int, string>  $sortedDates
     */
    public function calculateBestStreak(array $sortedDates): int
    {
        if ($sortedDates === []) {
            return 0;
        }

        $best = 1;
        $currentRun = 1;
        $previousDate = Carbon::parse($sortedDates[0])->startOfDay();
        $count = count($sortedDates);

        for ($i = 1; $i < $count; $i++) {
            $currentDate = Carbon::parse($sortedDates[$i])->startOfDay();

            if ($previousDate->copy()->addDay()->equalTo($currentDate)) {
                $currentRun++;
                if ($currentRun > $best) {
                    $best = $currentRun;
                }
            } elseif (! $previousDate->equalTo($currentDate)) {
                $currentRun = 1;
            }

            $previousDate = $currentDate;
        }

        return $best;
    }

    /**
     * Calcula a consistência percentual nos últimos 30 dias respeitando a data inicial de cada hábito.
     *
     * @param  Collection<int, Habit>  $habits
     * @param  array<int, array<string, true>>  $datesByHabit
     */
    private function calculateConsistencyLast30Days(Collection $habits, array $datesByHabit, Carbon $today): int
    {
        $windowStart = $today->copy()->subDays(29);
        $windowStartString = $windowStart->toDateString();
        $todayString = $today->toDateString();

        $totalEligibleDays = 0;
        $completedInWindow = 0;

        foreach ($habits as $habit) {
            $habitDates = array_keys($datesByHabit[$habit->id] ?? []);
            sort($habitDates);

            $createdDate = $habit->created_at
                ? Carbon::parse($habit->created_at)->startOfDay()
                : $windowStart->copy();

            if ($habitDates !== []) {
                $earliestLogDate = Carbon::parse($habitDates[0])->startOfDay();
                if ($earliestLogDate->lt($createdDate)) {
                    $createdDate = $earliestLogDate;
                }
            }

            $effectiveStart = $createdDate->gt($windowStart) ? $createdDate : $windowStart;

            if ($effectiveStart->gt($today)) {
                $effectiveStart = $today->copy();
            }

            $totalEligibleDays += (int) $effectiveStart->diffInDays($today) + 1;

            foreach ($habitDates as $dateKey) {
                if ($dateKey >= $windowStartString && $dateKey <= $todayString) {
                    $completedInWindow++;
                }
            }
        }

        if ($totalEligibleDays === 0) {
            return 0;
        }

        return min(100, (int) round(($completedInWindow / $totalEligibleDays) * 100));
    }
}
