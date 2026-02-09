<div class="w-full max-w-[480px] md:max-w-none mx-auto md:mx-0 bg-gray-50 min-h-screen relative pb-24 md:pb-0">
    <div class="fixed md:hidden top-0 left-1/2 -translate-x-1/2 w-full max-w-[480px] bg-white z-50 shadow-sm">
        <div class="flex items-center h-16 px-4">
            <button onclick="history.back()" class="p-2 hover:bg-gray-50 rounded-full">
                <i class="bi bi-arrow-left text-xl"></i>
            </button>
            <h1 class="ml-2 text-lg font-semibold">Profil Saya</h1>
        </div>
    </div>

    <div class="pt-16 md:pt-8 md:px-8 lg:px-12 md:py-8">
        <div class="hidden md:block mb-6">
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
                <a href="{{ route('home') }}" class="hover:text-primary transition-colors">Home</a>
                <i class="bi bi-chevron-right text-xs"></i>
                <span class="text-gray-800 font-medium">Profil</span>
            </div>
            <h1 class="text-2xl font-bold text-gray-800">Profil Saya</h1>
        </div>

        <div class="md:grid md:grid-cols-12 md:gap-8">
            <div class="md:col-span-5 lg:col-span-4 space-y-6">

                <div
                    class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 text-center relative overflow-hidden">
                    <form wire:submit.prevent="saveProfile">
                        <div class="relative w-24 h-24 mx-auto mb-4 group">
                            <div wire:loading wire:target="newAvatar"
                                class="absolute inset-0 bg-white/80 rounded-full z-20 flex items-center justify-center">
                                <i class="bi bi-arrow-repeat animate-spin text-primary text-2xl"></i>
                            </div>
                            <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-gray-50 shadow-inner">
                                @if ($newAvatar)
                                    <img src="{{ $newAvatar->temporaryUrl() }}" class="w-full h-full object-cover">
                                @else
                                    <img src="{{ $avatar }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <label for="avatar-upload"
                                class="absolute bottom-0 right-0 bg-white border border-gray-200 shadow-md p-2 rounded-full cursor-pointer hover:bg-gray-50 transition-colors z-10">
                                <i class="bi bi-camera-fill text-gray-600 text-sm"></i>
                                <input type="file" id="avatar-upload" wire:model="newAvatar" class="hidden"
                                    accept="image/*">
                            </label>
                        </div>

                        <div class="mb-2">
                            <input type="text" wire:model="name"
                                class="text-center font-bold text-gray-800 text-lg border-b border-transparent hover:border-gray-300 focus:border-primary focus:outline-none bg-transparent w-full pb-1 transition-colors"
                                placeholder="Nama Lengkap">
                            @error('name')
                                <span class="text-xs text-red-500 block mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <p class="text-gray-500 text-sm mb-4">{{ $email }}</p>

                        <div x-data="{ dirty: false }" x-init="$watch('$wire.newAvatar', () => dirty = true);
                        $watch('$wire.name', () => dirty = true)">
                            <button type="submit"
                                class="w-full py-2 px-4 bg-primary text-white text-sm font-semibold rounded-lg hover:bg-primary/90 transition-all shadow-md shadow-primary/20 flex items-center justify-center gap-2"
                                wire:loading.attr="disabled">
                                <span wire:loading.remove>Simpan Perubahan</span>
                                <span wire:loading><i class="bi bi-arrow-repeat animate-spin"></i> Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                </div>

                <a href="{{ route('loyalty.rewards') }}"
                    class="block group transform transition-all hover:scale-[1.02]">
                    <div
                        class="bg-gradient-to-r from-yellow-400 to-yellow-600 rounded-2xl shadow-lg shadow-yellow-500/20 text-white p-6 relative overflow-hidden">
                        <div
                            class="absolute -right-6 -top-6 w-24 h-24 bg-white/20 rounded-full blur-xl group-hover:scale-110 transition-transform duration-700">
                        </div>
                        <div class="absolute -left-6 -bottom-6 w-20 h-20 bg-white/20 rounded-full blur-xl"></div>

                        <div class="relative z-10 flex justify-between items-start">
                            <div>
                                <p class="text-yellow-100 text-sm font-medium mb-1 flex items-center gap-1">
                                    OneSeven Points <i class="bi bi-chevron-right text-xs opacity-70"></i>
                                </p>
                                <h2 class="text-3xl font-bold">{{ number_format($points, 0, ',', '.') }}</h2>
                                <p class="text-xs text-yellow-50 mt-2">Tukarkan dengan hadiah menarik</p>
                            </div>
                            <div
                                class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center backdrop-blur-sm group-hover:bg-white/30 transition-colors">
                                <i class="bi bi-gift-fill text-xl"></i>
                            </div>
                        </div>
                    </div>
                </a>

                <div class="md:hidden">
                    <button wire:click="logout"
                        class="w-full bg-white border border-red-100 text-red-600 font-medium p-4 rounded-2xl flex items-center justify-between hover:bg-red-50 transition-colors group">
                        <div class="flex items-center gap-3">
                            <i class="bi bi-box-arrow-right text-xl"></i>
                            <span>Keluar Akun</span>
                        </div>
                        <i class="bi bi-chevron-right text-gray-300 group-hover:text-red-400"></i>
                    </button>
                </div>
            </div>

            <div class="md:col-span-7 lg:col-span-8 space-y-6 mt-6 md:mt-0">

                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-5 border-b border-gray-200 bg-gray-50">
                        <h3 class="font-semibold text-lg text-gray-800">Transaksi Saya</h3>
                    </div>
                    <div class="p-2">
                        <a href="{{ route('orders') }}"
                            class="flex items-center justify-between p-4 hover:bg-gray-50 rounded-xl transition-colors group">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">
                                    <i class="bi bi-bag-check-fill"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-800">Riwayat Pesanan</div>
                                    <div class="text-xs text-gray-500">Lihat status dan riwayat belanja</div>
                                </div>
                            </div>
                            <i class="bi bi-chevron-right text-gray-400 group-hover:text-gray-600"></i>
                        </a>

                        <a href="{{ route('loyalty.rewards', ['tab' => 'history']) }}"
                            class="flex items-center justify-between p-4 hover:bg-gray-50 rounded-xl transition-colors group">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-10 h-10 rounded-full bg-purple-50 flex items-center justify-center text-purple-600">
                                    <i class="bi bi-clock-history"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-800">Riwayat Penukaran Poin</div>
                                    <div class="text-xs text-gray-500">Cek status hadiah yang ditukar</div>
                                </div>
                            </div>
                            <i class="bi bi-chevron-right text-gray-400 group-hover:text-gray-600"></i>
                        </a>

                        <a href="{{ route('shopping-cart') }}"
                            class="flex items-center justify-between p-4 hover:bg-gray-50 rounded-xl transition-colors group">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-10 h-10 rounded-full bg-orange-50 flex items-center justify-center text-orange-600">
                                    <i class="bi bi-cart-fill"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-800">Keranjang Belanja</div>
                                    <div class="text-xs text-gray-500">Lihat barang yang belum dibayar</div>
                                </div>
                            </div>
                            <i class="bi bi-chevron-right text-gray-400 group-hover:text-gray-600"></i>
                        </a>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="p-5 border-b border-gray-200 bg-gray-50">
                        <h3 class="font-semibold text-lg text-gray-800">Bantuan & Dukungan</h3>
                    </div>
                    <div class="p-2">
                        <a href="https://wa.me/{{ $whatsapp }}" target="_blank"
                            class="flex items-center justify-between p-4 hover:bg-green-50 rounded-xl transition-colors group">
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                                    <i class="bi bi-whatsapp"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-800 group-hover:text-green-700">Hubungi via
                                        WhatsApp</div>
                                    <div class="text-xs text-gray-500">Chat admin untuk bantuan</div>
                                </div>
                            </div>
                            <i class="bi bi-chevron-right text-gray-400 group-hover:text-green-600"></i>
                        </a>
                    </div>
                </div>

                <div class="hidden md:block">
                    <button wire:click="logout"
                        class="w-full bg-white border border-red-200 text-red-600 font-medium p-4 rounded-2xl flex items-center justify-center gap-2 hover:bg-red-50 transition-colors">
                        <i class="bi bi-box-arrow-right text-xl"></i>
                        <span>Keluar dari Aplikasi</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
