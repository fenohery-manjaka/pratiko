<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Visiteurs inscrits, sans mot de passe. Les comptes du CMS restent dans `users`.
     */
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->char('login_token_hash', 64)->nullable()->index();
            $table->timestamp('login_token_expires_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->json('dismissed_suggestions')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
