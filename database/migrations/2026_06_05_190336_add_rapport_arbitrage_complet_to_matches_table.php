<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('matches', function (Blueprint $table) {
            $table->boolean('rapport_arbitrage_complet')
                ->default(false)
                ->after('valide_capitaine_exterieur')
                ->comment('Indique si les deux rapports d\'arbitrage ont été soumis');
        });
    }

    public function down(): void
    {
        Schema::table('matches', function (Blueprint $table) {
            $table->dropColumn('rapport_arbitrage_complet');
        });
    }
};
