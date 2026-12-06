<?php

use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\User;
use Database\Seeders\DemoSeeder;

it('aplica cabeçalhos de segurança OWASP em respostas web e HSTS sob HTTPS', function () {
    $response = $this->get(route('site.index'));

    $response->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');

    expect($response->headers->get('Content-Security-Policy'))
        ->toContain("default-src 'self'")
        ->toContain("frame-ancestors 'self'");

    $httpsResponse = $this->get('https://localhost/privacidade');
    $httpsResponse->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
});

it('renderiza Skip Link WCAG 2.2, meta description e páginas públicas de Privacidade (LGPD) e Termos', function () {
    $home = $this->get(route('site.index'));
    $home->assertOk()
        ->assertSee('href="#conteudo-principal"', false)
        ->assertSee('id="conteudo-principal"', false)
        ->assertSee('meta name="description"', false);

    $this->get(route('site.privacy'))
        ->assertOk()
        ->assertSee('Aviso de Privacidade')
        ->assertSee('Lei nº 13.709/2018 (LGPD)');

    $this->get(route('site.terms'))
        ->assertOk()
        ->assertSee('Termos de Uso');
});

it('permite ao titular excluir permanentemente sua conta e dados mediante senha atual (LGPD Art. 18)', function () {
    $user = User::factory()->create([
        'email' => 'titular@exemplo.com',
        'password' => 'minha-senha-forte',
    ]);
    $habit = Habit::factory()->create(['user_id' => $user->id]);
    HabitLog::query()->create([
        'user_id' => $user->id,
        'habit_id' => $habit->id,
        'completed_at' => now()->toDateString(),
    ]);

    // Senha incorreta não apaga a conta
    $this->actingAs($user)
        ->from(route('habit.settings'))
        ->delete(route('account.destroy'), ['password' => 'senha-errada'])
        ->assertRedirect(route('habit.settings'))
        ->assertSessionHasErrorsIn('deleteAccount', ['password']);

    $this->assertDatabaseHas('users', ['id' => $user->id]);

    // Senha correta apaga usuário + hábitos + logs em cascata e encerra sessão
    $this->actingAs($user)
        ->delete(route('account.destroy'), ['password' => 'minha-senha-forte'])
        ->assertRedirect(route('site.index'))
        ->assertSessionHas('success');

    $this->assertGuest();
    $this->assertDatabaseMissing('users', ['id' => $user->id]);
    $this->assertDatabaseMissing('habits', ['id' => $habit->id]);
    $this->assertDatabaseMissing('habit_logs', ['habit_id' => $habit->id]);
});

it('protege a Conta Demo pública contra tentativa de exclusão', function () {
    $demoUser = app(DemoSeeder::class)->seedDemoAccount();

    $this->actingAs($demoUser)
        ->delete(route('account.destroy'), ['password' => 'demo12345'])
        ->assertRedirect(route('habit.settings'))
        ->assertSessionHas('warning');

    $this->assertDatabaseHas('users', ['email' => DemoSeeder::DEMO_EMAIL]);
});

it('exibe página 404 personalizada em Português e inclui utilitários de backup/restauração', function () {
    $this->get('/rota-que-nao-existe-404')
        ->assertNotFound()
        ->assertSee('Página não encontrada');

    expect(file_exists(base_path('backup.bat')))->toBeTrue()
        ->and(file_exists(base_path('restaurar.bat')))->toBeTrue()
        ->and(file_exists(base_path('scripts/executar-backup.ps1')))->toBeTrue()
        ->and(file_exists(base_path('scripts/restaurar-backup.ps1')))->toBeTrue();
});
