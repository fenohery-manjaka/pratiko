<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tool_faqs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tool_id')->constrained()->cascadeOnDelete();
            $table->string('question', 255);
            $table->text('answer_html');
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();

            $table->index(['tool_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tool_faqs');
    }
};
