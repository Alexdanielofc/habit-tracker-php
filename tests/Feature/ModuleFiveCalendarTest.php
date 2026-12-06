<?php

namespace Tests\Feature;

use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\User;
use App\Services\HabitCalendarService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ModuleFiveCalendarTest extends TestCase
{
    use RefreshDatabase;

    public function test_calendar_navigation_is_unlocked_and_avoids_month_overflow_on_day_31(): void
    {
        $user = User::factory()->create();
        $habit = Habit::factory()->create([
            'user_id' => $user->id,
            'name' => 'Leitura diária',
        ]);

        // Simula dia 31 de março para garantir que subMonth/addMonth não pule fevereiro ou abril
        $march31 = Carbon::create(2026, 3, 31);
        $calendar = app(HabitCalendarService::class)->buildMonth(
            user: $user,
            habits: collect([$habit]),
            monthParam: '2026-03',
            selectedDateParam: '2026-03-31',
            referenceToday: $march31,
        );

        $this->assertSame('2026-02', $calendar->previousMonthParam);
        $this->assertSame('2026-04', $calendar->nextMonthParam);

        $response = $this->actingAs($user)->get(route('habits.calendar', [
            'month' => '2026-11',
            'date' => '2026-11-15',
        ]));

        $response->assertOk()
            ->assertDontSee('Calendário 🔒')
            ->assertSee('Novembro de 2026')
            ->assertSee('Leitura diária');
    }

    public function test_user_can_toggle_habit_on_past_date_and_remains_on_selected_month_and_day(): void
    {
        $user = User::factory()->create();
        $habit = Habit::factory()->create([
            'user_id' => $user->id,
            'name' => 'Treino funcional',
        ]);

        $pastDate = Carbon::today()->subDays(5);
        $pastDateString = $pastDate->toDateString();

        // Marca retroativamente
        $this->actingAs($user)
            ->post(route('habits.calendar.toggle', $habit), [
                'date' => $pastDateString,
            ])
            ->assertRedirect(route('habits.calendar', [
                'month' => $pastDate->format('Y-m'),
                'date' => $pastDateString,
            ]))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('habit_logs', [
            'user_id' => $user->id,
            'habit_id' => $habit->id,
            'completed_at' => $pastDateString,
        ]);

        // Desmarca na mesma data passada
        $this->actingAs($user)
            ->post(route('habits.calendar.toggle', $habit), [
                'date' => $pastDateString,
            ])
            ->assertRedirect(route('habits.calendar', [
                'month' => $pastDate->format('Y-m'),
                'date' => $pastDateString,
            ]))
            ->assertSessionHas('warning');

        $this->assertDatabaseMissing('habit_logs', [
            'habit_id' => $habit->id,
            'completed_at' => $pastDateString,
        ]);
    }

    public function test_calendar_blocks_marking_habits_on_future_dates(): void
    {
        $user = User::factory()->create();
        $habit = Habit::factory()->create(['user_id' => $user->id]);
        $tomorrow = Carbon::tomorrow()->toDateString();

        $response = $this->actingAs($user)
            ->from(route('habits.calendar'))
            ->post(route('habits.calendar.toggle', $habit), [
                'date' => $tomorrow,
            ]);

        $response->assertRedirect(route('habits.calendar'))
            ->assertSessionHasErrors([
                'date' => 'Não é permitido marcar hábitos em datas futuras.',
            ]);

        $this->assertSame(0, HabitLog::query()->count());
    }

    public function test_user_cannot_toggle_another_users_habit_via_calendar(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $habit = Habit::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($intruder)
            ->post(route('habits.calendar.toggle', $habit), [
                'date' => Carbon::today()->toDateString(),
            ])
            ->assertForbidden();
    }
}
