<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_order_files', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('custom_order_id')->constrained('custom_orders')->cascadeOnDelete();
            $table->string('file_name');
            $table->string('file_path');
            $table->string('file_type', 100);
            $table->unsignedBigInteger('file_size')->nullable();
            $table->timestamps();

            $table->index('custom_order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_order_files');
    }
};
