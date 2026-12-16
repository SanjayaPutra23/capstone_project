<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\CustomOrderStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class CustomOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_code',
        'product_type',
        'color',
        'size_breakdown',
        'printing_type',
        'quantity',
        'specification',
        'admin_revision_note',
        'status',
    ];

    protected $casts = [
        'size_breakdown' => 'array',
        'quantity' => 'integer',
        'status' => CustomOrderStatus::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(CustomOrderFile::class);
    }

    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class);
    }

    public function latestQuotation(): HasOne
    {
        return $this->hasOne(Quotation::class)->latestOfMany();
    }

    public function productions(): MorphMany
    {
        return $this->morphMany(Production::class, 'reference');
    }
}
