<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = ['image', 'description', 'price', 'stock'];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock' => 'integer',
        ];
    }

    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Extract product title before the first colon (:) in description, matching katalog view.
     */
    public function getNamaProdukAttribute(): string
    {
        if (str_contains((string) $this->description, ':')) {
            $name = trim(explode(':', $this->description, 2)[0]);
            if ($name !== '') {
                return $name;
            }
        }

        return 'Parfum #' . $this->id;
    }

    /**
     * Extract product description body after the first colon (:) when present.
     */
    public function getDeskripsiSingkatAttribute(): string
    {
        if (str_contains((string) $this->description, ':')) {
            $parts = explode(':', $this->description, 2);

            return trim($parts[1]);
        }

        return (string) $this->description;
    }

    /**
     * Resolve product image URL (external URL, public/img, or public/images fallback).
     */
    public function getGambarUrlAttribute(): string
    {
        $img = (string) $this->image;

        if (Str::startsWith($img, ['http://', 'https://'])) {
            return $img;
        }

        if (is_file(public_path('img/' . $img))) {
            return asset('img/' . $img);
        }

        return asset('images/' . $img);
    }
}
