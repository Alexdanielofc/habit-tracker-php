<?php

use App\Enums\HabitCategory;
use App\Enums\HabitColor;

it('mapeia todas as categorias com rótulos em português e cores padrão válidas', function (HabitCategory $category, string $expectedLabel, HabitColor $expectedColor) {
    expect($category->label())->toBe($expectedLabel)
        ->and($category->defaultColor())->toBe($expectedColor);
})->with([
    'saúde' => [HabitCategory::Saude, 'Saúde', HabitColor::Emerald],
    'estudos' => [HabitCategory::Estudos, 'Estudos', HabitColor::Blue],
    'trabalho' => [HabitCategory::Trabalho, 'Trabalho', HabitColor::Violet],
    'finanças' => [HabitCategory::Financas, 'Finanças', HabitColor::Amber],
    'pessoal' => [HabitCategory::Pessoal, 'Pessoal', HabitColor::Rose],
]);

it('fornece classes visuais compatíveis com Light e Dark Mode para todas as cores', function (HabitColor $color) {
    expect($color->label())->not->toBeEmpty()
        ->and($color->badgeClasses())->toContain('dark:')
        ->and($color->dotClasses())->toContain('dark:')
        ->and($color->ringClasses())->toContain('peer-checked:');
})->with(HabitColor::cases());
