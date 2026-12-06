<?php

use App\Models\Habit;
use App\Services\HabitStatsService;
use Illuminate\Support\Carbon;

it('retorna zero no cálculo de streak e recorde quando não há datas concluídas', function () {
    $service = new HabitStatsService;

    expect($service->calculateCurrentStreak([], Carbon::create(2026, 12, 6)))->toBe(0)
        ->and($service->calculateBestStreak([]))->toBe(0);
});

it('calcula streak contínua atravessando virada de ano', function () {
    $service = new HabitStatsService;
    $today = Carbon::create(2027, 1, 2);

    $dateMap = [
        '2026-12-30' => true,
        '2026-12-31' => true,
        '2027-01-01' => true,
        '2027-01-02' => true,
    ];

    expect($service->calculateCurrentStreak($dateMap, $today))->toBe(4)
        ->and($service->calculateBestStreak(array_keys($dateMap)))->toBe(4);
});

it('preserva a streak viva quando ontem foi concluído e hoje ainda está em aberto', function () {
    $service = new HabitStatsService;
    $today = Carbon::create(2026, 12, 6);

    $dateMap = [
        '2026-12-03' => true,
        '2026-12-04' => true,
        '2026-12-05' => true,
    ];

    expect($service->calculateCurrentStreak($dateMap, $today))->toBe(3);
});

it('encontra a maior sequência histórica entre vários blocos separados', function () {
    $service = new HabitStatsService;

    $dates = [
        '2026-01-01', '2026-01-02', '2026-01-03', // 3 dias
        '2026-02-10', '2026-02-11', '2026-02-12', '2026-02-13', '2026-02-14', '2026-02-15', '2026-02-16', // 7 dias
        '2026-05-01', '2026-05-02', // 2 dias
    ];

    expect($service->calculateBestStreak($dates))->toBe(7);
});

it('gera o grid anual exato para anos comuns (365 dias) e bissextos (366 dias)', function (int $year, int $expectedDays) {
    $weeks = Habit::generateYearGrid($year);

    $days = collect($weeks)
        ->flatten(1)
        ->filter(fn ($day) => $day !== null)
        ->values();

    expect($days)->toHaveCount($expectedDays)
        ->and($days->first()->format('Y-m-d'))->toBe("{$year}-01-01")
        ->and($days->last()->format('Y-m-d'))->toBe("{$year}-12-31");
})->with([
    'ano comum 2026' => [2026, 365],
    'ano bissexto 2028' => [2028, 366],
]);
