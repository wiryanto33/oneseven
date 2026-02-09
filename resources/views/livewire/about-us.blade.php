<div class="w-full bg-white min-h-screen pb-20 md:pb-0">

    <div class="relative h-[250px] md:h-[350px] bg-gray-200">
        <img src="{{ $storeData->cover_image }}" alt="Store Front" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/40"></div>

        <div class="absolute -bottom-12 left-1/2 -translate-x-1/2 md:left-8 md:translate-x-0">
            <div class="w-24 h-24 md:w-32 md:h-32 bg-white rounded-full p-1 shadow-xl">
                <div
                    class="w-full h-full rounded-full bg-gray-50 overflow-hidden flex items-center justify-center border border-gray-100">
                    @if ($storeData->image)
                        <img src="{{ asset('storage/' . $storeData->image) }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-3xl font-bold text-primary">17</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 md:px-8 pt-16 md:pt-8">
        <div class="flex flex-col md:flex-row gap-10">

            <div class="md:w-2/3 space-y-8">

                <div class="text-center md:text-left">
                    <h1 class="text-3xl font-bold text-gray-900">{{ $storeData->name }}</h1>
                    <p class="text-primary font-medium mt-1">{{ $storeData->tagline }}</p>
                </div>

                <div class="prose max-w-none text-gray-600 leading-relaxed text-justify">
                    {!! $storeData->description !!}
                    <p>
                        Kami percaya bahwa kecantikan harus dapat diakses oleh semua orang. Oleh karena itu,
                        kami terus berinovasi untuk menghadirkan pengalaman belanja yang mudah, cepat, dan menyenangkan.
                    </p>
                </div>

                <div class="grid grid-cols-3 gap-4 border-y border-gray-100 py-6">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-gray-900">100%</div>
                        <div class="text-xs text-gray-500 uppercase tracking-wide mt-1">Original</div>
                    </div>
                    <div class="text-center border-l border-gray-100">
                        <div class="text-2xl font-bold text-gray-900">24/7</div>
                        <div class="text-xs text-gray-500 uppercase tracking-wide mt-1">Support</div>
                    </div>
                    <div class="text-center border-l border-gray-100">
                        <div class="text-2xl font-bold text-gray-900">Top</div>
                        <div class="text-xs text-gray-500 uppercase tracking-wide mt-1">Quality</div>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <i class="bi bi-geo-alt-fill text-red-500"></i> Lokasi Toko
                    </h3>
                    <div
                        class="w-full h-[300px] bg-gray-100 rounded-2xl overflow-hidden shadow-sm border border-gray-200">
                        <iframe src="{{ $storeData->map_embed }}" width="100%" height="100%" style="border:0;"
                            allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>

            <div class="md:w-1/3 space-y-6">

                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-4">Informasi Kontak</h3>

                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <div
                                class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-gray-500 shadow-sm shrink-0">
                                <i class="bi bi-geo-alt"></i>
                            </div>
                            <span class="text-sm text-gray-600">{{ $storeData->address }}</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div
                                class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-gray-500 shadow-sm shrink-0">
                                <i class="bi bi-clock"></i>
                            </div>
                            <span class="text-sm text-gray-600">{{ $storeData->opening_hours }}</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <div
                                class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-gray-500 shadow-sm shrink-0">
                                <i class="bi bi-envelope"></i>
                            </div>
                            <span class="text-sm text-gray-600">{{ $storeData->email }}</span>
                        </li>
                    </ul>

                    <a href="https://wa.me/{{ $storeData->whatsapp }}" target="_blank"
                        class="mt-6 w-full flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600 text-white py-3 rounded-xl font-bold transition-all shadow-lg shadow-green-500/20">
                        <i class="bi bi-whatsapp"></i> Chat WhatsApp
                    </a>
                </div>

                <div>
                    <h3 class="font-bold text-gray-900 mb-4 px-2">Ikuti Kami</h3>
                    <div class="grid grid-cols-1 gap-3">
                        @foreach ($storeData->socials as $social)
                            <a href="{{ $social['url'] }}"
                                class="flex items-center gap-3 p-3 rounded-xl border border-gray-100 hover:bg-gray-50 transition-colors group">
                                <div
                                    class="w-10 h-10 rounded-full {{ $social['bg'] }} {{ $social['color'] }} flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                                    <i class="bi {{ $social['icon'] }}"></i>
                                </div>
                                <span class="font-medium text-gray-700">{{ $social['name'] }}</span>
                                <i class="bi bi-arrow-right ml-auto text-gray-300 group-hover:text-gray-500"></i>
                            </a>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- footer section --}}
    {{-- PERUBAHAN: Ditambahkan mt-16 (margin-top) dan md:mt-24 agar berjarak dari konten atas --}}
    <footer class="bg-white border-t border-rose-100 mt-16 md:mt-24">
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
