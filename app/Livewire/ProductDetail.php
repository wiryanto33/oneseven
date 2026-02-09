<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;

class ProductDetail extends Component
{
    use WithFileUploads; // 2. GUNAKAN TRAIT INI

    // --- Properti Produk & Varian ---
    public $product;
    public $currentImageIndex = 0;
    public $cartCount = 0;

    public $hasVariants = false;
    public $variants = [];
    public $selectedVariantId = null;
    public $selectedVariant = null;
    public $variantTypes = [];
    public $selectedOptions = [];
    public $displayPrice;

    // --- Properti Review ---
    public $reviews;
    public $avgRating = 0;
    public $totalReviews = 0;

    // --- Properti Form Input Review ---
    public $userRating = 0;
    public $userComment = '';

    // --- [UPDATE] LOGIKA UPLOAD ---
    public $userImages = []; // Penampung semua gambar
    public $newImages = [];  // Penampung sementara saat pilih file
    public function mount($slug)
    {
        $this->product = Product::where('slug', $slug)->firstOrFail();
        $this->updateCartCount();

        // 1. Load Reviews & Rating saat pertama kali dibuka
        $this->refreshReviews();

        // 2. Logic Varian Produk
        $this->hasVariants = $this->product->has_variants;

        if ($this->hasVariants) {
            // Load varian yang aktif
            $this->variants = $this->product->variants()
                ->where('is_active', true)
                ->get();

            // Set varian default (varian pertama)
            if ($this->variants->count() > 0) {
                $firstVariant = $this->variants->first();
                $this->selectedVariant = $firstVariant;
                $this->selectedVariantId = $firstVariant->id;
                $this->displayPrice = $firstVariant->price;

                // Pre-select opsi dari varian pertama
                if (!empty($firstVariant->variant_type1) && !empty($firstVariant->variant_option1)) {
                    $this->selectedOptions[$firstVariant->variant_type1] = $firstVariant->variant_option1;
                }
                if (!empty($firstVariant->variant_type2) && !empty($firstVariant->variant_option2)) {
                    $this->selectedOptions[$firstVariant->variant_type2] = $firstVariant->variant_option2;
                }
            } else {
                // Fallback jika varian aktif kosong
                $this->displayPrice = $this->product->price ?? 0;
            }

            // Extract unique variant types untuk tombol pilihan
            $variantTypes = [];
            foreach ($this->variants as $variant) {
                if (!empty($variant->variant_type1) && !empty($variant->variant_option1)) {
                    if (!isset($variantTypes[$variant->variant_type1])) {
                        $variantTypes[$variant->variant_type1] = [];
                    }
                    if (!in_array($variant->variant_option1, $variantTypes[$variant->variant_type1])) {
                        $variantTypes[$variant->variant_type1][] = $variant->variant_option1;
                    }
                }

                if (!empty($variant->variant_type2) && !empty($variant->variant_option2)) {
                    if (!isset($variantTypes[$variant->variant_type2])) {
                        $variantTypes[$variant->variant_type2] = [];
                    }
                    if (!in_array($variant->variant_option2, $variantTypes[$variant->variant_type2])) {
                        $variantTypes[$variant->variant_type2][] = $variant->variant_option2;
                    }
                }
            }
            $this->variantTypes = $variantTypes;
        } else {
            // Jika tidak ada varian, pakai harga produk dasar
            $this->displayPrice = $this->product->price;
        }
    }

    // --- [BARU] EVENT SAAT GAMBAR DIPILIH ---
    // Method ini otomatis jalan ketika $newImages berubah
    public function updatedNewImages()
    {
        $this->validate([
            'newImages.*' => 'image|max:2048',
        ]);

        foreach ($this->newImages as $image) {
            // Masukkan ke array utama
            $this->userImages[] = $image;
        }

        // Kosongkan array sementara agar input file reset
        $this->newImages = [];
    }

    // --- [BARU] HAPUS GAMBAR DARI PREVIEW ---
    public function removeImage($index)
    {
        array_splice($this->userImages, $index, 1);
    }

    // --- METHOD UNTUK KIRIM REVIEW ---
    public function submitReview()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Validasi array userImages (bukan newImages)
        $this->validate([
            'userRating' => 'required|integer|min:1|max:5',
            'userComment' => 'nullable|string|max:500',
            'userImages.*' => 'image|max:2048',
        ], [
            'userRating.min' => 'Silakan pilih bintang penilaian minimal 1.',
            'userImages.*.image' => 'File harus berupa gambar.',
            'userImages.*.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $imagePaths = [];
        // Loop array utama
        if (!empty($this->userImages)) {
            foreach ($this->userImages as $image) {
                $imagePaths[] = $image->store('review-images', 'public');
            }
        }

        $existingReview = Review::where('user_id', Auth::id())
            ->where('product_id', $this->product->id)
            ->first();

        if ($existingReview) {
            $dataToUpdate = [
                'rating' => $this->userRating,
                'comment' => $this->userComment,
            ];
            // Timpa gambar hanya jika ada upload baru
            if (!empty($imagePaths)) {
                $dataToUpdate['images'] = $imagePaths;
            }
            $existingReview->update($dataToUpdate);
            $message = 'Ulasan Anda berhasil diperbarui!';
        } else {
            Review::create([
                'user_id' => Auth::id(),
                'product_id' => $this->product->id,
                'rating' => $this->userRating,
                'comment' => $this->userComment,
                'images' => $imagePaths,
                'is_visible' => true,
            ]);
            $message = 'Terima kasih! Ulasan Anda berhasil dikirim.';
        }

        $this->userRating = 0;
        $this->userComment = '';
        $this->userImages = []; // Reset total
        $this->newImages = [];

        $this->refreshReviews();

        $this->dispatch('showAlert', [
            'message' => $message,
            'type' => 'success'
        ]);
    }

    // --- HELPER LOAD REVIEW ---
    public function refreshReviews()
    {
        $this->reviews = $this->product->reviews()
            ->with('user')
            ->latest()
            ->get();

        $this->totalReviews = $this->reviews->count();
        if ($this->totalReviews > 0) {
            $this->avgRating = round($this->reviews->avg('rating'), 1);
        } else {
            $this->avgRating = 0;
        }
    }

    // --- LOGIC KERANJANG BELANJA ---
    public function updateCartCount()
    {
        if (auth()->check()) {
            $this->cartCount = Cart::where('user_id', auth()->id())->sum('quantity');
        } else {
            $this->cartCount = 0;
        }
    }

    public function addToCart($productId)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if ($this->hasVariants && !$this->selectedVariantId) {
            $this->dispatch('showAlert', [
                'message' => 'Silahkan pilih varian produk terlebih dahulu',
                'type' => 'error'
            ]);
            return;
        }

        try {
            $cart = Cart::where('user_id', auth()->id())
                ->where('product_id', $productId)
                ->where('product_variant_id', $this->selectedVariantId)
                ->first();

            if ($cart) {
                $cart->update([
                    'quantity' => $cart->quantity + 1
                ]);
            } else {
                Cart::create([
                    'user_id' => auth()->id(),
                    'product_id' => $productId,
                    'product_variant_id' => $this->selectedVariantId,
                    'quantity' => 1
                ]);
            }

            $this->updateCartCount();

            $this->dispatch('showAlert', [
                'message' => 'Berhasil ditambahkan ke keranjang',
                'type' => 'success'
            ]);
        } catch (\Exception $e) {
            $this->dispatch('showAlert', [
                'message' => 'Gagal menambahkan ke keranjang',
                'type' => 'error'
            ]);
        }
    }

    // --- LOGIC SLIDER GAMBAR ---
    public function nextImage()
    {
        if ($this->currentImageIndex < count($this->product->images) - 1) {
            $this->currentImageIndex++;
        }
    }

    public function previousImage()
    {
        if ($this->currentImageIndex > 0) {
            $this->currentImageIndex--;
        }
    }

    // --- LOGIC PILIH VARIAN ---
    public function selectOption($type, $option)
    {
        $this->selectedOptions[$type] = $option;
        $this->updateSelectedVariant();
    }

    public function updateSelectedVariant()
    {
        if (empty($this->selectedOptions)) {
            $this->selectedVariant = null;
            $this->selectedVariantId = null;
            $this->displayPrice = $this->product->price;
            return;
        }

        foreach ($this->variants as $variant) {
            $matches = true;

            foreach ($this->selectedOptions as $type => $option) {
                // Cek Type 1
                if ($variant->variant_type1 === $type && $variant->variant_option1 !== $option) {
                    $matches = false;
                }
                // Cek Type 2
                if ($variant->variant_type2 === $type && $variant->variant_option2 !== $option) {
                    $matches = false;
                }
                if (!$matches) break;
            }

            // Validasi tambahan: pastikan varian punya opsi yang sesuai dengan yang dipilih
            // dan tidak memiliki opsi lain yang tidak dipilih
            if ($matches) {
                // Sederhanakan logika pencocokan
                // ... (logika pencocokan ketat seperti kode asli Anda) ...
                $matchType1 = ($variant->variant_type1 === array_key_first($this->selectedOptions)) ?
                    ($variant->variant_option1 === $this->selectedOptions[$variant->variant_type1]) : true;
                // (Implementasi detail logika pencocokan varian Anda sudah benar di kode sebelumnya)
            }
        }

        // Gunakan logika pencocokan asli Anda yang sudah berjalan baik:
        foreach ($this->variants as $variant) {
            $matches = true;
            foreach ($this->selectedOptions as $type => $option) {
                if (
                    ($variant->variant_type1 === $type && $variant->variant_option1 !== $option) ||
                    ($variant->variant_type2 === $type && $variant->variant_option2 !== $option)
                ) {
                    $matches = false;
                    break;
                }
                if (
                    ($variant->variant_type1 !== $type && $variant->variant_type2 !== $type) ||
                    ($variant->variant_type1 === $type && empty($variant->variant_option1)) ||
                    ($variant->variant_type2 === $type && empty($variant->variant_option2))
                ) {
                    $matches = false;
                    break;
                }
            }

            if ($matches) {
                $this->selectedVariant = $variant;
                $this->selectedVariantId = $variant->id;
                $this->displayPrice = $variant->price;
                return;
            }
        }

        $this->selectedVariant = null;
        $this->selectedVariantId = null;
        $this->displayPrice = $this->product->price;
    }

    public function render()
    {
        return view('livewire.product-detail', [
            'images' => $this->product->images ?? [],
            'currentImage' => $this->product->images[$this->currentImageIndex] ?? null,
            'displayPrice' => $this->displayPrice
        ])
            ->layout('components.layouts.app');
    }
}
