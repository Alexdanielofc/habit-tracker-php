<?php

use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\User;
use Illuminate\Support\Carbon;

it('garante isolamento completo da HabitPolicy impedindo Usuário B de acessar ou alterar hábitos do Usuário A', function () {
    $userA = User::factory()->create(['name' => 'Usuário A']);
    $userB = User::factory()->create(['name' => 'Usuário B']);

    $habitA = Habit::factory()->create([
        'user_id' => $userA->id,
        'name' => 'Meta Secreta do Usuário A',
    ]);

    // 1. Verificação direta da Policy (view, edit, update, delete, toggle)
    expect($userA->can('view', $habitA))->toBeTrue()
        ->and($userB->can('view', $habitA))->toBeFalse()
        ->and($userB->can('edit', $habitA))->toBeFalse()
        ->and($userB->can('update', $habitA))->toBeFalse()
        ->and($userB->can('delete', $habitA))->toBeFalse()
        ->and($userB->can('toggle', $habitA))->toBeFalse();

    // 2. Bloqueio HTTP 403 em todas as rotas mutáveis e de edição
    $this->actingAs($userB)
        ->get(route('habits.edit', $habitA))
        ->assertForbidden();

    $this->actingAs($userB)
        ->put(route('habits.update', $habitA), ['name' => 'Tentativa de Invasão'])
        ->assertForbidden();

    $this->actingAs($userB)
        ->delete(route('habits.destroy', $habitA))
        ->assertForbidden();

    $this->actingAs($userB)
        ->post(route('habit.toggle', $habitA))
        ->assertForbidden();

    $this->actingAs($userB)
        ->post(route('habits.calendar.toggle', $habitA), [
            'date' => Carbon::today()->toDateString(),
        ])
        ->assertForbidden();

    // Banco permanece intacto
    expect($habitA->fresh()->name)->toBe('Meta Secreta do Usuário A')
        ->and(HabitLog::query()->count())->toBe(0);

    // 3. Telas de listagem do Usuário B jamais exibem hábitos do Usuário A
    foreach (['habits.index', 'habits.history', 'habits.calendar', 'habit.settings'] as $routeName) {
        $this->actingAs($userB)
            ->get(route($routeName))
            ->assertOk()
            ->assertDontSee('Meta Secreta do Usuário A');
    }
});
