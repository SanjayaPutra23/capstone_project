<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ProductionReferenceType;
use App\Enums\ProductionStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Production extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_type',
        'reference_id',
        'priority',
        'due_date',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'reference_type' => ProductionReferenceType::class,
        'due_date' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
        'status' => ProductionStatus::class,
    ];

    public function reference(): MorphTo
    {
        return $this->morphTo();
    }

    public function logs(): HasMany
    {
        return $this->hasMany(ProductionLog::class);
    }

    public function qualityControls(): HasMany
    {
        return $this->hasMany(QualityControl::class);
    }

    public function latestQualityControl(): HasOne
    {
        return $this->hasOne(QualityControl::class)->latestOfMany();
    }

    public function cost(): HasOne
    {
        return $this->hasOne(ProductionCost::class);
    }

    public function costs(): HasMany
    {
        return $this->hasMany(ProductionCost::class);
    }

    public function inventoryMovements(): MorphMany
    {
        return $this->morphMany(InventoryMovement::class, 'reference');
    }
}
