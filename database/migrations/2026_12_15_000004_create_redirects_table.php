<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('redirects', function (Blueprint $table) {
            $table->id();
            $table->string('from_path')->unique();   // normalized, e.g. "/old-page"
            $table->string('to_url');                 // "/new-page" or "https://..."
            $table->unsignedSmallInteger('status_code')->default(301); // 301 or 302
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('hits')->default(0);
            $table->string('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('redirects');
    }
};
