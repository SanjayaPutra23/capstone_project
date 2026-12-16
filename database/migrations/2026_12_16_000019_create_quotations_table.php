<?php

use App\Enums\QuotationStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('custom_order_id')->constrained('custom_orders')->cascadeOnDelete();
            $table->decimal('estimated_cost', 15, 2);
            $table->text('note')->nullable();
            $table->string('status')->default(QuotationStatus::SENT->value)->index();
            $table->date('valid_until');
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->index('custom_order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotations');
    }
};
