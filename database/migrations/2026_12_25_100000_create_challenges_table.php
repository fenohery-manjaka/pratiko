<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * `source` est la fiche telle qu'elle est écrite ; les autres colonnes en sont tirées.
     */
    public function up(): void
    {
        Schema::create('challenges', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 120)->unique();
            $table->string('title', 120);
            $table->string('type', 60)->index();
            $table->string('technology', 60)->index();
            $table->string('technology_version', 60)->nullable();
            $table->string('mechanism', 80)->index();
            $table->string('level', 30);
            $table->mediumText('source');
            $table->json('payload');
            $table->char('imported_hash', 64)->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['is_published', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('challenges');
    }
};
