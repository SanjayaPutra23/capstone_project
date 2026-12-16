<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quality_controls', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('production_id')->constrained('productions')->cascadeOnDelete();
            $table->integer('passed_qty')->default(0);
            $table->integer('failed_qty')->default(0);
            $table->string('result')->index();
            $table->text('note')->nullable();
            $table->foreignId('checked_by')->constrained('users')->restrictOnDelete();
            $table->timestamp('checked_at');
            $table->timestamps();

            $table->index('production_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quality_controls');
    }
};
