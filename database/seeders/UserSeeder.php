<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Alex Daniel',
            'email' => 'alexdaniel@gmail.com',
            'password' => '123456',
        ]);
    }
}
