<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'rating',
        'comment',
        'images',
        'is_visible',
    ];

    protected $casts = [
        'images' => 'array',     // Agar JSON otomatis jadi Array
        'rating' => 'integer',
        'is_visible' => 'boolean',
    ];

    // Relasi: Review milik satu User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Review milik satu Produk
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
