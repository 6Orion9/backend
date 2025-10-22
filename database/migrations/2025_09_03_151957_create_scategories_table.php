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
    Schema::create('scategories', function (Blueprint $table) {
        $table->id();

        // Subcategory name (e.g., "Gaming Laptops", "Mechanical Keyboards")
        $table->string('subcategory_name', 100)->unique();

        // Subcategory image filename or path
        $table->string('subcategory_image', 250)->nullable();

        // Foreign key to categories
        $table->foreignId('categorie_id')
              ->constrained('categories')
              ->cascadeOnDelete();

        $table->timestamps();
    });
}

/**
 * Reverse the migrations.
 */
public function down(): void
{
    Schema::dropIfExists('scategories');
}
};
