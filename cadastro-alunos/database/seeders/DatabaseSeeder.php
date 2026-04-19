<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Aluno
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('12345678'),
            'tipo' => 'aluno',
        ]);

        // Instrutor
        User::factory()->create([
            'name' => 'Instrutor',
            'email' => 'instrutor@gmail.com',
            'password' => bcrypt('12345678'),
            'tipo' => 'instrutor',
        ]);
    }
}