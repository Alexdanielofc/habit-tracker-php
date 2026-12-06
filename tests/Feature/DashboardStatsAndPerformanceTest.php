<?php

use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\User;
use App\Services\HabitStatsService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

it('usa withExists no painel diário sem hidratar a coleção habitLogs e mantendo número constante de queries', function () {
    $user = User::factory()->create();
    $habit = Habit::factory()->create([
        'user_id' => $user->id,
        'name' => 'Beber 2L de água',
    ]);

    for ($daysAgo = 0; $daysAgo < 30; $daysAgo++) {
        HabitLog::query()->create([
            'user_id' => $user->id,
            'habit_id' => $habit->id,
            'completed_at' => Carbon::today()->subDays($daysAgo)->toDateString(),
        ]);
    }

    DB::enableQueryLog();
    $response = $this->actingAs($user)->get(route('habits.index'));
    $queries = DB::getQueryLog();
    DB::disableQueryLog();

    $response->assertOk()
        ->assertViewHas('habits', function ($habits): bool {
            $loadedHabit = $habits->first();

            return $loadedHabit !== null
                && ! $loadedHabit->relationLoaded('habitLogs')
                && $loadedHabit->wasCompletedToday() === true;
        })
        ->assertSee('100%')
        ->assertSee('30d');

    expect(count($queries))->toBeLessThanOrEqual(4);
});

it('calcula progresso diário, streak aberta/concluída, recorde histórico e consistência de 30 dias', function () {
    $referenceToday = Carbon::create(2026, 12, 6);
    $user = User::factory()->create();
    $habit = Habit::factory()->create([
        'user_id' => $user->id,
        'created_at' => $referenceToday->copy()->subDays(29),
    ]);

    // Sequência histórica antiga de 5 dias
    foreach ([24, 23, 22, 21, 20] as $daysAgo) {
        HabitLog::query()->create([
            'user_id' => $user->id,
            'habit_id' => $habit->id,
            'completed_at' => $referenceToday->copy()->subDays($daysAgo)->toDateString(),
        ]);
    }

    // Sequência recente de 3 dias encerrando ontem (hoje ainda pendente)
    foreach ([3, 2, 1] as $daysAgo) {
        HabitLog::query()->create([
            'user_id' => $user->id,
            'habit_id' => $habit->id,
            'completed_at' => $referenceToday->copy()->subDays($daysAgo)->toDateString(),
        ]);
    }

    $service = app(HabitStatsService::class);
    $openStats = $service->forUser($user, null, $referenceToday);

    expect($openStats->completedToday)->toBe(0)
        ->and($openStats->todayPercentage)->toBe(0)
        ->and($openStats->currentStreak)->toBe(3)
        ->and($openStats->bestStreak)->toBe(5)
        ->and($openStats->consistencyLast30Days)->toBe(27);

    // Conclui hoje e eleva streak para 4 dias e consistência para 30%
    HabitLog::query()->create([
        'user_id' => $user->id,
        'habit_id' => $habit->id,
        'completed_at' => $referenceToday->toDateString(),
    ]);

    $completedStats = $service->forUser($user, null, $referenceToday);

    expect($completedStats->completedToday)->toBe(1)
        ->and($completedStats->todayPercentage)->toBe(100)
        ->and($completedStats->currentStreak)->toBe(4)
        ->and($completedStats->bestStreak)->toBe(5)
        ->and($completedStats->consistencyLast30Days)->toBe(30);
});

it('zera indicadores com segurança quando o usuário não possui hábitos cadastrados', function () {
    $user = User::factory()->create();
    $stats = app(HabitStatsService::class)->forUser($user);

    expect($stats->totalHabits)->toBe(0)
        ->and($stats->completedToday)->toBe(0)
        ->and($stats->todayPercentage)->toBe(0)
        ->and($stats->currentStreak)->toBe(0)
        ->and($stats->bestStreak)->toBe(0)
        ->and($stats->consistencyLast30Days)->toBe(0);
});
