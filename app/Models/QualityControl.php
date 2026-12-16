<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\QcResult;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QualityControl extends Model
{
    use HasFactory;

    protected $fillable = [
        'production_id',
        'passed_qty',
        'failed_qty',
        'result',
        'note',
        'checked_by',
        'checked_at',
    ];

    protected $casts = [
        'passed_qty' => 'integer',
        'failed_qty' => 'integer',
        'result' => QcResult::class,
        'checked_at' => 'datetime',
    ];

    public function production(): BelongsTo
    {
        return $this->belongsTo(Production::class);
    }

    public function checker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_by');
    }
}
