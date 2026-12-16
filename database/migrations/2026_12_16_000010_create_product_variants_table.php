<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('size', 30);
            $table->string('color', 60);
            $table->integer('stock')->default(0);
            $table->decimal('price', 15, 2);
            $table->foreignId('inventory_id')->nullable()->constrained('inventories')->nullOnDelete();
            $table->timestamps();

            $table->index('product_id');
            $table->index('inventory_id');
            $table->unique(['product_id', 'size', 'color']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
