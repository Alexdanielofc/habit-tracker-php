<?php

namespace App\Models;

use App\Enums\HabitCategory;
use App\Enums\HabitColor;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Habit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'category',
        'color',
    ];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'category' => 'pessoal',
        'color' => 'blue',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => HabitCategory::class,
            'color' => HabitColor::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function habitLogs(): HasMany
    {
        return $this->hasMany(HabitLog::class);
    }

    public function wasCompletedToday(?Carbon $referenceDate = null): bool
    {
        if ($referenceDate === null && array_key_exists('completed_today', $this->attributes)) {
            return (bool) $this->attributes['completed_today'];
        }

        $targetDate = ($referenceDate ?? Carbon::today())->toDateString();

        if ($this->relationLoaded('habitLogs')) {
            return $this->habitLogs
                ->contains(fn (HabitLog $log): bool => substr((string) $log->completed_at, 0, 10) === $targetDate);
        }

        return $this->habitLogs()
            ->whereDate('completed_at', $targetDate)
            ->exists();
    }

    public function wasCompletedOn(\Carbon\Carbon $date): bool
    {
        return $this->habitLogs
            ->where('completed_at', $date->toDateString())
            ->isNotEmpty();
    }

    /**
     * Gerador do grid por ano.
     *
     * @return array<int, array<int, \Carbon\Carbon|null>>
     */
    public static function generateYearGrid(int $year): array
    {
        $startDate = \Carbon\Carbon::create($year, 1, 1);
        $endDate = \Carbon\Carbon::create($year, 12, 31);

        $weeks = [];
        $currentWeek = [];

        $firstDayOfWeek = $startDate->dayOfWeek;
        for ($i = 0; $i < $firstDayOfWeek; $i++) {
            $currentWeek[] = null;
        }

        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $currentWeek[] = $date->copy();

            if ($date->isSaturday() || $date->eq($endDate)) {
                $weeks[] = $currentWeek;
                $currentWeek = [];
            }
        }

        return $weeks;
    }
}
