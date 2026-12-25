<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Réussites et échecs par défi et par jour, sans aucune donnée personnelle.
     */
    public function up(): void
    {
        Schema::create('challenge_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('challenge_id')->constrained()->cascadeOnDelete();
            $table->date('day');
            $table->unsignedInteger('passed')->default(0);
            $table->unsignedInteger('failed')->default(0);

            $table->unique(['challenge_id', 'day']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('challenge_results');
    }
};
