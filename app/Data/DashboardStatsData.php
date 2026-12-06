<?php

namespace App\Data;

readonly class DashboardStatsData
{
    /**
     * @param  array<int, int>  $habitStreaks
     */
    public function __construct(
        public int $totalHabits,
        public int $completedToday,
        public int $todayPercentage,
        public int $currentStreak,
        public int $bestStreak,
        public int $consistencyLast30Days,
        public array $habitStreaks = [],
    ) {}

    public function streakForHabit(int $habitId): int
    {
        return $this->habitStreaks[$habitId] ?? 0;
    }
}
