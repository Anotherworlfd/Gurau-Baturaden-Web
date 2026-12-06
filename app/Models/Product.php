<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    public const CATEGORY_TIKET = 'tiket';

    public const CATEGORY_PAKET_WISATA = 'paket_wisata';

    public const CATEGORY_SEWA_TEMPAT = 'sewa_tempat';

    protected $fillable = [
        'slug',
        'category',
        'name',
        'price',
        'unit_label',
        'capacity',
        'rating',
        'short_description',
        'description',
        'includes',
        'image_path',
        'is_popular',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'rating' => 'decimal:1',
            'includes' => 'array',
            'is_popular' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function scopeCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }

    public function formattedPrice(): string
    {
        return 'Rp'.number_format($this->price, 0, ',', '.');
    }

    public function categoryLabel(): string
    {
        return match ($this->category) {
            self::CATEGORY_TIKET => 'Tiket Masuk',
            self::CATEGORY_PAKET_WISATA => 'Paket Wisata',
            self::CATEGORY_SEWA_TEMPAT => 'Sewa Tempat',
            default => 'Wisata',
        };
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
