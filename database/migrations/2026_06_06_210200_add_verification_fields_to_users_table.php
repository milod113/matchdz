<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_verified_player')->default(false)->after('photo');
            $table->enum('verification_status', ['unverified', 'pending', 'approved', 'rejected'])
                ->default('unverified')
                ->after('is_verified_player');
            $table->string('verification_badge')->nullable()->after('verification_status');
            $table->timestamp('verified_at')->nullable()->after('verification_badge');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'is_verified_player',
                'verification_status',
                'verification_badge',
                'verified_at',
            ]);
        });
    }
};
