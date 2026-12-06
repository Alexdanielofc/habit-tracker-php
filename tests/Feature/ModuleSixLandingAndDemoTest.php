<?php

namespace Tests\Feature;

use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\User;
use App\Services\HabitStatsService;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModuleSixLandingAndDemoTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_and_login_pages_render_real_features_and_demo_login_button(): void
    {
        $this->get(route('site.index'))
            ->assertOk()
            ->assertSee('Entrar com Conta Demo')
            ->assertSee('Streaks &amp; Progresso', false)
            ->assertSee('Mapa Anual estilo GitHub')
            ->assertSee('Calendário Mensal')
            ->assertSee('Categorias &amp; Cores', false);

        $this->get(route('site.login'))
            ->assertOk()
            ->assertSee('Entrar com Conta Demo');
    }

    public function test_demo_seeder_is_idempotent_and_populates_realistic_stats(): void
    {
        $seeder = app(DemoSeeder::class);
        $demoUser = $seeder->seedDemoAccount();

        $firstHabitsCount = Habit::query()->where('user_id', $demoUser->id)->count();
        $firstLogsCount = HabitLog::query()->where('user_id', $demoUser->id)->count();

        // Executa segunda vez para provar idempotência total
        $seeder->seedDemoAccount();

        $this->assertSame(5, $firstHabitsCount);
        $this->assertSame($firstHabitsCount, Habit::query()->where('user_id', $demoUser->id)->count());
        $this->assertSame($firstLogsCount, HabitLog::query()->where('user_id', $demoUser->id)->count());
        $this->assertGreaterThan(500, $firstLogsCount);

        $stats = app(HabitStatsService::class)->forUser($demoUser);
        $this->assertSame(5, $stats->totalHabits);
        $this->assertSame(3, $stats->completedToday);
        $this->assertSame(60, $stats->todayPercentage);
        $this->assertGreaterThanOrEqual(18, $stats->currentStreak);
    }

    public function test_visitor_can_login_with_one_click_demo_account_even_on_fresh_database(): void
    {
        $this->assertDatabaseMissing('users', ['email' => DemoSeeder::DEMO_EMAIL]);

        $response = $this->post(route('auth.demo'));

        $response->assertRedirect(route('habits.index'))
            ->assertSessionHas('success');

        $this->assertAuthenticated();
        $this->assertSame(DemoSeeder::DEMO_EMAIL, auth()->user()->email);
        $this->assertSame(5, User::query()->where('email', DemoSeeder::DEMO_EMAIL)->firstOrFail()->habits()->count());
    }

    public function test_remember_me_checkbox_persists_remember_token_and_recaller_cookie(): void
    {
        $user = User::factory()->create([
            'email' => 'fiel@exemplo.com',
            'password' => '123456',
            'remember_token' => null,
        ]);

        // Login SEM marcar "Lembrar de mim"
        $this->post(route('auth.login'), [
            'email' => 'fiel@exemplo.com',
            'password' => '123456',
        ])->assertRedirect(route('habits.index'));

        $this->assertNull($user->fresh()->remember_token);

        $this->post(route('auth.logout'));

        // Login MARCANDO "Lembrar de mim"
        $response = $this->post(route('auth.login'), [
            'email' => 'fiel@exemplo.com',
            'password' => '123456',
            'remember' => '1',
        ]);

        $response->assertRedirect(route('habits.index'))
            ->assertCookie(auth()->guard()->getRecallerName());

        $this->assertNotNull($user->fresh()->remember_token);
    }
}
