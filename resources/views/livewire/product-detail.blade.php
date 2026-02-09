<div class="w-full max-w-[480px] md:max-w-none mx-auto md:mx-0 bg-gray-50 min-h-screen relative pb-[140px] md:pb-0">
    <div class="fixed md:hidden top-0 left-1/2 -translate-x-1/2 w-full max-w-[480px] bg-white z-40 shadow-sm">
        <div class="flex items-center justify-between h-16 px-4">
            <div class="flex items-center">
                <button onclick="history.back()" class="p-2 hover:bg-gray-50 rounded-full">
                    <i class="bi bi-arrow-left text-xl"></i>
                </button>
                <h1 class="ml-2 text-lg font-semibold">Detail Produk</h1>
            </div>

            <a href="{{ route('shopping-cart') }}" class="relative p-2 hover:bg-gray-50 rounded-full transition-colors">
                <i class="bi bi-cart text-xl"></i>
                @if ($cartCount > 0)
                    <div
                        class="absolute -top-1 -right-1 bg-primary text-white text-xs w-5 h-5 flex items-center justify-center rounded-full font-semibold shadow-sm">
                        {{ $cartCount }}
                    </div>
                @endif
            </a>
        </div>
    </div>

    <div class="pt-16 md:pt-8 md:px-8 lg:px-12 md:py-8">
        <div class="hidden md:block mb-6 max-w-7xl mx-auto">
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
                <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a>
                <i class="bi bi-chevron-right text-xs"></i>
                <span class="text-gray-800 font-medium">{{ $product->name }}</span>
            </div>
        </div>

        <div class="md:grid md:grid-cols-[1fr_1fr] lg:grid-cols-[5fr_7fr] md:gap-8 md:max-w-7xl md:mx-auto">

            <div class="md:sticky md:top-24 md:h-fit">
                <div
                    class="relative bg-gray-100 md:bg-white md:border md:border-gray-200 h-[350px] md:h-[480px] md:rounded-xl md:overflow-hidden flex items-center justify-center md:shadow-sm">
                    @if ($currentImage)
                        <img src="{{ url('storage/' . $currentImage) }}" alt="{{ $product->name }}"
                            class="w-full h-full object-cover">
                    @else
                        <img src="{{ asset('image/no-pictures.png') }}" alt="No image available"
                            class="w-1/3 h-auto object-contain opacity-60">
                    @endif

                    @if (count($images) > 1)
                        <button wire:click="previousImage"
                            class="absolute left-2 md:left-3 top-1/2 -translate-y-1/2 p-2 rounded-full bg-black/50 hover:bg-black/70 text-white transition-colors"
                            @if ($currentImageIndex == 0) disabled @endif>
                            <i class="bi bi-chevron-left text-base"></i>
                        </button>
                        <button wire:click="nextImage"
                            class="absolute right-2 md:right-3 top-1/2 -translate-y-1/2 p-2 rounded-full bg-black/50 hover:bg-black/70 text-white transition-colors"
                            @if ($currentImageIndex == count($images) - 1) disabled @endif>
                            <i class="bi bi-chevron-right text-base"></i>
                        </button>
                    @endif
                </div>

                @if (count($images) > 1)
                    <div class="hidden md:flex gap-3 mt-4 overflow-x-auto pb-1">
                        @foreach ($images as $index => $image)
                            <button wire:click="$set('currentImageIndex', {{ $index }})"
                                class="flex-shrink-0 w-20 h-20 rounded-lg border-2 overflow-hidden transition-all {{ $currentImageIndex == $index ? 'border-primary ring-2 ring-primary/20' : 'border-gray-200 hover:border-gray-300' }}">
                                <img src="{{ url('storage/' . $image) }}" alt="{{ $product->name }}"
                                    class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-white md:bg-transparent">
                <div class="p-4 md:p-6 md:bg-white md:rounded-xl md:border md:border-gray-200 md:shadow-sm md:mb-4">
                    <h2 class="text-xl md:text-2xl font-bold text-gray-800 mb-2">{{ $product->name }}</h2>

                    <div class="flex items-center gap-2 mb-4">
                        <div class="flex text-yellow-400 text-sm">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= round($avgRating) ? '-fill' : '' }}"></i>
                            @endfor
                        </div>
                        <span class="text-xs text-gray-500 font-medium">
                            {{ $avgRating }} ({{ $totalReviews }} Ulasan)
                        </span>
                    </div>

                    <div class="text-2xl md:text-3xl font-bold text-primary mb-4">Rp
                        {{ number_format($displayPrice, 0, ',', '.') }}</div>

                    @if (!$hasVariants)
                        <div class="p-3 bg-gray-50 rounded-lg border border-gray-100">
                            <div class="flex justify-between items-center">
                                <span class="text-xs font-semibold text-gray-600">Stok:</span>
                                <span class="text-sm font-medium text-gray-800">{{ $product->stock }}</span>
                            </div>
                        </div>
                    @endif
                </div>

                @if ($hasVariants && count($variantTypes) > 0)
                    <div class="p-4 md:p-6 md:bg-white md:rounded-xl md:border md:border-gray-200 md:shadow-sm md:mb-4">
                        <h3 class="text-base md:text-lg font-bold mb-4 text-gray-800">Pilih Varian</h3>
                        @foreach ($variantTypes as $typeName => $options)
                            <div class="mb-3 last:mb-0">
                                <h4 class="text-xs font-semibold text-gray-600 mb-2">{{ $typeName }}</h4>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($options as $option)
                                        <button
                                            wire:click="selectOption('{{ $typeName }}', '{{ $option }}')"
                                            class="px-3 py-2 border-2 rounded-lg text-sm font-medium transition-all {{ isset($selectedOptions[$typeName]) && $selectedOptions[$typeName] === $option ? 'border-primary bg-primary text-white' : 'border-gray-200 text-gray-700 hover:border-primary hover:text-primary' }}">
                                            {{ $option }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                        @if ($selectedVariant)
                            <div class="mt-3 p-3 bg-gray-50 rounded-lg border border-gray-100">
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-semibold text-gray-600">Stok:</span>
                                    <span
                                        class="text-sm font-medium text-gray-800">{{ $selectedVariant->stock }}</span>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif

                <div class="p-4 bg-white md:hidden border-t border-gray-100 mb-2">
                    <h3 class="font-bold text-gray-800 mb-3 text-lg">Deskripsi</h3>
                    <div class="text-sm text-gray-600 leading-relaxed">
                        {!! $product->description !!}
                    </div>
                </div>

                <div class="hidden md:block md:p-6 md:bg-white md:rounded-xl md:border md:border-gray-200 md:shadow-sm">
                    <div class="space-y-4">
                        <button wire:click="addToCart({{ $product->id }})"
                            {{ $hasVariants && !$selectedVariantId ? 'disabled' : '' }}
                            class="w-full h-12 flex items-center justify-center gap-2 rounded-xl bg-primary text-white font-semibold hover:bg-primary/90 transition-all disabled:opacity-50 disabled:cursor-not-allowed shadow-lg shadow-primary/20">
                            <i class="bi bi-cart-plus text-lg"></i>
                            Tambah ke Keranjang
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="hidden md:block md:mt-6 md:max-w-7xl md:mx-auto">
            <div class="p-6 bg-white rounded-xl border border-gray-200 shadow-sm">
                <h3 class="text-lg font-bold mb-4 text-gray-800">Deskripsi Produk</h3>
                <div class="text-gray-600 text-sm md:text-base leading-relaxed">
                    {!! $product->description !!}
                </div>
            </div>
        </div>

        <div class="mt-2 md:mt-8 md:max-w-7xl md:mx-auto pb-4">
            <div class="p-4 md:p-8 bg-white md:rounded-xl md:border md:border-gray-200 md:shadow-sm">

                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                        <i class="bi bi-star-fill text-yellow-400"></i> Ulasan Pelanggan
                    </h3>
                </div>

                <div class="bg-gray-50 rounded-xl p-6 mb-8 flex items-center gap-6">
                    <div class="text-center">
                        <span class="block text-4xl font-extrabold text-gray-900">{{ $avgRating }}</span>
                        <div class="flex text-yellow-400 text-sm my-1 justify-center">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= round($avgRating) ? '-fill' : '' }}"></i>
                            @endfor
                        </div>
                        <span class="text-xs text-gray-500 font-medium">{{ $totalReviews }} Ulasan</span>
                    </div>
                    <div class="hidden md:block flex-1 border-l border-gray-200 pl-6">
                        <p class="text-sm text-gray-600">
                            Bagikan pengalaman Anda menggunakan produk ini untuk membantu pembeli lain.
                        </p>
                    </div>
                </div>

                <div class="mb-10 p-5 border border-gray-100 rounded-xl bg-white shadow-sm">
                    @auth
                        <h4 class="font-bold text-gray-800 mb-4">Tulis Ulasan Anda</h4>
                        <form wire:submit.prevent="submitReview">
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Berikan Rating</label>
                                <div x-data="{ rating: @entangle('userRating'), hover: 0 }" class="flex gap-1 cursor-pointer">
                                    <template x-for="star in 5">
                                        <i class="bi text-2xl transition-colors"
                                            :class="(hover >= star || rating >= star) ? 'bi-star-fill text-yellow-400' :
                                            'bi-star text-gray-300'"
                                            @click="rating = star" @mouseover="hover = star" @mouseleave="hover = 0">
                                        </i>
                                    </template>
                                </div>
                                @error('userRating')
                                    <span class="text-xs text-red-500 mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Komentar</label>
                                <textarea wire:model="userComment" rows="3"
                                    class="w-full rounded-lg border-gray-300 focus:border-primary focus:ring focus:ring-primary/20 text-sm"
                                    placeholder="Ceritakan pengalaman Anda..."></textarea>
                                @error('userComment')
                                    <span class="text-xs text-red-500 mt-1">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Foto Produk (Opsional)</label>
                                <div class="flex flex-wrap gap-3">
                                    <label
                                        class="cursor-pointer w-20 h-20 flex flex-col items-center justify-center border-2 border-dashed border-gray-300 rounded-lg hover:border-primary hover:bg-gray-50 transition-colors text-gray-400 hover:text-primary relative">

                                        <div wire:loading.flex wire:target="newImages"
                                            class="absolute inset-0 bg-white/80 items-center justify-center z-10 rounded-lg">
                                            <i class="bi bi-arrow-repeat animate-spin text-primary"></i>
                                        </div>

                                        <i class="bi bi-camera text-2xl mb-1"></i>
                                        <span class="text-[10px]">Tambah</span>

                                        <input type="file" wire:model="newImages" multiple class="hidden"
                                            accept="image/*">
                                    </label>

                                    @if (!empty($userImages))
                                        @foreach ($userImages as $index => $image)
                                            <div
                                                class="relative w-20 h-20 rounded-lg overflow-hidden border border-gray-200 group">
                                                <img src="{{ $image->temporaryUrl() }}"
                                                    class="w-full h-full object-cover">
                                                <button type="button" wire:click="removeImage({{ $index }})"
                                                    class="absolute top-1 right-1 w-5 h-5 bg-red-500 text-white rounded-full flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                                                    <i class="bi bi-x"></i>
                                                </button>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                                @error('userImages.*')
                                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                                @enderror
                                @error('newImages.*')
                                    <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="flex justify-end border-t border-gray-100 pt-4">
                                <button type="submit"
                                    class="px-6 py-2.5 bg-primary text-white text-sm font-bold rounded-lg hover:bg-primary/90 transition-colors flex items-center gap-2 disabled:opacity-50 shadow-md shadow-primary/20"
                                    wire:loading.attr="disabled">
                                    <span wire:loading.remove wire:target="submitReview">Kirim Ulasan</span>
                                    <span wire:loading wire:target="submitReview">
                                        <i class="bi bi-arrow-repeat animate-spin"></i> Mengirim...
                                    </span>
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="text-center py-4">
                            <div
                                class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-red-50 mb-3 text-primary">
                                <i class="bi bi-box-arrow-in-right text-xl"></i>
                            </div>
                            <h5 class="font-bold text-gray-800 mb-1">Ingin menulis ulasan?</h5>
                            <p class="text-sm text-gray-500 mb-4">Silakan login terlebih dahulu untuk memberikan penilaian.
                            </p>
                            <a href="{{ route('login') }}"
                                class="inline-block px-6 py-2 border border-primary text-primary font-bold rounded-full hover:bg-primary hover:text-white transition-all text-sm">
                                Masuk Akun
                            </a>
                        </div>
                    @endauth
                </div>

                <section class="py-16 bg-white relative">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-rose-100 rounded-bl-full opacity-50"></div>
                    <div class="absolute bottom-0 left-0 w-32 h-32 bg-gray-100 rounded-tr-full opacity-50"></div>

                    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                        <div class="text-center mb-12">
                            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-4">
                                Apa Kata Mereka?
                            </h2>
                            <div class="w-20 h-1 bg-red-500 mx-auto rounded-full"></div>
                            <p class="mt-4 text-gray-500 text-lg">
                                Ribuan wanita telah membuktikan khasiat produk OneSeven.
                            </p>
                        </div>

                        @if ($reviews->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                                @foreach ($reviews as $review)
                                    <div
                                        class="bg-gray-50 rounded-2xl p-8 relative hover:-translate-y-2 transition-transform duration-300 border border-gray-100 shadow-sm">
                                        <div
                                            class="absolute top-6 right-8 text-red-200 text-6xl font-serif leading-none opacity-50">
                                            "</div>

                                        <div class="flex text-yellow-400 mb-4">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>
                                            @endfor
                                        </div>

                                        <p
                                            class="text-gray-600 mb-6 italic relative z-10 leading-relaxed min-h-[80px]">
                                            "{{ Str::limit($review->comment, 150) }}"
                                        </p>

                                        <div class="flex items-center gap-4 border-t border-gray-200 pt-6">
                                            <img src="{{ $review->user->avatar_url }}"
                                                alt="{{ $review->user->name }}"
                                                class="w-12 h-12 rounded-full object-cover border-2 border-white shadow-sm">

                                            <div>
                                                <h4 class="font-bold text-gray-900 text-sm">{{ $review->user->name }}
                                                </h4>

                                                <span class="text-xs text-gray-400 font-medium">
                                                    Pelanggan Setia &bull; {{ $review->created_at->diffForHumans() }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-10">
                                <p class="text-gray-500">Belum ada ulasan yang ditampilkan.</p>
                            </div>
                        @endif
                    </div>
                </section>

            </div>
        </div>
    </div>

    <div
        class="fixed bottom-[70px] left-1/2 -translate-x-1/2 w-full max-w-[480px] bg-white/95 backdrop-blur-sm border-t border-gray-200 p-4 z-30 md:hidden shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
        <button wire:click="addToCart({{ $product->id }})"
            class="w-full h-12 flex items-center justify-center gap-2 rounded-xl bg-primary text-white font-bold hover:bg-primary/90 transition-colors shadow-lg shadow-primary/30
                {{ $hasVariants && !$selectedVariantId ? 'opacity-75 cursor-not-allowed' : '' }}">
            <i class="bi bi-cart-plus text-lg"></i>
            Tambah ke Keranjang
        </button>
    </div>
</div>
