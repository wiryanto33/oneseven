<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $fillable = [
        'name',
        'description',
        'image',
        'banner',
        'address',
        'whatsapp',
        'email_notification',
        'is_use_payment_gateway',
        'shipping_provider',
        'shipping_api_key',
        'shipping_area_id',
        'area_name',
        'requires_customer_email_verification',
        'primary_color',
        'secondary_color',
        'shipping_courier',
        'point_exchange_rate',

        'tagline',
        'cover_image',
        'contact_email',
        'opening_hours',
        'map_embed',
        'link_instagram',
        'link_facebook',
        'link_tiktok',
        'link_shopee',
        'link_tokopedia'
    ];

    // 1. TAMBAHKAN INI (Wajib agar tidak error "Array to string conversion")
    protected $casts = [
        'banner' => 'array',
        'is_use_payment_gateway' => 'boolean',
    ];

    // Helper untuk Cover Image
    public function getCoverImageUrlAttribute()
    {
        return $this->cover_image ? url('storage/' . $this->cover_image) : null;
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? url('storage/' . $this->image) : null;
    }

    // 2. UPDATE INI (Agar mengembalikan Array URL, bukan single URL)
    public function getBannerUrlsAttribute()
    {
        if (!$this->banner) return [];

        // Jika data lama masih string, ubah jadi array
        $banners = is_array($this->banner) ? $this->banner : [$this->banner];

        // Mapping setiap path menjadi Full URL
        return array_map(fn($path) => url('storage/' . $path), $banners);
    }

    // Helper untuk menyusun Array Social Media (Sesuai kebutuhan View About Us)
    public function getSocialsAttribute()
    {
        return [
            [
                'name' => 'Instagram',
                'url' => $this->link_instagram ?? '#',
                'icon' => 'bi-instagram',
                'color' => 'text-pink-600',
                'bg' => 'bg-pink-50'
            ],
            [
                'name' => 'Facebook',
                'url' => $this->link_facebook ?? '#',
                'icon' => 'bi-facebook',
                'color' => 'text-blue-600',
                'bg' => 'bg-blue-50'
            ],
            [
                'name' => 'TikTok',
                'url' => $this->link_tiktok ?? '#',
                'icon' => 'bi-tiktok',
                'color' => 'text-black',
                'bg' => 'bg-gray-100'
            ],
            [
                'name' => 'Shopee',
                'url' => $this->link_shopee ?? '#',
                'icon' => 'bi-shopee',
                'color' => 'text-orange-600',
                'bg' => 'bg-gray-100'
            ],
            [
                'name' => 'Tokopedia',
                'url' => $this->link_tokopedia ?? '#',
                'icon' => 'bi-tokopedia',
                'color' => 'text-black',
                'bg' => 'bg-green-100'
            ]

        ];
    }
}
