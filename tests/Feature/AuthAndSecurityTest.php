<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('permite cadastrar novo usuário, criptografa a senha e autentica imediatamente', function () {
    $response = $this->post(route('auth.register'), [
        'name' => 'Alex Nunes',
        'email' => 'alex@habittracker.test',
        'password' => 'segredo123',
        'password_confirmation' => 'segredo123',
    ]);

    $response->assertRedirect(route('habits.index'));
    $this->assertAuthenticated();

    $user = User::query()->where('email', 'alex@habittracker.test')->firstOrFail();
    expect($user->name)->toBe('Alex Nunes')
        ->and(Hash::check('segredo123', $user->password))->toBeTrue();
});

it('autentica usuário válido, regenera sessão e permite encerrar a sessão no logout', function () {
    $user = User::factory()->create([
        'email' => 'marujo@exemplo.com',
        'password' => 'senha123',
    ]);

    $this->post(route('auth.login'), [
        'email' => 'marujo@exemplo.com',
        'password' => 'senha123',
    ])->assertRedirect(route('habits.index'));

    $this->assertAuthenticatedAs($user);

    $this->post(route('auth.logout'))
        ->assertRedirect(route('site.index'));

    $this->assertGuest();
});

it('retorna mensagem única genérica em falha de login sem enumerar e-mails e preserva o input', function () {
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
});

it('persiste remember_token e cookie recaller apenas quando Lembrar de mim é marcado', function () {
    $user = User::factory()->create([
        'email' => 'persistente@exemplo.com',
        'password' => '123456',
        'remember_token' => null,
    ]);

    $this->post(route('auth.login'), [
        'email' => 'persistente@exemplo.com',
        'password' => '123456',
    ])->assertRedirect(route('habits.index'));

    expect($user->fresh()->remember_token)->toBeNull();

    $this->post(route('auth.logout'));

    $response = $this->post(route('auth.login'), [
        'email' => 'persistente@exemplo.com',
        'password' => '123456',
        'remember' => '1',
    ]);

    $response->assertRedirect(route('habits.index'))
        ->assertCookie(auth()->guard()->getRecallerName());

    expect($user->fresh()->remember_token)->not->toBeNull();
});

it('redireciona usuários autenticados para o painel ao tentar acessar rotas guest', function (string $routeName) {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route($routeName))
        ->assertRedirect(route('habits.index'));
})->with([
    'tela de login' => ['site.login'],
    'tela de cadastro' => ['site.register'],
]);

it('redireciona visitantes não autenticados para a tela de login nas rotas protegidas', function (string $routeName) {
    $this->get(route($routeName))
        ->assertRedirect(route('site.login'));
})->with([
    'painel hoje' => ['habits.index'],
    'histórico anual' => ['habits.history'],
    'calendário mensal' => ['habits.calendar'],
    'gerenciar hábitos' => ['habit.settings'],
]);

it('aplica rate limiting (HTTP 429) após 5 tentativas consecutivas de login', function () {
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
});
