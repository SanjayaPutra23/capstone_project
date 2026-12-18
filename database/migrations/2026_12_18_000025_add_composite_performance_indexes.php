<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table): void {
            $table->index(['user_id', 'status', 'created_at'], 'orders_user_status_created_idx');
        });

        Schema::table('payments', function (Blueprint $table): void {
            $table->index(['order_id', 'status', 'verified_at'], 'payments_order_status_verified_idx');
        });

        Schema::table('custom_orders', function (Blueprint $table): void {
            $table->index(['user_id', 'status', 'created_at'], 'custom_orders_user_status_created_idx');
        });

        Schema::table('quotations', function (Blueprint $table): void {
            $table->index(['custom_order_id', 'status', 'approved_at'], 'quotations_custom_order_status_approved_idx');
        });

        Schema::table('productions', function (Blueprint $table): void {
            $table->index(['status', 'priority', 'due_date'], 'productions_status_priority_due_idx');
        });

        Schema::table('production_costs', function (Blueprint $table): void {
            $table->index('created_at', 'production_costs_created_at_idx');
        });

        Schema::table('inventories', function (Blueprint $table): void {
            $table->index(['category', 'stock', 'min_stock'], 'inventories_category_stock_min_idx');
        });
    }

    public function down(): void
    {
        Schema::table('inventories', function (Blueprint $table): void {
            $table->dropIndex('inventories_category_stock_min_idx');
        });

        Schema::table('production_costs', function (Blueprint $table): void {
            $table->dropIndex('production_costs_created_at_idx');
        });

        Schema::table('productions', function (Blueprint $table): void {
            $table->dropIndex('productions_status_priority_due_idx');
        });

        Schema::table('quotations', function (Blueprint $table): void {
            $table->dropIndex('quotations_custom_order_status_approved_idx');
        });

        Schema::table('custom_orders', function (Blueprint $table): void {
            $table->dropIndex('custom_orders_user_status_created_idx');
        });

        Schema::table('payments', function (Blueprint $table): void {
            $table->dropIndex('payments_order_status_verified_idx');
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->dropIndex('orders_user_status_created_idx');
        });
    }
};
