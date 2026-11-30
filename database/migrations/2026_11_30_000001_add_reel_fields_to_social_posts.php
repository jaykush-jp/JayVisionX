<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('social_posts', function (Blueprint $table) {
            if (! Schema::hasColumn('social_posts', 'post_type')) {
                $table->string('post_type')->default('post')->after('image'); // post | reel
            }
            if (! Schema::hasColumn('social_posts', 'video')) {
                $table->string('video')->nullable()->after('post_type');
            }
        });
    }

    public function down(): void
    {
        Schema::table('social_posts', function (Blueprint $table) {
            if (Schema::hasColumn('social_posts', 'video')) {
                $table->dropColumn('video');
            }
            if (Schema::hasColumn('social_posts', 'post_type')) {
                $table->dropColumn('post_type');
            }
        });
    }
};
