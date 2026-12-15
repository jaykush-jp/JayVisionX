<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            // Nullable: existing posts stay published (NULL = published immediately).
            // A future date schedules the post; a past date backdates it.
            $table->timestamp('published_at')->nullable()->after('is_featured');
        });
    }

    public function down(): void
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->dropColumn('published_at');
        });
    }
};
