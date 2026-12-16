<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'image',
        'description',
        'category',
    ];

    public function imageUrl(): string
    {
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        if (str_starts_with($this->image, 'images/')) {
            return asset($this->image);
        }

        if ($this->image !== '' && Storage::disk('public')->exists($this->image)) {
            return Storage::disk('public')->url($this->image);
        }

        $haystack = mb_strtolower($this->title.' '.$this->category);

        return match (true) {
            str_contains($haystack, 'bordir') => asset('images/figma/bordir-komputer.png'),
            str_contains($haystack, 'jaket') || str_contains($haystack, 'hoodie') => asset('images/figma/jaket-varsity.png'),
            str_contains($haystack, 'spanduk') || str_contains($haystack, 'cetak') || str_contains($haystack, 'percetakan') => asset('images/figma/percetakan-bisnis.png'),
            str_contains($haystack, 'seragam') || str_contains($haystack, 'pdl') => asset('images/figma/konveksi-seragam.png'),
            str_contains($haystack, 'sablon') => asset('images/figma/workshop-sablon.png'),
            default => asset('images/figma/kaos-combed.png'),
        };
    }
}
