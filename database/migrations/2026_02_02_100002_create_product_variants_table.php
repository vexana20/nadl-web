<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('size')->nullable();
            $table->string('color')->nullable();
            $table->string('color_code')->nullable(); // hex color for display
            $table->integer('stock')->default(0);
            $table->decimal('price_adjustment', 12, 2)->default(0); // additional price for this variant
            $table->timestamps();
        });

        // Add colors and sizes columns to products for simple variant info
        Schema::table('products', function (Blueprint $table) {
            $table->json('available_sizes')->nullable()->after('stock');
            $table->json('available_colors')->nullable()->after('available_sizes');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['available_sizes', 'available_colors']);
        });
        Schema::dropIfExists('product_variants');
    }
};
