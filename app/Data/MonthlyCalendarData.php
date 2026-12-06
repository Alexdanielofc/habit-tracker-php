<?php

namespace App\Data;

use Illuminate\Support\Carbon;

readonly class MonthlyCalendarData
{
    /**
     * @param  array<int, array<int, array{
     *     date: Carbon,
     *     dateString: string,
     *     dayNumber: int,
     *     isToday: bool,
     *     isSelected: bool,
     *     isFuture: bool,
     *     completedCount: int,
     *     completedHabitIds: array<int, true>
     * }|null>>  $weeks
     * @param  array<int, true>  $selectedDayCompletedMap
     */
    public function __construct(
        public Carbon $monthStart,
        public string $monthLabel,
        public string $currentMonthParam,
        public string $previousMonthParam,
        public string $nextMonthParam,
        public Carbon $selectedDate,
        public bool $isSelectedDateFuture,
        public bool $isCurrentMonth,
        public int $totalHabits,
        public int $selectedDayCompletedCount,
        public array $weeks,
        public array $selectedDayCompletedMap,
    ) {}

    public function isHabitCompletedOnSelectedDay(int $habitId): bool
    {
        return isset($this->selectedDayCompletedMap[$habitId]);
    }
}
