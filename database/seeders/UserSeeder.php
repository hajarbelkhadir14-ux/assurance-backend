<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. L'ADMINISTRATEUR
        User::create([
            'name' => 'Directeur Assurance',
            'user_id' => 'ADM-001',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // 2. L'EMPLOYÉ (Gestionnaire)
        User::create([
            'name' => 'Jean Gestionnaire',
            'user_id' => 'EMP-001',
            'password' => Hash::make('staff123'),
            'role' => 'employe',
        ]);

        // 3. LE CLIENT (Assuré)
        User::create([
            'name' => 'Mme Sophie Client',
            'num_police' => 'AU11202302364257',
            'password' => Hash::make('client123'),
            'role' => 'client',
        ]);

        // 4. L'EXPERT
        User::create([
            'name' => 'Expert Auto 24',
            'num_agrement' => 'EXP-777',
            'password' => Hash::make('expert123'),
            'role' => 'expert',
        ]);
    }
}