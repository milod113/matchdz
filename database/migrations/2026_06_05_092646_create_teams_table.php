<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
  Schema::create('teams', function (Blueprint $table) {
    $table->id();
    $table->string('nom_equipe');
    $table->string('ville');
    $table->text('adresse')->nullable();
    $table->integer('nombre_victoires')->default(0);
    $table->integer('nombre_defaites')->default(0);
    $table->foreignId('capitaine_id')->constrained('users');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};
