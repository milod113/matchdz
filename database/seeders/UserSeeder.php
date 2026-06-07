<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->delete();

        $faker = Faker::create('fr_FR');

        $prenomsMasculins = [
            'Mohamed', 'Ahmed', 'Yacine', 'Amine', 'Karim', 'Rachid', 'Sofiane', 'Bilal',
            'Hamza', 'Omar', 'Ali', 'Hassan', 'Mustapha', 'Khaled', 'Nassim', 'Redouane',
            'Toufik', 'Djamel', 'Samir', 'Nabil', 'Farid', 'Mourad', 'Said', 'Youcef',
            'Ibrahim', 'Ilyas', 'Mehdi', 'Rayan', 'Adam', 'Islem', 'Anis', 'Walid',
            'Zinedine', 'Riyad', 'Islam', 'Noureddine', 'Abdelkader', 'Moussa', 'Idriss', 'Tarek'
        ];

        $noms = [
            'Benali', 'Boudiaf', 'Khelifi', 'Mansouri', 'Benmoussa', 'Hadj', 'Brahimi', 'Cherif',
            'Meziane', 'Bouzid', 'Larbi', 'Hamdi', 'Saadi', 'Ferhat', 'Belkacem', 'Zerhouni',
            'Meddour', 'Ait Ahmed', 'Bencherif', 'Djelloul', 'Guechi', 'Hamiche', 'Kaci', 'Lounis',
            'Mokrani', 'Nait Ouarab', 'Ouadah', 'Rahmouni', 'Saidi', 'Touati', 'Zitouni', 'Amrani',
            'Bensaïd', 'Chouaki', 'Dahmane', 'Fares', 'Gherbi', 'Haddad', 'Ibrir', 'Khedairia'
        ];

        $villes = ['Alger', 'Oran', 'Constantine', 'Annaba', 'Blida', 'Sétif', 'Tlemcen', 'Béjaïa'];

        User::create([
            'name' => 'Administrateur Principal',
            'email' => 'admin@matchdz.com',
            'password' => Hash::make('password'),
            'type' => 'admin',
            'phone' => '0555000000',
            'email_verified_at' => now(),
        ]);

        for ($i = 0; $i < 4; $i++) {
            $prenom = $prenomsMasculins[array_rand($prenomsMasculins)];
            $nom = $noms[array_rand($noms)];
            User::create([
                'name' => "$prenom $nom",
                'email' => "admin{$i}@matchdz.com",
                'password' => Hash::make('password'),
                'type' => 'admin',
                'phone' => '0' . $faker->randomNumber(9, true),
                'email_verified_at' => now(),
            ]);
        }

        for ($i = 0; $i < 15; $i++) {
            $prenom = $prenomsMasculins[array_rand($prenomsMasculins)];
            $nom = $noms[array_rand($noms)];
            User::create([
                'name' => "$prenom $nom",
                'email' => "arbitre{$i}@matchdz.com",
                'password' => Hash::make('password'),
                'type' => 'arbitre',
                'phone' => '0' . $faker->randomNumber(9, true),
                'email_verified_at' => now(),
            ]);
        }

        for ($i = 0; $i < 30; $i++) {
            $prenom = $prenomsMasculins[array_rand($prenomsMasculins)];
            $nom = $noms[array_rand($noms)];
            User::create([
                'name' => "$prenom $nom",
                'email' => "capitaine{$i}@matchdz.com",
                'password' => Hash::make('password'),
                'type' => 'capitaine',
                'phone' => '0' . $faker->randomNumber(9, true),
                'email_verified_at' => now(),
            ]);
        }

        $this->command->info('50 utilisateurs créés (5 admins, 15 arbitres, 30 capitaines)');
    }
}
