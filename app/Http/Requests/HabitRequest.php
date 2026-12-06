<?php

namespace App\Http\Requests;

use App\Enums\HabitCategory;
use App\Enums\HabitColor;
use App\Models\Habit;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HabitRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    protected function prepareForValidation(): void
    {
        $habit = $this->route('habit');
        $existingHabit = $habit instanceof Habit ? $habit : null;

        if (! $this->has('category')) {
            $this->merge([
                'category' => $existingHabit?->category?->value ?? HabitCategory::Pessoal->value,
            ]);
        }

        if (! $this->has('color')) {
            $this->merge([
                'color' => $existingHabit?->color?->value ?? HabitColor::Blue->value,
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $habit = $this->route('habit');

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('habits', 'name')
                    ->where(fn ($query) => $query->where('user_id', $this->user()->id))
                    ->ignore($habit),
            ],
            'category' => [
                'required',
                Rule::enum(HabitCategory::class),
            ],
            'color' => [
                'required',
                Rule::enum(HabitColor::class),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'O nome é obrigatório.',
            'name.string' => 'Deve ser um texto válido.',
            'name.max' => 'Deve ter no máximo 255 caracteres.',
            'name.unique' => 'Você já possui um hábito com esse nome.',
            'category.required' => 'Selecione uma categoria para o hábito.',
            'category.Illuminate\Validation\Rules\Enum' => 'A categoria selecionada é inválida.',
            'color.required' => 'Selecione uma cor para o hábito.',
            'color.Illuminate\Validation\Rules\Enum' => 'A cor selecionada é inválida.',
        ];
    }
}
