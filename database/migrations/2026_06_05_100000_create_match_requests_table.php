<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('match_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipe_demandeuse_id')->constrained('teams')->onDelete('cascade');
            $table->foreignId('equipe_receveuse_id')->constrained('teams')->onDelete('cascade');
            $table->enum('statut', ['pending', 'accepted', 'rejected', 'cancelled'])->default('pending');
            $table->timestamp('date_proposee')->nullable();
            $table->text('message')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('responded_by')->nullable()->constrained('users');
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();

            $table->unique(['equipe_demandeuse_id', 'equipe_receveuse_id', 'statut'], 'unique_pending_request');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('match_requests');
    }
};
