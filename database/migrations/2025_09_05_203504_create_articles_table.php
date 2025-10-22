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
    Schema::create('articles', function (Blueprint $table) {
        $table->id();

        // Product name (e.g., "ASUS ROG Strix G16 Gaming Laptop")
        $table->string('product_name', 150)->unique();

        // Brand (e.g., "ASUS", "Razer", "Logitech")
        $table->string('brand', 50)->nullable();

        // Model code or SKU (e.g., "ROG-G16-RTX4070")
        $table->string('model_code', 50)->index();

        // Stock quantity
        $table->unsignedInteger('stock_quantity');

        // Price in your currency
        $table->decimal('price', 10, 2);

        // Main product image filename or path
        $table->string('main_image', 255)->nullable();

        // Foreign key to sub‑category (e.g., "Gaming Laptops", "Mechanical Keyboards")
        $table->foreignId('scategorie_id')
              ->constrained('scategories')
              ->cascadeOnDelete();

        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('articles'); // ✅ Correct table name
}
};
