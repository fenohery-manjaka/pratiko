<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('editor')->after('email');
            $table->string('slug', 120)->nullable()->unique()->after('name');
            $table->text('bio')->nullable()->after('role');
            $table->json('links')->nullable()->after('bio');
            $table->foreignId('avatar_media_id')->nullable()->after('links')->constrained('media')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('avatar_media_id');
            $table->dropUnique(['slug']);
            $table->dropColumn(['role', 'slug', 'bio', 'links']);
        });
    }
};
