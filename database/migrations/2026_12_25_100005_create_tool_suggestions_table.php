<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * L'étape suivante proposée après un résultat : un autre outil ou un guide.
     */
    public function up(): void
    {
        Schema::create('tool_suggestions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tool_id')->constrained()->cascadeOnDelete();
            $table->string('mechanism', 80)->nullable();
            $table->string('phrase', 160);
            $table->foreignId('target_tool_id')->nullable()->constrained('tools')->cascadeOnDelete();
            $table->foreignId('target_post_id')->nullable()->constrained('posts')->cascadeOnDelete();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('position')->default(0);
            $table->unsignedInteger('clicks')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tool_suggestions');
    }
};
