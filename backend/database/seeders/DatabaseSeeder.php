<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Appointment;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Créer un admin
        $admin = User::factory()->admin()->create([
            'name' => 'Admin User',
            'email' => 'admin@timyo.com',
            'password' => bcrypt('password'),
        ]);

        // Créer un utilisateur normal
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'user@timyo.com',
            'password' => bcrypt('password'),
        ]);

        // Créer 5 autres utilisateurs
        $otherUsers = User::factory(5)->create();

        // Créer des rendez-vous pour chaque utilisateur
        foreach ([$user, ...$otherUsers] as $u) {
            Appointment::factory(3)->create([
                'user_id' => $u->id,
            ]);
        }

        // Créer quelques rendez-vous pour l'admin aussi
        Appointment::factory(2)->create([
            'user_id' => $admin->id,
        ]);
    }
}