<?php

use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\User;
use App\Services\HabitCalendarService;
use Illuminate\Support\Carbon;

it('destrava navegação do Calendário, navega entre meses e evita month overflow em dias 31', function () {
    $user = User::factory()->create();
    $habit = Habit::factory()->create(['user_id' => $user->id, 'name' => 'Estudar SQL']);

    $calendar = app(HabitCalendarService::class)->buildMonth(
        user: $user,
        habits: collect([$habit]),
        monthParam: '2026-03',
        selectedDateParam: '2026-03-31',
        referenceToday: Carbon::create(2026, 3, 31),
    );

    expect($calendar->previousMonthParam)->toBe('2026-02')
        ->and($calendar->nextMonthParam)->toBe('2026-04');

    $this->actingAs($user)
        ->get(route('habits.calendar', ['month' => '2026-10', 'date' => '2026-10-12']))
        ->assertOk()
        ->assertDontSee('Calendário 🔒')
        ->assertSee('Outubro de 2026')
        ->assertSee('Estudar SQL');
});

it('permite marcar e desmarcar hábitos em datas passadas mantendo o mês e o dia selecionados', function () {
    $user = User::factory()->create();
    $habit = Habit::factory()->create(['user_id' => $user->id]);
    $pastDate = Carbon::today()->subDays(6);
    $pastDateString = $pastDate->toDateString();

    $this->actingAs($user)
        ->post(route('habits.calendar.toggle', $habit), ['date' => $pastDateString])
        ->assertRedirect(route('habits.calendar', [
            'month' => $pastDate->format('Y-m'),
            'date' => $pastDateString,
        ]))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('habit_logs', [
        'habit_id' => $habit->id,
        'completed_at' => $pastDateString,
    ]);

    $this->actingAs($user)
        ->post(route('habits.calendar.toggle', $habit), ['date' => $pastDateString])
        ->assertRedirect(route('habits.calendar', [
            'month' => $pastDate->format('Y-m'),
            'date' => $pastDateString,
        ]))
        ->assertSessionHas('warning');

    $this->assertDatabaseMissing('habit_logs', [
        'habit_id' => $habit->id,
        'completed_at' => $pastDateString,
    ]);
});

it('bloqueia tentativa de marcar hábito em data futura no Calendário', function () {
    $user = User::factory()->create();
    $habit = Habit::factory()->create(['user_id' => $user->id]);
    $tomorrow = Carbon::tomorrow()->toDateString();

    $this->actingAs($user)
        ->from(route('habits.calendar'))
        ->post(route('habits.calendar.toggle', $habit), ['date' => $tomorrow])
        ->assertRedirect(route('habits.calendar'))
        ->assertSessionHasErrors([
            'date' => 'Não é permitido marcar hábitos em datas futuras.',
        ]);

    expect(HabitLog::query()->count())->toBe(0);
});
