<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'price',
        'image',
        'size_volume',
        'is_available',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_available' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }
    public function imageUrl(
        int $width = 1200,
        ?int $height = null,
        bool $crop = false
    ): ?string {
        if (!$this->image) {
            return null;
        }

        if (str_starts_with($this->image, 'https://')) {
            return \App\Support\CloudinaryImageUrl::transform(
                $this->image,
                $width,
                $height,
                $crop
            );
        }

        // Backward compatibility with old local image paths.
        return asset('storage/' . ltrim($this->image, '/'));
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->imageUrl();
    }
}
