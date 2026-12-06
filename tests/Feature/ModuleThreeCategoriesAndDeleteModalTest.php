<?php

namespace Tests\Feature;

use App\Enums\HabitCategory;
use App\Enums\HabitColor;
use App\Models\Habit;
use App\Models\HabitLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModuleThreeCategoriesAndDeleteModalTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_and_update_habit_with_category_and_color(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('habits.store'), [
                'name' => 'Estudar Laravel 13',
                'category' => HabitCategory::Estudos->value,
                'color' => HabitColor::Violet->value,
            ])
            ->assertRedirect(route('habits.index'));

        $habit = Habit::query()->where('user_id', $user->id)->firstOrFail();

        $this->assertSame(HabitCategory::Estudos, $habit->category);
        $this->assertSame(HabitColor::Violet, $habit->color);

        $this->actingAs($user)
            ->get(route('habits.index'))
            ->assertOk()
            ->assertSee('Estudar Laravel 13')
            ->assertSee('Estudos');

        $this->actingAs($user)
            ->put(route('habits.update', $habit), [
                'name' => 'Revisar Finanças Pessoais',
                'category' => HabitCategory::Financas->value,
                'color' => HabitColor::Amber->value,
            ])
            ->assertRedirect(route('habits.index'));

        $habit->refresh();
        $this->assertSame('Revisar Finanças Pessoais', $habit->name);
        $this->assertSame(HabitCategory::Financas, $habit->category);
        $this->assertSame(HabitColor::Amber, $habit->color);
    }

    public function test_habit_rejects_invalid_category_and_color_values(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->post(route('habits.store'), [
                'name' => 'Hábito inválido',
                'category' => 'inexistente',
                'color' => 'neon-invalido',
            ]);

        $response->assertSessionHasErrors(['category', 'color']);
        $this->assertDatabaseCount('habits', 0);
    }

    public function test_settings_page_renders_native_delete_dialog_and_delete_cascades_logs(): void
    {
        $user = User::factory()->create();
        $habit = Habit::factory()->create([
            'user_id' => $user->id,
            'name' => 'Correr 5km',
            'category' => HabitCategory::Saude->value,
            'color' => HabitColor::Emerald->value,
        ]);

        HabitLog::query()->create([
            'user_id' => $user->id,
            'habit_id' => $habit->id,
            'completed_at' => now()->toDateString(),
        ]);

        $response = $this->actingAs($user)->get(route('habit.settings'));

        $response->assertOk()
            ->assertSee('id="confirm-delete-dialog"', false)
            ->assertSee('data-delete-habit', false)
            ->assertSee('Correr 5km')
            ->assertSee('Saúde')
            ->assertSee('Todo o histórico de dias concluídos deste hábito também será removido permanentemente.');

        $this->actingAs($user)
            ->delete(route('habits.destroy', $habit))
            ->assertRedirect(route('habits.index'))
            ->assertSessionHas('success', 'Hábito deletado com sucesso!');

        $this->assertDatabaseMissing('habits', ['id' => $habit->id]);
        $this->assertDatabaseMissing('habit_logs', ['habit_id' => $habit->id]);
    }
}
