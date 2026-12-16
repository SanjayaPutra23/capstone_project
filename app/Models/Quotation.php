<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\QuotationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Quotation extends Model
{
    use HasFactory;

    protected $fillable = [
        'custom_order_id',
        'estimated_cost',
        'note',
        'status',
        'valid_until',
        'approved_at',
    ];

    protected $casts = [
        'estimated_cost' => 'decimal:2',
        'status' => QuotationStatus::class,
        'valid_until' => 'date',
        'approved_at' => 'datetime',
    ];

    public function customOrder(): BelongsTo
    {
        return $this->belongsTo(CustomOrder::class);
    }
}
