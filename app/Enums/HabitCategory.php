<?php

namespace App\Enums;

enum HabitCategory: string
{
    case Saude = 'saude';
    case Estudos = 'estudos';
    case Trabalho = 'trabalho';
    case Financas = 'financas';
    case Pessoal = 'pessoal';

    public function label(): string
    {
        return match ($this) {
            self::Saude => 'Saúde',
            self::Estudos => 'Estudos',
            self::Trabalho => 'Trabalho',
            self::Financas => 'Finanças',
            self::Pessoal => 'Pessoal',
        };
    }

    public function defaultColor(): HabitColor
    {
        return match ($this) {
            self::Saude => HabitColor::Emerald,
            self::Estudos => HabitColor::Blue,
            self::Trabalho => HabitColor::Violet,
            self::Financas => HabitColor::Amber,
            self::Pessoal => HabitColor::Rose,
        };
    }
}
