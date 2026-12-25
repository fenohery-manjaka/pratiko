<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('challenge_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('challenge_id')->constrained()->cascadeOnDelete();
            $table->string('reason', 30);
            $table->string('message', 500)->nullable();
            $table->timestamp('handled_at')->nullable();
            $table->timestamps();

            $table->index(['challenge_id', 'handled_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('challenge_reports');
    }
};
