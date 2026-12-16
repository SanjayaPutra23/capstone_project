<?php

use App\Enums\CustomOrderStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_orders', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('order_code')->unique();
            $table->string('product_type');
            $table->string('color')->nullable();
            $table->jsonb('size_breakdown')->nullable();
            $table->string('printing_type')->nullable();
            $table->integer('quantity');
            $table->text('specification');
            $table->text('admin_revision_note')->nullable();
            $table->string('status')->default(CustomOrderStatus::PENDING_REVIEW->value)->index();
            $table->timestamps();

            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_orders');
    }
};
