<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('seo_pages', function (Blueprint $table) {
            $table->id();

            // Website Info
            $table->string('website_name');    
            $table->string('website_domain');   

            // Page Info
            $table->string('url')->unique();    // Page URL (e.g., /home, /about)

            // Standard Meta Tags
            $table->string('meta_title')->nullable();       // <title>
            $table->text('meta_description')->nullable();   // <meta name="description">
            $table->text('meta_keywords')->nullable();      // <meta name="keywords">
            $table->string('meta_robots')->nullable();      // <meta name="robots" content="index, follow">
            $table->string('meta_author')->nullable();      // <meta name="author">
            $table->string('google_site_verification')->nullable(); // <meta name="google-site-verification">

            // Social / Sharing Meta (Open Graph + Twitter merged)
            $table->string('social_title')->nullable();         // Title for social sharing
            $table->text('social_description')->nullable();     // Description for social sharing
            $table->string('social_image')->nullable();         // Image URL for sharing
            $table->string('social_url')->nullable();           // URL for sharing

            $table->tinyInteger('status')->length('2');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seo_pages');
    }
};
