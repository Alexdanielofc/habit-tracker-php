<?php

namespace Tests\Feature;

use App\Models\Habit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModuleOneFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_habit_policy_view_allows_only_the_habit_owner(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $habit = Habit::factory()->create(['user_id' => $owner->id]);

        $this->assertTrue($owner->can('view', $habit));
        $this->assertFalse($intruder->can('view', $habit));
    }

    public function test_user_cannot_delete_or_toggle_another_users_habit(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $habit = Habit::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($intruder)
            ->delete(route('habits.destroy', $habit))
            ->assertForbidden();

        $this->actingAs($intruder)
            ->post('/dashboard/habits/'.$habit->id.'/toggle')
            ->assertForbidden();

        $this->assertDatabaseHas('habits', ['id' => $habit->id]);
    }

    public function test_guest_middleware_redirects_authenticated_users_to_habits_index(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('site.login'))
            ->assertRedirect(route('habits.index'));

        $this->actingAs($user)
            ->get(route('site.register'))
            ->assertRedirect(route('habits.index'));
    }

    public function test_auth_middleware_redirects_guests_to_login_page(): void
    {
        $this->get(route('habits.index'))
            ->assertRedirect(route('site.login'));
    }

    public function test_login_returns_generic_credential_error_and_preserves_email(): void
    {
        User::factory()->create([
            'email' => 'marujo@exemplo.com',
            'password' => 'senha-correta',
        ]);

        $response = $this->from(route('site.login'))->post(route('auth.login'), [
            'email' => 'marujo@exemplo.com',
            'password' => 'senha-errada',
        ]);

        $response->assertRedirect(route('site.login'))
            ->assertSessionHasErrors([
                'email' => 'As credenciais informadas não conferem.',
            ])
            ->assertSessionDoesntHaveErrors('password')
            ->assertSessionHasInput('email', 'marujo@exemplo.com');
    }

    public function test_login_is_rate_limited_after_five_attempts(): void
    {
        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post(route('auth.login'), [
                'email' => 'ataque@exemplo.com',
                'password' => '123456',
            ])->assertStatus(302);
        }

        $this->post(route('auth.login'), [
            'email' => 'ataque@exemplo.com',
            'password' => '123456',
        ])->assertTooManyRequests();
    }

    public function test_public_home_renders_valid_html_structure(): void
    {
        $response = $this->get(route('site.index'));

        $response->assertOk();
        $html = $response->getContent();

        $this->assertStringContainsString('<html lang="pt-BR">', $html);
        $this->assertLessThan(
            strpos($html, '</head>'),
            strpos($html, 'rel="manifest"'),
            'As tags <link> devem estar posicionadas antes do fechamento </head>.'
        );
    }
}
