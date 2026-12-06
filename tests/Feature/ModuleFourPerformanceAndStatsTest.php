<?php

namespace Tests\Feature;

use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\User;
use App\Services\HabitStatsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ModuleFourPerformanceAndStatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_uses_with_exists_without_hydrating_habit_logs_relation(): void
    {
        $user = User::factory()->create();
        $habit = Habit::factory()->create([
            'user_id' => $user->id,
            'name' => 'Meditar 10 min',
        ]);

        for ($i = 0; $i < 25; $i++) {
            HabitLog::query()->create([
                'user_id' => $user->id,
                'habit_id' => $habit->id,
                'completed_at' => Carbon::today()->subDays($i)->toDateString(),
            ]);
        }

        DB::enableQueryLog();

        $response = $this->actingAs($user)->get(route('habits.index'));

        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $response->assertOk()
            ->assertViewHas('habits', function ($habits): bool {
                $firstHabit = $habits->first();

                return $firstHabit !== null
                    && ! $firstHabit->relationLoaded('habitLogs')
                    && $firstHabit->wasCompletedToday() === true;
            })
            ->assertSee('100%')
            ->assertSee('25d');

        // Apenas 2 queries de domínio esperadas: habits (com EXISTS) + habit_logs enxuto do stats service
        $this->assertLessThanOrEqual(4, count($queries));
    }

    public function test_stats_service_keeps_streak_alive_when_yesterday_was_completed_and_tracks_best_streak(): void
    {
        $referenceToday = Carbon::create(2026, 12, 6);
        $user = User::factory()->create();
        $habit = Habit::factory()->create([
            'user_id' => $user->id,
            'created_at' => $referenceToday->copy()->subDays(29),
        ]);

        // Melhor sequência histórica antiga de 5 dias (há 20..24 dias)
        foreach ([24, 23, 22, 21, 20] as $daysAgo) {
            HabitLog::query()->create([
                'user_id' => $user->id,
                'habit_id' => $habit->id,
                'completed_at' => $referenceToday->copy()->subDays($daysAgo)->toDateString(),
            ]);
        }

        // Sequência atual de 3 dias encerrando ONTEM (hoje ainda pendente)
        foreach ([3, 2, 1] as $daysAgo) {
            HabitLog::query()->create([
                'user_id' => $user->id,
                'habit_id' => $habit->id,
                'completed_at' => $referenceToday->copy()->subDays($daysAgo)->toDateString(),
            ]);
        }

        $service = app(HabitStatsService::class);
        $statsOpenToday = $service->forUser($user, null, $referenceToday);

        $this->assertSame(0, $statsOpenToday->completedToday);
        $this->assertSame(0, $statsOpenToday->todayPercentage);
        $this->assertSame(3, $statsOpenToday->currentStreak);
        $this->assertSame(5, $statsOpenToday->bestStreak);
        // 8 dias concluídos em 30 dias elegíveis = 27%
        $this->assertSame(27, $statsOpenToday->consistencyLast30Days);

        // Quando completa HOJE, a sequência atual sobe para 4 dias
        HabitLog::query()->create([
            'user_id' => $user->id,
            'habit_id' => $habit->id,
            'completed_at' => $referenceToday->toDateString(),
        ]);

        $statsDoneToday = $service->forUser($user, null, $referenceToday);

        $this->assertSame(1, $statsDoneToday->completedToday);
        $this->assertSame(100, $statsDoneToday->todayPercentage);
        $this->assertSame(4, $statsDoneToday->currentStreak);
        $this->assertSame(5, $statsDoneToday->bestStreak);
        // 9 dias concluídos em 30 dias = 30%
        $this->assertSame(30, $statsDoneToday->consistencyLast30Days);
    }

    public function test_stats_service_resets_current_streak_to_zero_after_missing_yesterday_and_today(): void
    {
        $referenceToday = Carbon::create(2026, 12, 6);
        $user = User::factory()->create();
        $habit = Habit::factory()->create([
            'user_id' => $user->id,
            'created_at' => $referenceToday->copy()->subDays(10),
        ]);

        // Última conclusão foi há 2 dias (ontem e hoje falharam)
        foreach ([4, 3, 2] as $daysAgo) {
            HabitLog::query()->create([
                'user_id' => $user->id,
                'habit_id' => $habit->id,
                'completed_at' => $referenceToday->copy()->subDays($daysAgo)->toDateString(),
            ]);
        }

        $stats = app(HabitStatsService::class)->forUser($user, null, $referenceToday);

        $this->assertSame(0, $stats->currentStreak);
        $this->assertSame(3, $stats->bestStreak);
    }
}
