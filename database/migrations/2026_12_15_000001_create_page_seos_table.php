<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_seos', function (Blueprint $table) {
            $table->id();
            $table->string('url_path')->unique();        // normalized path, e.g. "/", "/about", "/services/web-development"
            $table->string('label')->nullable();         // human-friendly page name

            // Keyword planning (internal use — NOT the obsolete meta keywords tag)
            $table->string('primary_keyword')->nullable();
            $table->text('secondary_keywords')->nullable();

            // Core meta
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('canonical_url')->nullable();
            $table->string('h1')->nullable();

            // Social
            $table->string('og_title')->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image')->nullable();
            $table->string('twitter_card')->default('summary_large_image');

            // Robots directives
            $table->boolean('is_indexed')->default(true);
            $table->boolean('is_followed')->default(true);

            // Optional custom JSON-LD for this page
            $table->text('structured_data')->nullable();

            // Whether these overrides are applied on the front-end
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_seos');
    }
};
