<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            $table->decimal('reputation_score', 3, 2)
                ->default(0)
                ->after('nombre_defaites')
                ->comment('Note moyenne de réputation basée sur les rapports d\'arbitrage');
            
            $table->unsignedInteger('reputation_count')
                ->default(0)
                ->after('reputation_score')
                ->comment('Nombre de rapports d\'arbitrage reçus');
        });
    }

    public function down(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            $table->dropColumn(['reputation_score', 'reputation_count']);
        });
    }
};
