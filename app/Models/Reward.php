<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Reward extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'image',
        'points_required',
        'badge_label',
        'min_purchase_requirement',
        'stock',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'min_purchase_requirement' => 'decimal:2',
    ];

    // Helper untuk Generate Slug
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($reward) {
            if (empty($reward->slug)) {
                $reward->slug = Str::slug($reward->title);
            }
        });
    }
}
