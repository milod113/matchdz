<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_reports', function (Blueprint $table) {
            $table->id();
            
            $table->foreignId('match_id')
                ->constrained('matches')
                ->onDelete('cascade');
            
            $table->foreignId('team_id')
                ->constrained('teams')
                ->onDelete('cascade');
            
            $table->foreignId('referee_id')
                ->constrained('users')
                ->onDelete('cascade');
            
            $table->unsignedTinyInteger('fair_play')
                ->comment('Note de 1 à 5 - Comportement fair-play');
            
            $table->unsignedTinyInteger('respect_horaires')
                ->comment('Note de 1 à 5 - Ponctualité et respect des horaires');
            
            $table->unsignedTinyInteger('langage')
                ->comment('Note de 1 à 5 - Langage utilisé sur le terrain');
            
            $table->unsignedTinyInteger('absence_agressivite')
                ->comment('Note de 1 à 5 - Absence d\'agressivité');
            
            $table->decimal('note_moyenne', 3, 2)
                ->comment('Moyenne calculée des 4 critères');
            
            $table->text('commentaire')->nullable()
                ->comment('Commentaire libre de l\'arbitre');
            
            $table->timestamps();
            
            $table->unique(['match_id', 'team_id'], 'match_report_unique')
                ->comment('Un rapport par équipe par match');
            
            $table->index(['team_id', 'created_at'], 'team_reports_idx')
                ->comment('Index pour calcul rapide de la réputation');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_reports');
    }
};
