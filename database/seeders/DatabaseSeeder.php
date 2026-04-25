<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // The User model has 'password' => 'hashed' cast, so no need for Hash::make()
        User::updateOrCreate(
            ['email' => 'hr@smart.com'],
            [
                'name' => 'Gestor RH',
                'password' => 'password',
                'cpf' => '000.000.000-00',
                'address' => 'Sede Principal',
                'position' => 'Diretor de RH',
                'hire_date' => Carbon::parse('2020-01-01'),
                'role' => 'hr',
            ]
        );

        // Create a demo employee
        User::updateOrCreate(
            ['email' => 'funcionario@smart.com'],
            [
                'name' => 'Maria Santos',
                'password' => 'password',
                'cpf' => '111.111.111-11',
                'address' => 'Rua das Flores, 123 - Centro',
                'position' => 'Desenvolvedora',
                'hire_date' => Carbon::parse('2024-03-15'),
                'role' => 'employee',
            ]
        );
    }
}
