<div class="font-sans text-gray-700 bg-rose-50/30 min-h-screen">

    <div class="w-full mb-8">
        <div x-data="{
            activeSlide: 0,
            slides: {{ count($banners) }},
            autoplay() {
                setInterval(() => {
                    this.activeSlide = (this.activeSlide + 1) % this.slides
                }, 5000)
            }
        }" x-init="autoplay()"
            class="relative w-full overflow-hidden group bg-gray-200 aspect-[4/3] md:aspect-[21/9]">

            @foreach ($banners as $index => $banner)
                <div x-show="activeSlide === {{ $index }}" x-transition:enter="transition ease-out duration-700"
                    x-transition:enter-start="opacity-0 scale-105" x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-700" x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-105" class="absolute inset-0 w-full h-full">

                    <img src="{{ $banner['image'] }}" alt="Banner {{ $index + 1 }}"
                        class="w-full h-full object-cover object-center">

                    <div class="absolute inset-0 bg-gradient-to-r from-black/50 to-transparent flex items-center">
                        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                            <div class="max-w-lg text-white">
                                <h2 class="text-3xl md:text-5xl font-bold mb-2 leading-tight drop-shadow-md">
                                    {{ $banner['title'] }}
                                </h2>
                                <p class="text-sm md:text-lg mb-6 text-gray-100 drop-shadow">
                                    {{ $banner['subtitle'] }}
                                </p>
                                <a href="{{ route('store') }}"
                                    class="inline-block bg-red-600 hover:bg-red-700 text-white px-6 py-2.5 rounded-full font-semibold shadow-lg transition transform hover:-translate-y-1 text-sm md:text-base">
                                    Belanja Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2 z-10">
                @foreach ($banners as $index => $banner)
                    <button @click="activeSlide = {{ $index }}"
                        :class="activeSlide === {{ $index }} ? 'bg-white w-8' : 'bg-white/50 w-2 hover:bg-white'"
                        class="h-2 rounded-full transition-all duration-300"></button>
                @endforeach
            </div>

            <button @click="activeSlide = activeSlide === 0 ? slides - 1 : activeSlide - 1"
                class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/30 hover:bg-white/80 text-white hover:text-red-600 p-2 rounded-full opacity-0 group-hover:opacity-100 transition duration-300 hidden md:block">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>
            <button @click="activeSlide = (activeSlide + 1) % slides"
                class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/30 hover:bg-white/80 text-white hover:text-red-600 p-2 rounded-full opacity-0 group-hover:opacity-100 transition duration-300 hidden md:block">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>

        </div>
    </div>

    {{-- trust badge section --}}
    <section class="py-8 bg-white border-b border-gray-100">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
                <div class="flex flex-col items-center justify-center gap-2 group cursor-default">
                    <div
                        class="w-12 h-12 rounded-full bg-green-50 text-green-600 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                        <i class="bi bi-patch-check-fill"></i>
                    </div>
                    <div>
                        <h6 class="font-bold text-gray-800 text-sm">BPOM Certified</h6>
                        <p class="text-xs text-gray-500">Terdaftar & Aman</p>
                    </div>
                </div>

                <div class="flex flex-col items-center justify-center gap-2 group cursor-default">
                    <div
                        class="w-12 h-12 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                        <i class="bi bi-gem"></i>
                    </div>
                    <div>
                        <h6 class="font-bold text-gray-800 text-sm">100% Original</h6>
                        <p class="text-xs text-gray-500">Jaminan Uang Kembali</p>
                    </div>
                </div>

                <div class="flex flex-col items-center justify-center gap-2 group cursor-default">
                    <div
                        class="w-12 h-12 rounded-full bg-purple-50 text-purple-600 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                        <i class="bi bi-heart-pulse"></i>
                    </div>
                    <div>
                        <h6 class="font-bold text-gray-800 text-sm">Halal MUI</h6>
                        <p class="text-xs text-gray-500">Bahan Berkualitas</p>
                    </div>
                </div>

                <div class="flex flex-col items-center justify-center gap-2 group cursor-default">
                    <div
                        class="w-12 h-12 rounded-full bg-orange-50 text-orange-600 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                        <i class="bi bi-truck"></i>
                    </div>
                    <div>
                        <h6 class="font-bold text-gray-800 text-sm">Pengiriman Cepat</h6>
                        <p class="text-xs text-gray-500">Seluruh Indonesia</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- products section --}}
    <section class="py-16 bg-rose-50/50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-base text-red-600 font-semibold tracking-wide uppercase">Best Seller</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Koleksi Skincare Favorit
                </p>
                <p class="mt-4 max-w-2xl text-xl text-gray-500 mx-auto">
                    Pilihan terbaik untuk kulit sehat dan bercahaya setiap hari.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse ($products as $product)
                    <div
                        class="bg-white rounded-2xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 border border-rose-50 overflow-hidden group">

                        <div class="relative h-64 overflow-hidden bg-gray-100">
                            @if ($product->first_image_url)
                                <img src="{{ $product->first_image_url }}" alt="{{ $product->name }}"
                                    class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            @else
                                <div class="flex items-center justify-center w-full h-full text-gray-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif

                            @if ($product->category)
                                <div
                                    class="absolute top-2 right-2 bg-white/90 backdrop-blur text-xs font-bold px-2 py-1 rounded text-red-500">
                                    {{ $product->category->name }}
                                </div>
                            @endif
                        </div>

                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-1 line-clamp-1" title="{{ $product->name }}">
                                {{ $product->name }}
                            </h3>

                            <p class="text-red-600 font-bold text-xl mb-4">
                                Rp {{ number_format($product->display_price ?? $product->price, 0, ',', '.') }}
                            </p>

                            {{-- Contoh logic sederhana add to cart --}}
                            <button wire:click="$dispatch('addToCart', { productId: {{ $product->id }} })"
                                class="w-full py-2 px-4 border border-red-600 rounded-full text-red-600 font-semibold hover:bg-red-600 hover:text-white transition duration-300 flex justify-center items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                                Add to Cart
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-1 sm:col-span-2 lg:col-span-4 text-center py-12">
                        <p class="text-gray-500">Belum ada produk favorit yang ditampilkan.</p>
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('store') }}"
                    class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 transition">
                    Lihat Semua Produk
                </a>
            </div>
        </div>
    </section>

    {{-- rewards section --}}
    <section class="py-16 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-rose-50 via-white to-red-50"></div>
        <div
            class="absolute top-0 left-0 w-64 h-64 bg-red-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob">
        </div>
        <div
            class="absolute bottom-0 right-0 w-64 h-64 bg-yellow-100 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000">
        </div>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-12">
                <div
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-red-100 text-red-600 font-semibold text-sm mb-4">
                    <i class="bi bi-gift-fill"></i> OneSeven Rewards
                </div>
                <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-4">
                    Belanja, Kumpulkan Poin, <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-red-600 to-orange-500">Dapat Hadiah
                        Mewah!</span>
                </h2>
                <p class="text-lg text-gray-500">
                    Setiap pembelanjaan <strong>Rp
                        {{ number_format(\App\Models\Store::first()->point_exchange_rate ?? 10000, 0, ',', '.') }}</strong>
                    kamu akan mendapatkan <strong>1 Poin</strong>.
                </p>
            </div>

            @if ($rewards->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach ($rewards as $reward)
                        <div
                            class="group relative bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden flex flex-col">

                            @if ($reward->badge_label)
                                <div class="absolute top-4 left-4 z-20">
                                    <span
                                        class="px-3 py-1 bg-black/70 backdrop-blur-sm text-white text-[10px] font-bold uppercase tracking-wider rounded-lg">
                                        {{ $reward->badge_label }}
                                    </span>
                                </div>
                            @endif

                            <div class="absolute top-4 right-4 z-20">
                                <div
                                    class="flex items-center gap-1.5 px-3 py-1.5 bg-yellow-400 text-yellow-900 font-bold text-xs rounded-full shadow-lg transform group-hover:scale-110 transition-transform">
                                    <i class="bi bi-coin"></i> {{ number_format($reward->points_required) }} Poin
                                </div>
                            </div>

                            <div class="relative h-48 overflow-hidden bg-gray-100">
                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-10">
                                </div>

                                @if ($reward->image)
                                    <img src="{{ asset('storage/' . $reward->image) }}" alt="{{ $reward->title }}"
                                        class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                                        <i class="bi bi-gift text-4xl"></i>
                                    </div>
                                @endif

                                <div
                                    class="absolute bottom-0 left-0 right-0 p-4 translate-y-full group-hover:translate-y-0 transition-transform duration-300 z-20">
                                    <a href="{{ route('loyalty.rewards') }}"
                                        class="block w-full py-2 bg-white text-gray-900 text-center font-bold text-sm rounded-lg hover:bg-gray-50 shadow-lg">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>

                            <div class="p-6 flex-1 flex flex-col">
                                <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-red-600 transition-colors line-clamp-1"
                                    title="{{ $reward->title }}">
                                    {{ $reward->title }}
                                </h3>
                                <div class="text-sm text-gray-500 leading-relaxed mb-4 flex-1 line-clamp-2">
                                    {!! strip_tags($reward->description) !!}
                                </div>

                                <div class="mt-auto pt-4 border-t border-gray-50">
                                    @auth
                                        @php
                                            $userPoints = auth()->user()->points ?? 0;
                                            $percent =
                                                $reward->points_required > 0
                                                    ? min(100, ($userPoints / $reward->points_required) * 100)
                                                    : 0;
                                        @endphp
                                        <div class="flex items-center justify-between text-xs text-gray-400 mb-1">
                                            <span>Progressmu</span>
                                            <span>{{ $userPoints }} / {{ $reward->points_required }}</span>
                                        </div>
                                        <div class="w-full bg-gray-100 rounded-full h-1.5">
                                            <div class="bg-gradient-to-r from-red-500 to-orange-400 h-1.5 rounded-full transition-all duration-1000"
                                                style="width: {{ $percent }}%"></div>
                                        </div>
                                    @else
                                        <div class="flex items-center justify-between text-xs text-gray-400 mb-1">
                                            <span>Progressmu</span>
                                            <span>0 / {{ $reward->points_required }}</span>
                                        </div>
                                        <div class="w-full bg-gray-100 rounded-full h-1.5">
                                            <div class="bg-gray-200 h-1.5 rounded-full w-[0%]"></div>
                                        </div>
                                        <a href="{{ route('login') }}"
                                            class="text-[10px] text-red-500 mt-1 block hover:underline">Login untuk lihat
                                            poin</a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12 bg-white rounded-2xl border border-dashed border-gray-200">
                    <div
                        class="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-4 text-red-400">
                        <i class="bi bi-gift text-3xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Hadiah Segera Hadir!</h3>
                    <p class="text-gray-500">Pantau terus untuk penukaran poin menarik.</p>
                </div>
            @endif

            <div class="mt-12 text-center">
                <a href="{{ route('loyalty.rewards') }}"
                    class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-full text-white bg-red-600 hover:bg-red-700 md:text-lg shadow-lg hover:shadow-red-500/30 transition-all transform hover:-translate-y-1">
                    <i class="bi bi-collection mr-2"></i> Lihat Semua Hadiah
                </a>
            </div>
        </div>
    </section>

    {{-- reviews section --}}

    <section class="py-16 bg-white relative overflow-hidden">
        <div
            class="absolute top-0 left-0 w-64 h-64 bg-rose-50 rounded-full mix-blend-multiply filter blur-3xl opacity-70 -translate-x-1/2 -translate-y-1/2">
        </div>
        <div
            class="absolute bottom-0 right-0 w-64 h-64 bg-red-50 rounded-full mix-blend-multiply filter blur-3xl opacity-70 translate-x-1/2 translate-y-1/2">
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div class="text-center mb-12">
                <h2 class="text-base text-red-600 font-semibold tracking-wide uppercase">Testimonial</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Kata Mereka Tentang Kami
                </p>
            </div>

            <div class="max-w-4xl mx-auto">
                <div x-data="{
                    activeReview: 0,
                    totalReviews: {{ count($reviews) }},
                    nextReview() {
                        this.activeReview = (this.activeReview + 1) % this.totalReviews
                    },
                    prevReview() {
                        this.activeReview = this.activeReview === 0 ? this.totalReviews - 1 : this.activeReview - 1
                    },
                    autoSlide() {
                        setInterval(() => { this.nextReview() }, 6000)
                    }
                }" x-init="autoSlide()"
                    class="relative bg-rose-50/50 rounded-3xl p-8 md:p-12 shadow-sm border border-rose-100">

                    <div class="absolute top-6 left-8 text-red-200 opacity-50">
                        <svg width="60" height="60" viewBox="0 0 24 24" fill="currentColor"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M14.017 21L14.017 18C14.017 16.8954 14.9124 16 16.017 16H19.017C19.5693 16 20.017 15.5523 20.017 15V9C20.017 8.44772 19.5693 8 19.017 8H15.017C14.4647 8 14.017 8.44772 14.017 9V11C14.017 11.5523 13.5693 12 13.017 12H12.017V5H22.017V15C22.017 18.3137 19.3307 21 16.017 21H14.017ZM5.0166 21L5.0166 18C5.0166 16.8954 5.91203 16 7.0166 16H10.0166C10.5689 16 11.0166 15.5523 11.0166 15V9C11.0166 8.44772 10.5689 8 10.0166 8H6.0166C5.46432 8 5.0166 8.44772 5.0166 9V11C5.0166 11.5523 4.56889 12 4.0166 12H3.0166V5H13.0166V15C13.0166 18.3137 10.3303 21 7.0166 21H5.0166Z" />
                        </svg>
                    </div>

                    <div class="relative h-[280px] md:h-[200px] overflow-hidden">
                        @foreach ($reviews as $index => $review)
                            <div x-show="activeReview === {{ $index }}"
                                x-transition:enter="transition ease-out duration-500"
                                x-transition:enter-start="opacity-0 translate-x-10"
                                x-transition:enter-end="opacity-100 translate-x-0"
                                x-transition:leave="transition ease-in duration-300"
                                x-transition:leave-start="opacity-100 translate-x-0"
                                x-transition:leave-end="opacity-0 -translate-x-10"
                                class="absolute inset-0 flex flex-col md:flex-row items-center md:items-start gap-6 md:gap-8 pt-8 md:pt-4">

                                <div class="flex-shrink-0">
                                    <img src="{{ $review->user->avatar_url }}" alt="{{ $review->user->name }}"
                                        class="w-12 h-12 rounded-full object-cover border-2 border-white shadow-sm">
                                </div>

                                <div class="text-center md:text-left flex-1">
                                    <div class="flex justify-center md:justify-start gap-1 text-yellow-400 mb-3">
                                        @for ($i = 0; $i < 5; $i++)
                                            @if ($i < $review->rating)
                                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                                    <path
                                                        d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" />
                                                </svg>
                                            @else
                                                <svg class="w-5 h-5 text-gray-300 fill-current" viewBox="0 0 24 24">
                                                    <path
                                                        d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z" />
                                                </svg>
                                            @endif
                                        @endfor
                                    </div>

                                    <p class="text-lg md:text-xl text-gray-700 italic font-medium leading-relaxed">
                                        "{{ $review->comment }}"
                                    </p>

                                    <div class="mt-4">
                                        <h4 class="font-bold text-gray-900">{{ $review->user->name }}</h4>

                                        <p class="text-sm text-red-500">Pelanggan Setia</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex justify-center md:justify-end gap-2 mt-4 md:mt-0">
                        <button @click="prevReview()"
                            class="p-2 rounded-full bg-white border border-rose-100 text-gray-400 hover:text-red-600 hover:border-red-200 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>
                        <button @click="nextReview()"
                            class="p-2 rounded-full bg-white border border-rose-100 text-gray-400 hover:text-red-600 hover:border-red-200 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="flex justify-center gap-2 mt-6 absolute bottom-6 left-1/2 -translate-x-1/2">
                        @foreach ($reviews as $index => $review)
                            <button @click="activeReview = {{ $index }}"
                                :class="activeReview === {{ $index }} ? 'bg-red-500 w-6' :
                                    'bg-red-200 w-2 hover:bg-red-300'"
                                class="h-2 rounded-full transition-all duration-300"></button>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>
    </section>

    {{-- branches section --}}
    <section class="py-12 bg-gray-50 relative overflow-hidden">
        <style>
            @keyframes marquee {
                0% {
                    transform: translateX(0);
                }

                100% {
                    transform: translateX(-50%);
                }
            }

            .animate-marquee {
                display: flex;
                width: max-content;
                animation: marquee 40s linear infinite;
                /* Sedikit diperlambat agar mudah dibaca karena card kecil */
            }

            .animate-marquee:hover {
                animation-play-state: paused;
            }
        </style>

        <div class="absolute top-0 left-0 w-full h-full opacity-30 pointer-events-none">
            <div class="absolute right-0 top-0 w-64 h-64 bg-red-100 rounded-full blur-3xl mix-blend-multiply"></div>
            <div class="absolute left-0 bottom-0 w-64 h-64 bg-orange-100 rounded-full blur-3xl mix-blend-multiply">
            </div>
        </div>

        <div class="container-fluid relative z-10">
            <div class="text-center mb-10 px-4">
                <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 mb-3">
                    Kunjungi Store Kami
                </h2>
                <div class="w-16 h-1 bg-red-500 mx-auto rounded-full"></div>
                <p class="mt-3 text-sm text-gray-500">
                    Temukan pengalaman berbelanja langsung di cabang terdekat.
                </p>
            </div>

            <div class="relative w-full overflow-hidden">
                <div
                    class="absolute left-0 top-0 bottom-0 w-8 md:w-24 bg-gradient-to-r from-gray-50 to-transparent z-20 pointer-events-none">
                </div>
                <div
                    class="absolute right-0 top-0 bottom-0 w-8 md:w-24 bg-gradient-to-l from-gray-50 to-transparent z-20 pointer-events-none">
                </div>

                <div class="animate-marquee flex gap-5 pl-4">
                    @for ($i = 0; $i < 2; $i++)
                        @foreach ($branches as $branch)
                            <div
                                class="w-[240px] md:w-[280px] flex-shrink-0 bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 group border border-gray-100">

                                <div class="relative h-40 overflow-hidden">
                                    @php
                                        $imageUrl = Illuminate\Support\Str::startsWith($branch->image, 'http')
                                            ? $branch->image
                                            : asset('storage/' . $branch->image);
                                    @endphp

                                    <img src="{{ $imageUrl }}" alt="{{ $branch->name }}"
                                        class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">

                                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>

                                    <div class="absolute bottom-3 left-3 text-white right-3">
                                        <h3 class="text-base font-bold mb-0.5 line-clamp-1 leading-tight">
                                            {{ $branch->name }}</h3>
                                        <div class="flex items-center text-[10px] text-gray-200">
                                            <i class="bi bi-geo-alt-fill mr-1 text-red-400"></i> Open Daily
                                        </div>
                                    </div>
                                </div>

                                <div class="p-4">
                                    <div class="space-y-2 h-[85px]">
                                        <div class="flex items-start gap-2.5">
                                            <div
                                                class="w-5 h-5 rounded-full bg-red-50 flex items-center justify-center flex-shrink-0 text-red-500 mt-0.5">
                                                <i class="bi bi-geo-alt text-[10px]"></i>
                                            </div>
                                            <p class="text-gray-600 text-[11px] leading-snug line-clamp-3">
                                                {{ $branch->address }}
                                            </p>
                                        </div>

                                        <div class="flex items-center gap-2.5">
                                            <div
                                                class="w-5 h-5 rounded-full bg-green-50 flex items-center justify-center flex-shrink-0 text-green-500">
                                                <i class="bi bi-whatsapp text-[10px]"></i>
                                            </div>
                                            <p class="text-gray-600 text-[11px] font-medium">
                                                {{ $branch->phone ?? '-' }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-3 pt-3 border-t border-gray-100 flex gap-2">
                                        @if (!empty($branch->map_url) && $branch->map_url !== '#')
                                            <a href="{{ $branch->map_url }}" target="_blank"
                                                class="flex-1 py-1.5 bg-gray-900 text-white text-center text-[11px] font-bold rounded-lg hover:bg-gray-800 transition-colors shadow-sm">
                                                <i class="bi bi-map mr-1"></i> Maps
                                            </a>
                                        @else
                                            <button disabled
                                                class="flex-1 py-1.5 bg-gray-100 text-gray-400 text-center text-[11px] font-bold rounded-lg cursor-not-allowed">
                                                <i class="bi bi-map mr-1"></i> Maps
                                            </button>
                                        @endif

                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $branch->phone ?? '') }}"
                                            target="_blank"
                                            class="w-8 h-8 flex items-center justify-center rounded-lg bg-green-100 text-green-600 hover:bg-green-200 transition-colors">
                                            <i class="bi bi-whatsapp text-sm"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endfor
                </div>
            </div>

            @if ($branches->isEmpty())
                <div class="text-center py-8">
                    <p class="text-xs text-gray-500">Belum ada informasi cabang.</p>
                </div>
            @endif

        </div>
    </section>

    <style>
        @keyframes marquee {
            0% {
                transform: translateX(0);
            }

            100% {
                /* Bergerak ke kiri sejauh 50% (karena kita menduplikasi konten jadi 2x panjang) */
                transform: translateX(-50%);
            }
        }

        .animate-marquee {
            /* Durasi 40 detik, linear (rata), infinite loop */
            animation: marquee 40s linear infinite;
        }
    </style>

    {{-- Reseller Recruitment Section --}}
    <section class="py-16 relative overflow-hidden">
        <div class="absolute inset-0 bg-gray-900">
            <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?auto=format&fit=crop&w=1600&q=80"
                class="w-full h-full object-cover opacity-20 mix-blend-overlay">
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <div
                class="bg-white/10 backdrop-blur-md border border-white/20 rounded-3xl p-8 md:p-12 md:flex items-center justify-between gap-10">

                <div class="flex-1 text-center md:text-left mb-8 md:mb-0">
                    <span
                        class="inline-block px-4 py-1.5 rounded-full bg-red-500 text-white font-bold text-xs uppercase tracking-wider mb-4 animate-pulse">
                        Peluang Bisnis
                    </span>
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                        Jadilah Bagian dari Kesuksesan <span class="text-red-500">OneSevenStore</span>
                    </h2>
                    <p class="text-gray-200 text-lg mb-6 leading-relaxed">
                        Dapatkan harga khusus untuk Reseller, Agent, hingga Distributor. Margin keuntungan tinggi dan
                        dukungan materi promosi lengkap.
                    </p>

                    <div class="grid grid-cols-2 gap-4 text-left">
                        <div class="flex items-center gap-2 text-white/90">
                            <i class="bi bi-check-circle-fill text-green-400"></i>
                            <span class="text-sm">Diskon s/d 40%</span>
                        </div>
                        <div class="flex items-center gap-2 text-white/90">
                            <i class="bi bi-check-circle-fill text-green-400"></i>
                            <span class="text-sm">Marketing Kit Gratis</span>
                        </div>
                        <div class="flex items-center gap-2 text-white/90">
                            <i class="bi bi-check-circle-fill text-green-400"></i>
                            <span class="text-sm">Reward Point Khusus</span>
                        </div>
                        <div class="flex items-center gap-2 text-white/90">
                            <i class="bi bi-check-circle-fill text-green-400"></i>
                            <span class="text-sm">Mentoring Bisnis</span>
                        </div>
                    </div>
                </div>

                <div
                    class="md:w-1/3 bg-white rounded-2xl p-6 shadow-2xl transform rotate-1 hover:rotate-0 transition-transform duration-300">
                    <div class="text-center">
                        <h3 class="font-bold text-gray-800 text-xl mb-2">Daftar Sekarang</h3>
                        <p class="text-sm text-gray-500 mb-6">Konsultasi gratis dengan tim bisnis kami.</p>

                        {{-- [LOGIKA BARU] Normalisasi Nomor WhatsApp --}}
                        @php
                            $waNumber = $store->whatsapp ?? '';
                            // 1. Hapus semua karakter selain angka
                            $waNumber = preg_replace('/[^0-9]/', '', $waNumber);

                            // 2. Pastikan format diawali 62
                            if (Illuminate\Support\Str::startsWith($waNumber, '0')) {
                                // Ubah 08xx jadi 628xx
                                $waNumber = '62' . substr($waNumber, 1);
                            } elseif (!Illuminate\Support\Str::startsWith($waNumber, '62')) {
                                // Ubah 8xx jadi 628xx
                                $waNumber = '62' . $waNumber;
                            }
                        @endphp

                        <a href="https://wa.me/{{ $waNumber }}?text=Halo%20Admin,%20saya%20tertarik%20join%20mitra%20bisnis%20OneSeven"
                            target="_blank"
                            class="block w-full py-3 bg-green-500 hover:bg-green-600 text-white font-bold rounded-xl transition-colors mb-3 flex items-center justify-center gap-2 shadow-lg shadow-green-500/30">
                            <i class="bi bi-whatsapp"></i> Chat WhatsApp
                        </a>

                        <p class="text-[10px] text-gray-400 text-center">
                            *Syarat dan ketentuan berlaku
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- Faq Section --}}
    <section class="py-16 bg-rose-50/30 relative">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-4xl">
            <div class="text-center mb-12">
                <h2 class="text-base text-red-600 font-semibold tracking-wide uppercase">FAQ</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                    Pertanyaan yang Sering Diajukan
                </p>
                <p class="mt-4 max-w-2xl text-lg text-gray-500 mx-auto">
                    Temukan jawaban atas pertanyaan umum tentang OneSevenStore, produk, dan kemitraan.
                </p>
            </div>

            <div x-data="{ activeAccordion: null }" class="space-y-4">

                @foreach ($faqs as $index => $faq)
                    <div class="bg-white border border-rose-100 rounded-xl overflow-hidden transition-all duration-300 hover:shadow-md"
                        :class="activeAccordion === {{ $index }} ? 'shadow-md ring-1 ring-rose-200' : ''">

                        <button
                            @click="activeAccordion = activeAccordion === {{ $index }} ? null : {{ $index }}"
                            class="w-full flex justify-between items-center px-6 py-5 text-left focus:outline-none bg-white">

                            <span class="text-lg font-bold text-gray-800"
                                :class="activeAccordion === {{ $index }} ? 'text-red-600' : ''">
                                {{ $faq->question }}
                            </span>

                            <span class="ml-6 flex-shrink-0 transition-transform duration-300"
                                :class="activeAccordion === {{ $index }} ? 'rotate-180' : ''">
                                <svg class="w-6 h-6 text-gray-400"
                                    :class="activeAccordion === {{ $index }} ? 'text-red-500' : ''"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </span>
                        </button>

                        <div x-show="activeAccordion === {{ $index }}" x-collapse
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 -translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0" class="px-6 pb-6 pt-0 bg-white">

                            <div class="text-base text-gray-600 leading-relaxed border-t border-rose-50 pt-4">
                                {!! nl2br(e($faq->answer)) !!}
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>

            <div class="mt-10 text-center">
                <p class="text-gray-500">
                    Masih punya pertanyaan lain?
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $store->whatsapp ?? '') }}"
                        target="_blank" class="font-semibold text-red-600 hover:text-red-700 hover:underline">
                        Hubungi Admin WhatsApp Kami
                    </a>
                </p>
            </div>
        </div>
    </section>

    {{-- footer section --}}
    <footer class="bg-white border-t border-rose-100">
        <div class="container mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <div class="md:flex md:justify-between">
                <div class="mb-8 md:mb-0">
                    <span class="text-2xl font-bold text-red-600">OneSeven</span>
                    <p class="mt-2 text-gray-500 max-w-sm text-sm">
                        Cosmetics and Treatment. Solusi kecantikan terpercaya untuk Anda.
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-8 sm:gap-6 sm:grid-cols-3">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-400 tracking-wider uppercase">Store</h3>
                        <ul class="mt-4 space-y-4">
                            <li><a href="#" class="text-base text-gray-500 hover:text-red-600">Produk Baru</a>
                            </li>
                            <li><a href="#" class="text-base text-gray-500 hover:text-red-600">Best Seller</a>
                            </li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-gray-400 tracking-wider uppercase">Support</h3>
                        <ul class="mt-4 space-y-4">
                            <li><a href="#" class="text-base text-gray-500 hover:text-red-600">Hubungi Kami</a>
                            </li>
                            <li><a href="#" class="text-base text-gray-500 hover:text-red-600">FAQ</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="mt-8 border-t border-gray-100 pt-8 md:flex md:items-center md:justify-between">
                <p class="text-base text-gray-400 text-center">&copy; 2024 OneSeven Cosmetics. All rights reserved.</p>
            </div>
        </div>
    </footer>
</div>
