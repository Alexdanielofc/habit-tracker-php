<?php

it('mantém configuração padrão exclusiva em MySQL e política segura de cookies SameSite=lax', function () {
    $envExample = file_get_contents(base_path('.env.example'));

    expect(config('database.default'))->toBe('mysql')
        ->and($envExample)->toContain('DB_CONNECTION=mysql')
        ->and($envExample)->toContain('DB_DATABASE=habit_tracker')
        ->and($envExample)->toContain('SESSION_SAME_SITE=lax')
        ->and($envExample)->not->toContain('DB_CONNECTION=sqlite');
});

it('inclui todos os scripts e lançadores da estrutura portátil em pasta única', function (string $relativePath) {
    expect(file_exists(base_path($relativePath)))->toBeTrue();
})->with([
    'iniciar.bat' => ['iniciar.bat'],
    'primeira-execucao.bat' => ['primeira-execucao.bat'],
    'parar.bat' => ['parar.bat'],
    'criar-atalho.bat' => ['criar-atalho.bat'],
    'LEIA-ME.txt' => ['LEIA-ME.txt'],
    'scripts/bootstrap.ps1' => ['scripts/bootstrap.ps1'],
    'scripts/iniciar-servicos.ps1' => ['scripts/iniciar-servicos.ps1'],
    'scripts/parar-servicos.ps1' => ['scripts/parar-servicos.ps1'],
    'scripts/criar-atalho.ps1' => ['scripts/criar-atalho.ps1'],
    'scripts/gerar-icone.ps1' => ['scripts/gerar-icone.ps1'],
    'scripts/montar-pacote.ps1' => ['scripts/montar-pacote.ps1'],
]);
