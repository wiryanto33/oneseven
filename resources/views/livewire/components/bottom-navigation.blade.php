<nav x-data="{ openMobileMenu: false, openDesktopDropdown: false }"
    class="fixed bottom-0 left-0 w-full z-50 h-[70px] bg-white border-t border-gray-100 md:top-0 md:bottom-auto md:border-t-0 md:h-[80px] md:bg-white/95 md:backdrop-blur-sm md:shadow-sm transition-all">

    <div class="grid h-full grid-cols-4 md:hidden relative z-50 bg-white">

        <a href="{{ route('home') }}"
            class="flex flex-col items-center justify-center {{ request()->routeIs('home') ? 'text-primary' : 'text-gray-400 hover:text-primary' }}">
            <i class="bi bi-house{{ request()->routeIs('home') ? '-fill' : '' }} text-2xl mb-1"></i>
            <span class="text-[10px] font-medium">Beranda</span>
        </a>

        <a href="{{ route('store') }}"
            class="flex flex-col items-center justify-center {{ request()->routeIs('store') ? 'text-primary' : 'text-gray-400 hover:text-primary' }}">
            <i class="bi bi-shop{{ request()->routeIs('store') ? '-window' : '' }} text-2xl mb-1"></i>
            <span class="text-[10px] font-medium">Store</span>
        </a>

        <a href="{{ route('shopping-cart') }}"
            class="flex flex-col items-center justify-center {{ request()->routeIs('shopping-cart') ? 'text-primary' : 'text-gray-400 hover:text-primary' }}">
            <i class="bi bi-bag{{ request()->routeIs('shopping-cart') ? '-fill' : '' }} text-2xl mb-1"></i>
            <span class="text-[10px] font-medium">Keranjang</span>
        </a>

        <button @click="openMobileMenu = !openMobileMenu"
            class="flex flex-col items-center justify-center text-gray-400 hover:text-primary transition-colors focus:outline-none">
            <i class="text-2xl mb-1 bi" :class="openMobileMenu ? 'bi-x-lg text-primary' : 'bi-grid'"></i>
            <span class="text-[10px] font-medium" x-text="openMobileMenu ? 'Tutup' : 'Menu'"></span>
        </button>
    </div>

    <div x-show="openMobileMenu"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-10"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-10"
         class="absolute bottom-[70px] left-0 w-full bg-white rounded-t-3xl shadow-[0_-5px_20px_-5px_rgba(0,0,0,0.1)] border-t border-gray-100 p-6 md:hidden z-40"
         style="display: none;">

        <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Menu Lainnya</p>

        <div class="grid grid-cols-3 gap-6">
            <a href="{{ route('orders') }}" class="flex flex-col items-center gap-2 group">
                <div class="w-12 h-12 rounded-2xl bg-red-50 text-primary flex items-center justify-center text-xl group-hover:bg-primary group-hover:text-white transition-colors">
                    <i class="bi bi-receipt"></i>
                </div>
                <span class="text-xs font-medium text-gray-600">Pesanan</span>
            </a>

            <a href="{{ route('profile') }}" class="flex flex-col items-center gap-2 group">
                <div class="w-12 h-12 rounded-2xl bg-red-50 text-primary flex items-center justify-center text-xl group-hover:bg-primary group-hover:text-white transition-colors">
                    <i class="bi bi-person"></i>
                </div>
                <span class="text-xs font-medium text-gray-600">Akun</span>
            </a>

            <a href="#" class="flex flex-col items-center gap-2 group">
                <div class="w-12 h-12 rounded-2xl bg-red-50 text-primary flex items-center justify-center text-xl group-hover:bg-primary group-hover:text-white transition-colors">
                    <i class="bi bi-info-circle"></i>
                </div>
                <span class="text-xs font-medium text-gray-600">Info</span>
            </a>
        </div>
    </div>

    <div class="items-center justify-between hidden h-full px-8 md:flex lg:px-12 xl:px-16 mx-auto max-w-7xl">

        <a href="{{ route('home') }}" class="flex items-center gap-3 group">
            @if ($store && $store->image)
                <div class="relative w-14 h-14 transition-all duration-300 rounded-xl overflow-hidden border border-gray-100 group-hover:shadow-md">
                    <img src="{{ asset('storage/' . $store->image) }}" alt="Logo" class="w-full h-full object-cover">
                </div>
            @else
                <div class="flex items-center justify-center w-14 h-14 rounded-xl bg-gradient-to-br from-primary to-secondary text-white shadow-sm">
                    <i class="bi bi-shop text-2xl"></i>
                </div>
            @endif

            <span class="text-2xl font-bold tracking-tight text-gray-800 group-hover:text-primary transition-colors">
                {{ $store->name ?? config('app.name') }}
            </span>
        </a>

        <div class="flex items-center gap-8">

            <a href="{{ route('home') }}" class="text-sm font-medium transition-colors hover:text-primary {{ request()->routeIs('home') ? 'text-primary' : 'text-gray-500' }}">Beranda</a>
            <a href="{{ route('store') }}" class="text-sm font-medium transition-colors hover:text-primary {{ request()->routeIs('store') ? 'text-primary' : 'text-gray-500' }}">Store</a>
            <a href="{{ route('shopping-cart') }}" class="text-sm font-medium transition-colors hover:text-primary {{ request()->routeIs('shopping-cart') ? 'text-primary' : 'text-gray-500' }}">Keranjang</a>

            <div class="h-6 w-px bg-gray-200"></div>

            <div class="relative" @click.away="openDesktopDropdown = false">
                <button @click="openDesktopDropdown = !openDesktopDropdown"
                        class="flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-primary focus:outline-none">
                    <span>Menu</span>
                    <i class="bi bi-chevron-down text-xs transition-transform duration-200" :class="openDesktopDropdown ? 'rotate-180' : ''"></i>
                </button>

                <div x-show="openDesktopDropdown"
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="opacity-0 scale-95"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     class="absolute right-0 mt-4 w-48 bg-white rounded-xl shadow-xl border border-gray-100 py-2 origin-top-right z-50"
                     style="display: none;">

                    <a href="{{ route('orders') }}" class="block px-4 py-2 text-sm text-gray-600 hover:bg-red-50 hover:text-primary">
                        <i class="bi bi-receipt mr-2"></i> Pesanan Saya
                    </a>
                    <a href="{{route('about-us')}}" class="block px-4 py-2 text-sm text-gray-600 hover:bg-red-50 hover:text-primary">
                        <i class="bi bi-info-circle mr-2"></i> Tentang Kami
                    </a>
                </div>
            </div>

            <a href="{{ route('profile') }}" class="w-10 h-10 rounded-full bg-gray-50 border border-gray-200 flex items-center justify-center text-gray-600 hover:border-primary hover:text-primary transition-all overflow-hidden relative">
                @auth
                    <img src="{{ auth()->user()->avatar_url }}" alt="Avatar" class="w-full h-full object-cover">
                @else
                    <i class="bi bi-person-fill text-xl"></i>
                @endauth
            </a>
        </div>
    </div>
</nav>
