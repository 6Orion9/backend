<?php

// database/migrations/xxxx_xx_xx_xxxxxx_create_article_images_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('article_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained('articles')->onDelete('cascade');
            $table->string('url');                // path or full URL to image
            $table->string('caption')->nullable();
            $table->unsignedInteger('sort_order')->default(0); // for ordering thumbnails
            $table->boolean('is_main')->default(false);        // optional: flag a main gallery image
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('article_images');
    }
};