<?php

use App\Enums\HabitCategory;
use App\Enums\HabitColor;
use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\User;

it('permite criar, editar e excluir hábito com categoria, cor e remoção em cascata do histórico', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('habits.store'), [
            'name' => 'Estudar Arquitetura Limpa',
            'category' => HabitCategory::Estudos->value,
            'color' => HabitColor::Blue->value,
        ])
        ->assertRedirect(route('habits.index'))
        ->assertSessionHas('success', 'Hábito criado com sucesso!');

    $habit = Habit::query()->where('user_id', $user->id)->firstOrFail();

    expect($habit->category)->toBe(HabitCategory::Estudos)
        ->and($habit->color)->toBe(HabitColor::Blue);

    // Atualiza hábito mantendo ou alterando categoria/cor
    $this->actingAs($user)
        ->put(route('habits.update', $habit), [
            'name' => 'Revisar Investimentos',
            'category' => HabitCategory::Financas->value,
            'color' => HabitColor::Amber->value,
        ])
        ->assertRedirect(route('habits.index'))
        ->assertSessionHas('success', 'Hábito atualizado com sucesso!');

    $habit->refresh();
    expect($habit->name)->toBe('Revisar Investimentos')
        ->and($habit->category)->toBe(HabitCategory::Financas)
        ->and($habit->color)->toBe(HabitColor::Amber);

    HabitLog::query()->create([
        'user_id' => $user->id,
        'habit_id' => $habit->id,
        'completed_at' => now()->toDateString(),
    ]);

    // Exclui hábito e verifica flash success + cascade delete nos logs
    $this->actingAs($user)
        ->delete(route('habits.destroy', $habit))
        ->assertRedirect(route('habits.index'))
        ->assertSessionHas('success', 'Hábito deletado com sucesso!');

    $this->assertDatabaseMissing('habits', ['id' => $habit->id]);
    $this->assertDatabaseMissing('habit_logs', ['habit_id' => $habit->id]);
});

it('permite nomes iguais para usuários distintos, mas bloqueia duplicidade no mesmo usuário', function () {
    $userA = User::factory()->create();
    $userB = User::factory()->create();

    $this->actingAs($userA)
        ->post(route('habits.store'), ['name' => 'Caminhar 5km'])
        ->assertRedirect(route('habits.index'));

    $this->actingAs($userB)
        ->post(route('habits.store'), ['name' => 'Caminhar 5km'])
        ->assertRedirect(route('habits.index'));

    expect(Habit::query()->where('name', 'Caminhar 5km')->count())->toBe(2);

    // Mesmo usuário tentando repetir o nome deve falhar
    $this->actingAs($userA)
        ->post(route('habits.store'), ['name' => 'Caminhar 5km'])
        ->assertSessionHasErrors([
            'name' => 'Você já possui um hábito com esse nome.',
        ]);

    expect(Habit::query()->where('user_id', $userA->id)->count())->toBe(1);
});

it('rejeita payloads inválidos na validação do HabitRequest', function (array $payload, string $invalidField) {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('habits.store'), $payload)
        ->assertSessionHasErrors($invalidField);

    expect(Habit::query()->count())->toBe(0);
})->with([
    'nome vazio' => [['name' => ''], 'name'],
    'nome acima de 255 caracteres' => [['name' => str_repeat('A', 256)], 'name'],
    'categoria inexistente' => [['name' => 'Meditar', 'category' => 'invalida'], 'category'],
    'cor inexistente' => [['name' => 'Meditar', 'color' => 'neon-rosa'], 'color'],
]);

it('marca e desmarca hábito no dia atual pela rota toggle', function () {
    $user = User::factory()->create();
    $habit = Habit::factory()->create(['user_id' => $user->id]);

    $this->actingAs($user)
        ->post(route('habit.toggle', $habit))
        ->assertRedirect(route('habits.index'))
        ->assertSessionHas('success');

    expect(HabitLog::query()->where('habit_id', $habit->id)->count())->toBe(1);

    $this->actingAs($user)
        ->post(route('habit.toggle', $habit))
        ->assertRedirect(route('habits.index'))
        ->assertSessionHas('warning');

    expect(HabitLog::query()->where('habit_id', $habit->id)->count())->toBe(0);
});

it('exibe histórico do ano atual mesmo sem logs e retorna 404 para ano inexistente', function () {
    $user = User::factory()->create();
    $habit = Habit::factory()->create(['user_id' => $user->id, 'name' => 'Alongamento']);

    $this->actingAs($user)
        ->get(route('habits.history'))
        ->assertOk()
        ->assertViewIs('habits.history')
        ->assertViewHas('selectedYear', now()->year)
        ->assertSee('Alongamento');

    $this->actingAs($user)
        ->get(route('habits.history', 1999))
        ->assertNotFound();
});

it('renderiza modal nativo <dialog> de confirmação de exclusão em Gerenciar Hábitos', function () {
    $user = User::factory()->create();
    Habit::factory()->create([
        'user_id' => $user->id,
        'name' => 'Hábito Protegido',
    ]);

    $this->actingAs($user)
        ->get(route('habit.settings'))
        ->assertOk()
        ->assertSee('id="confirm-delete-dialog"', false)
        ->assertSee('data-delete-habit', false)
        ->assertSee('Hábito Protegido');
});
