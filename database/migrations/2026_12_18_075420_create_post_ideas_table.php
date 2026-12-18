<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('post_ideas', function (Blueprint $table) {
            $table->id();
            $table->string('question', 255);
            $table->string('keyword', 120)->nullable();
            $table->foreignId('tool_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 20)->default('todo');
            $table->foreignId('post_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('post_ideas');
    }
};
