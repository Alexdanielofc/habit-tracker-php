<?php

use Illuminate\Support\Facades\DB;

it('executa a suíte de testes exclusivamente no banco MySQL dedicado habit_tracker_test', function () {
    expect(config('database.default'))->toBe('mysql')
        ->and(DB::connection()->getDriverName())->toBe('mysql')
        ->and(DB::connection()->getDatabaseName())->toBe('habit_tracker_test');
});
