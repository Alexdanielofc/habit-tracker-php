<?php

namespace App\Enums;

enum HabitColor: string
{
    case Blue = 'blue';
    case Emerald = 'emerald';
    case Amber = 'amber';
    case Violet = 'violet';
    case Rose = 'rose';

    public function label(): string
    {
        return match ($this) {
            self::Blue => 'Azul',
            self::Emerald => 'Esmeralda',
            self::Amber => 'Âmbar',
            self::Violet => 'Violeta',
            self::Rose => 'Rosa',
        };
    }

    /**
     * Classes Tailwind do badge da categoria (compatíveis com Light e Dark Mode).
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Blue => 'border-blue-200 bg-blue-50 text-blue-700 dark:border-blue-800/70 dark:bg-blue-950/60 dark:text-blue-300',
            self::Emerald => 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-800/70 dark:bg-emerald-950/60 dark:text-emerald-300',
            self::Amber => 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-800/70 dark:bg-amber-950/60 dark:text-amber-300',
            self::Violet => 'border-violet-200 bg-violet-50 text-violet-700 dark:border-violet-800/70 dark:bg-violet-950/60 dark:text-violet-300',
            self::Rose => 'border-rose-200 bg-rose-50 text-rose-700 dark:border-rose-800/70 dark:bg-rose-950/60 dark:text-rose-300',
        };
    }

    /**
     * Classes da bolinha / quadrado sólido (seletor e mapa anual).
     */
    public function dotClasses(): string
    {
        return match ($this) {
            self::Blue => 'bg-blue-600 dark:bg-blue-500',
            self::Emerald => 'bg-emerald-600 dark:bg-emerald-500',
            self::Amber => 'bg-amber-500 dark:bg-amber-400',
            self::Violet => 'bg-violet-600 dark:bg-violet-500',
            self::Rose => 'bg-rose-600 dark:bg-rose-500',
        };
    }

    /**
     * Classes do anel quando a cor está selecionada no formulário.
     */
    public function ringClasses(): string
    {
        return match ($this) {
            self::Blue => 'peer-checked:border-blue-600 peer-checked:ring-2 peer-checked:ring-blue-500/30 dark:peer-checked:border-blue-400',
            self::Emerald => 'peer-checked:border-emerald-600 peer-checked:ring-2 peer-checked:ring-emerald-500/30 dark:peer-checked:border-emerald-400',
            self::Amber => 'peer-checked:border-amber-500 peer-checked:ring-2 peer-checked:ring-amber-500/30 dark:peer-checked:border-amber-400',
            self::Violet => 'peer-checked:border-violet-600 peer-checked:ring-2 peer-checked:ring-violet-500/30 dark:peer-checked:border-violet-400',
            self::Rose => 'peer-checked:border-rose-600 peer-checked:ring-2 peer-checked:ring-rose-500/30 dark:peer-checked:border-rose-400',
        };
    }
}
