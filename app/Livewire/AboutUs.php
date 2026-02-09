<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Store;

class AboutUs extends Component
{
    public $storeData;

    public function mount()
    {
        // Ambil data store dari database
        $storeDB = Store::first();

        // Gunakan data dari DB, jika kosong gunakan fallback (dummy)
        $this->storeData = (object) [
            'name' => $storeDB->name ?? 'OneSevenStore',
            'tagline' => $storeDB->tagline ?? 'Your Daily Beauty Companion',
            'description' => $storeDB->description ?? 'OneSevenStore adalah destinasi utama untuk produk kecantikan...',
            'image' => $storeDB->image ?? null, // Logo
            'cover_image' => $storeDB->cover_image ? asset('storage/' . $storeDB->cover_image) : 'https://images.unsplash.com/photo-1556742049-0cfed4f7a07d?auto=format&fit=crop&w=1200&q=80',
            'address' => $storeDB->address ?? 'Alamat belum diatur',
            'whatsapp' => $storeDB->whatsapp ?? '6281234567890',
            'email' => $storeDB->contact_email ?? 'support@onesevenstore.com',
            'opening_hours' => $storeDB->opening_hours ?? 'Senin - Minggu: 09:00 - 21:00 WIB',
            // AMBIL DARI DB, JIKA KOSONG PAKAI DUMMY
            'map_embed' => $storeDB->map_embed ?? 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.692015507548!2d112.7359733740206!3d-7.275841771497299!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fbf615029059%3A0x62c9748689552c8b!2sTunjungan%20Plaza!5e0!3m2!1sid!2sid!4v1708401234567!5m2!1sid!2sid',

            // Panggil Attribute getSocialsAttribute yang kita buat di Model
            'socials' => $storeDB ? $storeDB->socials : [],
        ];
    }

    public function render()
    {
        $store = Store::first();
        return view('livewire.about-us')
            ->layout('components.layouts.app', ['store' => $store]);
    }
}
