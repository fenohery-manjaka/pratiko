<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ce qu'un outil garde pour un membre : une ligne par membre et par outil.
     */
    public function up(): void
    {
        Schema::create('member_tool_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tool_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('revision')->default(1);
            $table->json('data');
            $table->string('summary', 160)->nullable();
            $table->timestamp('last_used_at');
            $table->timestamps();

            $table->unique(['member_id', 'tool_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('member_tool_data');
    }
};
