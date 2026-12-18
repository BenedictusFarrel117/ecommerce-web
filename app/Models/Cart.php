<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cart extends Model
{
    protected $fillable = ['user_id', 'product_id', 'quantity'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getNamaProdukAttribute(): string
    {
        return $this->product ? $this->product->nama_produk : 'Parfum #' . $this->product_id;
    }

    public function getGambarUrlAttribute(): string
    {
        return $this->product ? $this->product->gambar_url : asset('img/1.png');
    }

    public function getSubtotalAttribute(): int
    {
        return (int) ($this->product?->price ?? 0) * $this->quantity;
    }
}
