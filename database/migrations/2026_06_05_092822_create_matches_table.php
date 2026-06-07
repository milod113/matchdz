<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipe_domicile_id')->constrained('teams');
            $table->foreignId('equipe_exterieur_id')->constrained('teams');
            $table->foreignId('arbitre_id')->nullable()->constrained('users');
            $table->integer('score_domicile')->nullable();
            $table->integer('score_exterieur')->nullable();
            
            $table->boolean('valide_arbitre')->default(false);
            $table->boolean('valide_capitaine_domicile')->default(false);
            $table->boolean('valide_capitaine_exterieur')->default(false);
            
            $table->string('statut')->default('pending');
            $table->timestamp('date_match');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
