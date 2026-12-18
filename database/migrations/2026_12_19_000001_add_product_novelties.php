<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bakery_products', function (Blueprint $table): void {
            $table->boolean('is_new')->default(false);
            $table->text('new_description')->nullable();
            $table->boolean('has_photo')->default(false);
        });
        Schema::create('bakery_product_photos', function (Blueprint $table): void {
            $table->foreignId('product_id')->primary()->constrained('bakery_products')->cascadeOnDelete();
            $table->text('jpeg_base64');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bakery_product_photos');
        Schema::table('bakery_products', function (Blueprint $table): void {
            $table->dropColumn(['is_new', 'new_description', 'has_photo']);
        });
    }
};
