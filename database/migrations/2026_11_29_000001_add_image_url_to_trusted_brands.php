<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('trusted_brands') && ! Schema::hasColumn('trusted_brands', 'image_url')) {
            Schema::table('trusted_brands', function (Blueprint $table) {
                $table->string('image_url')->nullable()->after('logo');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('trusted_brands', 'image_url')) {
            Schema::table('trusted_brands', function (Blueprint $table) {
                $table->dropColumn('image_url');
            });
        }
    }
};
