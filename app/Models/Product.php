<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ProductStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'base_price',
        'status',
    ];

    protected $casts = [
        'base_price' => 'decimal:2',
        'status' => ProductStatus::class,
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function primaryImageUrl(): string
    {
        $imagePath = $this->relationLoaded('primaryImage')
            ? $this->primaryImage?->image
            : $this->primaryImage()->value('image');

        if ($imagePath) {
            if (str_starts_with($imagePath, 'images/')) {
                return asset($imagePath);
            }

            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($imagePath)) {
                return \Illuminate\Support\Facades\Storage::disk('public')->url($imagePath);
            }
        }

        $haystack = mb_strtolower($this->name.' '.$this->slug);

        return match (true) {
            str_contains($haystack, 'hoodie') || str_contains($haystack, 'jaket') => asset('images/figma/jaket-varsity.png'),
            str_contains($haystack, 'polo') || str_contains($haystack, 'seragam') => asset('images/figma/konveksi-seragam.png'),
            str_contains($haystack, 'totebag') || str_contains($haystack, 'topi') => asset('images/figma/percetakan-bisnis.png'),
            str_contains($haystack, 'basic') => asset('images/figma/kaos-promosi.png'),
            default => asset('images/figma/kaos-combed.png'),
        };
    }

    public function totalStock(): int
    {
        if ($this->relationLoaded('variants')) {
            return (int) $this->variants->sum('stock');
        }

        return (int) $this->variants()->sum('stock');
    }
}
