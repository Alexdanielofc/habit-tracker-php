<?php

use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\User;
use App\Services\HabitStatsService;
use Database\Seeders\DemoSeeder;

it('carrega fonte IBM Plex Sans local sem Google Fonts, script anti-FOUC, Dark Mode e assinatura AlexNunes', function () {
    expect(file_exists(public_path('fonts/ibm-plex-sans-latin-400-700.woff2')))->toBeTrue()
        ->and(file_exists(public_path('fonts/ibm-plex-sans-latin-ext-400-700.woff2')))->toBeTrue();

    $response = $this->get(route('site.index'));
    $response->assertOk();
    $html = $response->getContent();

    expect($html)
        ->toContain('<html lang="pt-BR">')
        ->toContain('fonts/ibm-plex-sans-latin-400-700.woff2')
        ->not->toContain('fonts.googleapis.com')
        ->not->toContain('fonts.gstatic.com')
        ->toContain("localStorage.getItem('theme')")
        ->toContain('data-theme-toggle')
        ->toContain('data-mobile-menu-toggle')
        ->toContain('https://alexdanielofc.github.io/')
        ->toContain('Alex<span class="text-blu4">Nunes</span>')
        ->toContain('Entrar com Conta Demo');
});

it('popula a Conta Demo de forma determinística e idempotente sem duplicar registros', function () {
    $seeder = app(DemoSeeder::class);
    $demoUser = $seeder->seedDemoAccount();

    $initialHabits = Habit::query()->where('user_id', $demoUser->id)->count();
    $initialLogs = HabitLog::query()->where('user_id', $demoUser->id)->count();

    // Segunda execução consecutiva
    $seeder->seedDemoAccount();

    expect($initialHabits)->toBe(5)
        ->and(Habit::query()->where('user_id', $demoUser->id)->count())->toBe(5)
        ->and(HabitLog::query()->where('user_id', $demoUser->id)->count())->toBe($initialLogs)
        ->and($initialLogs)->toBeGreaterThan(500);

    $stats = app(HabitStatsService::class)->forUser($demoUser);
    expect($stats->todayPercentage)->toBe(60)
        ->and($stats->currentStreak)->toBeGreaterThanOrEqual(18);
});

it('autentica visitante na Conta Demo em 1 clique mesmo com banco recém-criado', function () {
    $this->assertDatabaseMissing('users', ['email' => DemoSeeder::DEMO_EMAIL]);

    $this->post(route('auth.demo'))
        ->assertRedirect(route('habits.index'))
        ->assertSessionHas('success');

    $this->assertAuthenticated();
    expect(auth()->user()->email)->toBe(DemoSeeder::DEMO_EMAIL)
        ->and(User::query()->where('email', DemoSeeder::DEMO_EMAIL)->firstOrFail()->habits()->count())->toBe(5);
});
