<div class="w-full min-h-screen bg-gray-50 flex items-center justify-center p-4 md:p-8">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl border border-gray-100">
        <div class="p-8">
            <div class="mb-8 text-center">
                <div class="flex items-center justify-center w-40 h-40 mx-auto mb-6 overflow-hidden relative">

                    @if ($store && $store->image)
                        <img src="{{ asset('storage/' . $store->image) }}" alt="{{ $store->name }}"
                            class="w-full h-full object-contain">
                    @else
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-primary to-secondary flex items-center justify-center rounded-2xl">
                            <span class="text-white text-6xl font-bold">17</span>
                        </div>
                    @endif
                </div>

                <h1 class="mb-2 text-3xl font-bold text-gray-800">Selamat Datang</h1>
                <p class="text-gray-500">
                    {{ $store->name ?? 'OneSeven Store' }}
                </p>
            </div>

            <form wire:submit.prevent="login" class="space-y-5">
                <div>
                    <label class="block mb-2 text-sm font-semibold text-gray-700">Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <i class="text-gray-400 bi bi-envelope"></i>
                        </div>
                        {{-- Pastikan .lazy DIHAPUS agar input lancar --}}
                        <input wire:model="email" type="email" placeholder="nama@example.com"
                            class="w-full py-3 pl-10 pr-4 text-sm text-gray-700 placeholder-gray-400 bg-gray-50 border border-gray-200 rounded-xl focus:border-primary focus:ring-primary focus:outline-none focus:bg-white transition-all @error('email') border-red-500 bg-red-50 @enderror">
                    </div>
                    @error('email')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block mb-2 text-sm font-semibold text-gray-700">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <i class="text-gray-400 bi bi-lock"></i>
                        </div>
                        <input wire:model="password" type="{{ $showPassword ? 'text' : 'password' }}"
                            placeholder="••••••••"
                            class="w-full py-3 pl-10 pr-12 text-sm text-gray-700 placeholder-gray-400 bg-gray-50 border border-gray-200 rounded-xl focus:border-primary focus:ring-primary focus:outline-none focus:bg-white transition-all @error('password') border-red-500 bg-red-50 @enderror">

                        <button type="button" wire:click="togglePassword"
                            class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-400 hover:text-gray-600 transition-colors">
                            <i class="bi bi-eye{{ $showPassword ? '-slash' : '' }}"></i>
                        </button>
                    </div>
                    @error('password')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center justify-end">
                    <a href="{{ route('password.request') }}"
                        class="text-sm font-medium text-primary hover:text-primary/80 transition-colors">
                        Lupa password?
                    </a>
                </div>

                <button type="submit"
                    class="w-full py-3.5 px-4 bg-primary text-white font-bold rounded-xl shadow-lg shadow-primary/30 hover:shadow-primary/50 transform hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2 group disabled:opacity-50 disabled:cursor-not-allowed"
                    wire:loading.attr="disabled">

                    <span wire:loading wire:target="login">
                        <i class="bi bi-arrow-repeat animate-spin text-xl"></i>
                        Processing...
                    </span>

                    <span wire:loading.remove wire:target="login" class="flex items-center gap-2">
                        <i class="bi bi-box-arrow-in-right text-xl group-hover:translate-x-1 transition-transform"></i>
                        Masuk Sekarang
                    </span>
                </button>

                <p class="text-sm text-center text-gray-600">
                    Belum punya akun?
                    <a href="{{ route('register') }}"
                        class="font-semibold text-primary hover:text-primary/80 transition-colors">Daftar sekarang</a>
                </p>
            </form>
        </div>
    </div>
</div>
