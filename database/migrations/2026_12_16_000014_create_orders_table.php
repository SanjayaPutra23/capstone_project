<?php

use App\Enums\OrderStatus;
use App\Enums\OrderType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->string('order_code')->unique();
            $table->string('type')->default(OrderType::READY_STOCK->value)->index();
            $table->string('delivery_method')->default('pickup');
            $table->text('shipping_address')->nullable();
            $table->text('notes')->nullable();
            $table->decimal('total_amount', 15, 2);
            $table->string('status')->default(OrderStatus::PENDING_PAYMENT->value)->index();
            $table->timestamps();

            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
