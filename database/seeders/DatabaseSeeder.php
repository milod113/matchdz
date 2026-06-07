<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🚀 Démarrage du seeding de la base de données MatchDZ...');

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $this->call([
            UserSeeder::class,
            TeamSeeder::class,
            MatchSeeder::class,
            MatchRequestSeeder::class,
        ]);

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $this->command->info('✅ Seeding terminé avec succès!');
        $this->command->info('');
        $this->command->info('📊 Résumé des données:');
        $this->command->info('   - 50 utilisateurs (5 admins, 15 arbitres, 30 capitaines)');
        $this->command->info('   - 24 équipes avec statistiques');
        $this->command->info('   - 65 matchs (15 pending, 20 played, 25 validated, 5 disputed)');
        $this->command->info('   - 26 demandes de match');
        $this->command->info('');
        $this->command->info('🔐 Comptes de test:');
        $this->command->info('   Admin: admin@matchdz.com / password');
        $this->command->info('   Arbitre: arbitre0@matchdz.com / password');
        $this->command->info('   Capitaine: capitaine0@matchdz.com / password');
    }
}
