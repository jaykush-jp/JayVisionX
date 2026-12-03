<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('social_posts', function (Blueprint $table) {
            // VARCHAR(255) overflowed when many hashtags were added — widen to TEXT.
            $table->text('hashtags')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('social_posts', function (Blueprint $table) {
            $table->string('hashtags')->nullable()->change();
        });
    }
};
