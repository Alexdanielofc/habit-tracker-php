<?php

namespace App\Http\Requests;

use App\Models\Habit;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

class ToggleHabitDateRequest extends FormRequest
{
    public function authorize(): bool
    {
        $habit = $this->route('habit');

        if (! $this->user() || ! $habit instanceof Habit) {
            return false;
        }

        return $this->user()->can('toggle', $habit);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'date' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:'.Carbon::today()->toDateString(),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'date.required' => 'Selecione uma data válida.',
            'date.date_format' => 'O formato da data informada é inválido.',
            'date.before_or_equal' => 'Não é permitido marcar hábitos em datas futuras.',
        ];
    }
}
