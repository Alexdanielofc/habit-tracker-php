<?php

namespace Database\Seeders;

use App\Enums\HabitCategory;
use App\Enums\HabitColor;
use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DemoSeeder extends Seeder
{
    public const DEMO_EMAIL = 'demo@habittracker.local';

    public const DEMO_NAME = 'Visitante Demo';

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seedDemoAccount();
    }

    public function seedDemoAccount(): User
    {
        $today = Carbon::today()->startOfDay();
        $originDate = $today->copy()->subDays(180);

        $user = User::query()->updateOrCreate(
            ['email' => self::DEMO_EMAIL],
            [
                'name' => self::DEMO_NAME,
                'password' => 'demo12345',
            ],
        );

        $definitions = [
            [
                'name' => 'Beber 2L de água',
                'category' => HabitCategory::Saude,
                'color' => HabitColor::Emerald,
                'streak_days' => 18,
                'done_today' => true,
                'historical_rate' => 84,
            ],
            [
                'name' => 'Estudar PHP e Laravel (45 min)',
                'category' => HabitCategory::Estudos,
                'color' => HabitColor::Blue,
                'streak_days' => 12,
                'done_today' => true,
                'historical_rate' => 76,
            ],
            [
                'name' => 'Planejar prioridades do dia',
                'category' => HabitCategory::Trabalho,
                'color' => HabitColor::Violet,
                'streak_days' => 9,
                'done_today' => true,
                'historical_rate' => 70,
            ],
            [
                'name' => 'Registrar gastos e orçamento',
                'category' => HabitCategory::Financas,
                'color' => HabitColor::Amber,
                'streak_days' => 6,
                'done_today' => false,
                'historical_rate' => 65,
            ],
            [
                'name' => 'Ler 15 páginas de um livro',
                'category' => HabitCategory::Pessoal,
                'color' => HabitColor::Rose,
                'streak_days' => 4,
                'done_today' => false,
                'historical_rate' => 68,
            ],
        ];

        $nowTimestamp = now();
        $rows = [];

        foreach ($definitions as $index => $def) {
            $habit = Habit::query()->updateOrCreate(
                [
                    'user_id' => $user->id,
                    'name' => $def['name'],
                ],
                [
                    'category' => $def['category']->value,
                    'color' => $def['color']->value,
                ],
            );

            if ($habit->created_at === null || $habit->created_at->gt($originDate)) {
                $habit->forceFill(['created_at' => $originDate])->saveQuietly();
            }

            $streakStartOffset = $def['done_today'] ? 0 : 1;
            $streakEndOffset = $streakStartOffset + $def['streak_days'] - 1;
            $breakDayOffset = $streakEndOffset + 1;

            for ($daysAgo = $streakStartOffset; $daysAgo <= 180; $daysAgo++) {
                if ($daysAgo === $breakDayOffset) {
                    continue;
                }

                $isGuaranteedStreak = $daysAgo <= $streakEndOffset;
                $hashScore = abs(crc32("demo-habit-{$index}-day-{$daysAgo}")) % 100;

                if ($isGuaranteedStreak || $hashScore < $def['historical_rate']) {
                    $rows[] = [
                        'user_id' => $user->id,
                        'habit_id' => $habit->id,
                        'completed_at' => $today->copy()->subDays($daysAgo)->toDateString(),
                        'created_at' => $nowTimestamp,
                        'updated_at' => $nowTimestamp,
                    ];
                }
            }
        }

        foreach (array_chunk($rows, 250) as $chunk) {
            HabitLog::query()->insertOrIgnore($chunk);
        }

        return $user;
    }
}
