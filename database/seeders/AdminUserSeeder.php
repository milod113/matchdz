<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@matchdz.com'],
            [
                'name' => 'Administrateur',
                'password' => Hash::make('password'),
                'type' => 'admin',
                'phone' => '0555000000',
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Utilisateur admin créé: admin@matchdz.com / password');
    }
}
