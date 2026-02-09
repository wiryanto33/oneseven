<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Review;
use Livewire\Component;
use App\Models\Branch;
use App\Models\Store;
use App\Models\Reward; // 1. Import Model Reward
use App\Models\Faq;

class LandingPage extends Component
{
    // Variable untuk mengontrol slide aktif (untuk AlpineJS/Carousel)
    public $activeSlide = 0;

    public function getDummyBanners()
    {
        return [
            [
                'image' => 'https://images.unsplash.com/photo-1556740738-b6a63e27c4df?auto=format&fit=crop&w=300&q=80',
                'url' => '#',
                'title' => 'OneSeven Store',
                'subtitle' => 'Spesial Promo untuk Anda'
            ],
            [
                'image' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=300&q=80',
                'url' => '#',
                'title' => 'OneSeven Store',
                'subtitle' => 'Spesial Promo untuk Anda'
            ]
        ];
    }

    public function render()
    {
        // 1. Ambil Store
        $store = Store::first();


        // 2. Logika Banner (Biarkan kode banner Anda yang sudah fixed sebelumnya)
        $banners = [];
        if ($store && !empty($store->banner_urls)) {
            foreach ($store->banner_urls as $url) {
                $banners[] = [
                    'image' => $url,
                    'title' => $store->name ?? 'OneSeven Store',
                    'subtitle' => 'Spesial Promo untuk Anda'
                ];
            }
        } else {
            $banners = $this->getDummyBanners(); // Pastikan method ini ada atau pakai array manual
        }

        // 3. AMBIL PRODUK FAVORIT DARI DATABASE
        // Ambil produk yang Aktif DAN Favorite
        $products = Product::with('category')
            ->where('is_active', true)
            ->where('is_favorite', true)
            ->latest()
            ->take(8) // Batasi 8 produk saja
            ->get();

        // 4. [BARU] AMBIL REWARD DARI DATABASE
        // Kita ambil 4 reward termurah/termudah untuk ditampilkan di depan
        $rewards = Reward::where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('points_required', 'asc') // Urutkan dari poin terkecil
            ->take(4) // Tampilkan 4 saja
            ->get();

        $reviews = Review::with('user')
            ->where('is_visible', true)
            ->where('rating', '>=', 4)
            ->latest()
            ->get();

        // 5. Setup Dummy Store untuk Layout
        $layoutStore = $store ?? new \stdClass();
        if (!$store) {
            $layoutStore->name = 'OneSeven Store';
            $layoutStore->image = null;
            $layoutStore->primary_color = '#DC2626';
            $layoutStore->secondary_color = '#F43F5E';
        }

        // 6. [BARU] LOGIC CABANG (BRANCHES)
        // Cek database dulu
        $branches = Branch::where('is_active', true)->get();

        // Jika database kosong, gunakan Data Dummy (dikonversi ke Object agar konsisten)
        if ($branches->isEmpty()) {
            $branches = collect([
                (object) [
                    'name' => 'OneSeven Jakarta Selatan (Dummy)',
                    'address' => 'Jl. Kemang Raya No. 12, Jakarta Selatan',
                    'phone' => '0812-3456-7890',
                    'image' => 'https://images.unsplash.com/photo-1556740738-b6a63e27c4df?auto=format&fit=crop&w=300&q=80',
                    'map_url' => '#'
                ],
                (object) [
                    'name' => 'OneSeven Bandung (Dummy)',
                    'address' => 'Jl. Braga No. 88, Bandung',
                    'phone' => '0812-3456-7891',
                    'image' => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=300&q=80',
                    'map_url' => '#'
                ],
                (object) [
                    'name' => 'OneSeven Surabaya (Dummy)',
                    'address' => 'Jl. Tunjungan No. 45, Surabaya',
                    'phone' => '0812-3456-7892',
                    'image' => 'https://images.unsplash.com/photo-1604719312566-8912e9227c6a?auto=format&fit=crop&w=300&q=80',
                    'map_url' => '#'
                ],
                (object) [
                    'name' => 'OneSeven Surabaya (Dummy)',
                    'address' => 'Jl. Tunjungan No. 45, Surabaya',
                    'phone' => '0812-3456-7892',
                    'image' => 'https://images.unsplash.com/photo-1604719312566-8912e9227c6a?auto=format&fit=crop&w=300&q=80',
                    'map_url' => '#'
                ],
                (object) [
                    'name' => 'OneSeven Surabaya (Dummy)',
                    'address' => 'Jl. Tunjungan No. 45, Surabaya',
                    'phone' => '0812-3456-7892',
                    'image' => 'https://images.unsplash.com/photo-1604719312566-8912e9227c6a?auto=format&fit=crop&w=300&q=80',
                    'map_url' => '#'
                ],
                (object) [
                    'name' => 'OneSeven Surabaya (Dummy)',
                    'address' => 'Jl. Tunjungan No. 45, Surabaya',
                    'phone' => '0812-3456-7892',
                    'image' => 'https://images.unsplash.com/photo-1604719312566-8912e9227c6a?auto=format&fit=crop&w=300&q=80',
                    'map_url' => '#'
                ],
            ]);

            $faqs = Faq::where('is_active', true)->orderBy('sort_order', 'asc')->get();

            // 2. Jika Database Kosong, Gunakan Dummy (Format Object)
            if ($faqs->isEmpty()) {
                $faqs = collect([
                    (object) [
                        'question' => 'Apa itu OneSevenStore?',
                        'answer' => 'OneSevenStore adalah brand kecantikan lokal yang berfokus menyediakan produk perawatan kulit (skincare) dan kosmetik berkualitas tinggi.'
                    ],
                    (object) [
                        'question' => 'Apakah produk sudah BPOM?',
                        'answer' => 'Tentu saja! Seluruh produk OneSevenStore telah terdaftar resmi di BPOM dan tersertifikasi Halal.'
                    ],
                    (object) [
                        'question' => 'Bagaimana cara menjadi Reseller?',
                        'answer' => 'Anda bisa mendaftar program Reseller dengan menghubungi nomor WhatsApp admin kami.'
                    ],
                    (object) [
                        'question' => 'Berapa lama pengiriman barang?',
                        'answer' => 'Pengiriman biasanya memakan waktu 2-4 hari kerja tergantung lokasi Anda.'
                    ],
                ]);
            }

            return view('livewire.landing-page', [
                'banners' => $banners,
                'products' => $products, // Kirim data produk asli ke view
                'reviews' => $reviews, // Kirim variabel $reviews asli database
                'branches' => $branches, // <--- Pastikan dikirim ke view
                'faqs' => $faqs, // <--- Pastikan dikirim ke view (walaupun public property otomatis terkirim)
                'rewards' => $rewards, // <--- Pastikan dikirim ke view
                'store' => $store
            ])->layout('components.layouts.app', ['store' => $layoutStore]);
        }
    }
}
