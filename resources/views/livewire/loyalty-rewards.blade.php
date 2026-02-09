<div class="w-full max-w-[480px] md:max-w-none mx-auto md:mx-0 bg-gray-50 min-h-screen relative pb-24 md:pb-0">

    {{-- PERBAIKAN: Style dipindahkan ke dalam DIV utama agar tidak dianggap multiple root elements --}}
    <style>
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fade-in 0.3s ease-out forwards;
        }
    </style>

    <div class="fixed md:hidden top-0 left-1/2 -translate-x-1/2 w-full max-w-[480px] bg-white z-50 shadow-sm">
        <div class="flex items-center h-16 px-4">
            <button onclick="history.back()" class="p-2 hover:bg-gray-50 rounded-full">
                <i class="bi bi-arrow-left text-xl"></i>
            </button>
            <h1 class="ml-2 text-lg font-semibold">OneSeven Rewards</h1>
        </div>
    </div>

    <div class="pt-20 md:pt-8 md:px-8 lg:px-12 md:py-8">

        <div class="mb-6 relative overflow-hidden bg-gradient-to-r from-gray-900 to-gray-800 rounded-2xl p-6 text-white shadow-xl md:max-w-4xl md:mx-auto">
            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-white/10 rounded-full blur-2xl"></div>
            <div class="relative z-10 flex justify-between items-center">
                <div>
                    <p class="text-gray-400 text-sm mb-1">Poin Saya</p>
                    <h2 class="text-4xl font-bold text-yellow-400">{{ number_format(auth()->user()->points ?? 0) }}</h2>
                </div>
                <div class="text-right">
                    <div class="w-12 h-12 bg-yellow-400/20 rounded-xl flex items-center justify-center text-yellow-400 mb-2 ml-auto">
                        <i class="bi bi-gift-fill text-2xl"></i>
                    </div>
                    <p class="text-xs text-gray-400">Kumpulkan &<br>Tukarkan Poin</p>
                </div>
            </div>
        </div>

        <div class="flex p-1 bg-white rounded-xl shadow-sm mb-6 md:max-w-4xl md:mx-auto border border-gray-100">
            <button wire:click="setTab('catalog')"
                class="flex-1 py-2.5 text-sm font-medium rounded-lg transition-all {{ $activeTab === 'catalog' ? 'bg-primary text-white shadow-md' : 'text-gray-500 hover:text-gray-800' }}">
                <i class="bi bi-grid-fill mr-1"></i> Katalog Hadiah
            </button>
            <button wire:click="setTab('history')"
                class="flex-1 py-2.5 text-sm font-medium rounded-lg transition-all {{ $activeTab === 'history' ? 'bg-primary text-white shadow-md' : 'text-gray-500 hover:text-gray-800' }}">
                <i class="bi bi-clock-history mr-1"></i> Riwayat Penukaran
            </button>
        </div>

        <div class="md:max-w-7xl md:mx-auto">

            @if($activeTab === 'catalog')
                <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6 animate-fade-in">
                    @forelse($rewards as $reward)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col hover:shadow-lg transition-shadow">

                            <div class="relative h-48 bg-gray-100">
                                @if($reward->image)
                                    <img src="{{ asset('storage/' . $reward->image) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                                        <i class="bi bi-image text-4xl"></i>
                                    </div>
                                @endif

                                @if($reward->badge_label)
                                    <span class="absolute top-3 left-3 bg-black/70 backdrop-blur text-white text-[10px] px-2 py-1 rounded font-bold uppercase tracking-wide">
                                        {{ $reward->badge_label }}
                                    </span>
                                @endif
                            </div>

                            <div class="p-5 flex-1 flex flex-col">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="font-bold text-gray-800 line-clamp-1" title="{{ $reward->title }}">
                                        {{ $reward->title }}
                                    </h3>
                                    <div class="flex items-center gap-1 text-yellow-600 font-bold text-sm whitespace-nowrap">
                                        <i class="bi bi-coin"></i> {{ number_format($reward->points_required) }}
                                    </div>
                                </div>

                                <div class="text-xs text-gray-500 line-clamp-2 mb-4 flex-1">
                                    {!! strip_tags($reward->description) !!}
                                </div>

                                <div class="mt-auto">
                                    @php
                                        $userPoints = auth()->user()->points ?? 0;
                                        $percent = $reward->points_required > 0 ? min(100, ($userPoints / $reward->points_required) * 100) : 0;
                                        $canRedeem = $userPoints >= $reward->points_required;
                                    @endphp

                                    <div class="flex justify-between text-[10px] text-gray-500 mb-1">
                                        <span>Progress</span>
                                        <span>{{ round($percent) }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-100 rounded-full h-1.5 mb-4">
                                        <div class="bg-yellow-400 h-1.5 rounded-full transition-all duration-500" style="width: {{ $percent }}%"></div>
                                    </div>

                                    <button
                                        wire:click="redeem({{ $reward->id }})"
                                        wire:loading.attr="disabled"
                                        wire:confirm="Yakin ingin menukarkan {{ $reward->points_required }} poin untuk hadiah ini?"
                                        class="w-full py-2.5 rounded-lg font-bold text-sm transition-colors flex items-center justify-center gap-2
                                        {{ $canRedeem
                                            ? 'bg-primary text-white hover:bg-primary/90 shadow-lg shadow-primary/20'
                                            : 'bg-gray-100 text-gray-400 cursor-not-allowed'
                                        }}"
                                        {{ !$canRedeem ? 'disabled' : '' }}>

                                        <span wire:loading.remove wire:target="redeem({{ $reward->id }})">
                                            {{ $canRedeem ? 'Tukar Sekarang' : 'Poin Kurang' }}
                                        </span>
                                        <span wire:loading wire:target="redeem({{ $reward->id }})">
                                            <i class="bi bi-arrow-repeat animate-spin"></i> Proses...
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-12 text-center">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 text-gray-400">
                                <i class="bi bi-gift text-2xl"></i>
                            </div>
                            <p class="text-gray-500">Belum ada reward yang tersedia saat ini.</p>
                        </div>
                    @endforelse
                </div>
            @endif

            @if($activeTab === 'history')
                <div class="animate-fade-in space-y-4 md:max-w-4xl md:mx-auto">
                    @forelse($histories as $history)
                        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex gap-4 items-start">

                            <div class="w-20 h-20 flex-shrink-0 bg-gray-100 rounded-lg overflow-hidden border border-gray-200">
                                @if($history->reward && $history->reward->image)
                                    <img src="{{ asset('storage/' . $history->reward->image) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-300">
                                        <i class="bi bi-gift text-2xl"></i>
                                    </div>
                                @endif
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <span class="text-[10px] text-gray-400 font-mono">#{{ $history->code }}</span>
                                        <h4 class="font-bold text-gray-800 text-sm md:text-base line-clamp-1">
                                            {{ $history->reward ? $history->reward->title : 'Hadiah Tidak Tersedia' }}
                                        </h4>
                                        <p class="text-xs text-gray-500 mt-1">
                                            {{ $history->created_at->format('d M Y, H:i') }}
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-yellow-600 font-bold text-sm">
                                            -{{ number_format($history->points_spent) }} Poin
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-dashed border-gray-100 pt-3">
                                    @php
                                        $statusConfig = [
                                            'pending' => ['bg' => 'bg-yellow-50', 'text' => 'text-yellow-600', 'label' => 'Menunggu Konfirmasi', 'icon' => 'bi-hourglass-split'],
                                            'approved' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-600', 'label' => 'Disetujui', 'icon' => 'bi-check-circle'],
                                            'shipped' => ['bg' => 'bg-green-50', 'text' => 'text-green-600', 'label' => 'Dikirim / Selesai', 'icon' => 'bi-box-seam'],
                                            'rejected' => ['bg' => 'bg-red-50', 'text' => 'text-red-600', 'label' => 'Ditolak', 'icon' => 'bi-x-circle'],
                                        ];
                                        $config = $statusConfig[$history->status] ?? $statusConfig['pending'];
                                    @endphp

                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide flex items-center gap-1 {{ $config['bg'] }} {{ $config['text'] }}">
                                        <i class="bi {{ $config['icon'] }}"></i> {{ $config['label'] }}
                                    </span>

                                    @if($history->admin_note)
                                        <div class="text-xs text-gray-600 bg-gray-50 px-2 py-1 rounded border border-gray-200 max-w-full truncate">
                                            <i class="bi bi-info-circle mr-1"></i> {{ $history->admin_note }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-12 bg-white rounded-xl border border-dashed border-gray-200">
                            <div class="w-14 h-14 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-3 text-gray-400">
                                <i class="bi bi-clock-history text-2xl"></i>
                            </div>
                            <h3 class="text-sm font-bold text-gray-800">Belum Ada Riwayat</h3>
                            <p class="text-xs text-gray-500 mt-1">Anda belum pernah menukarkan poin.</p>
                        </div>
                    @endforelse
                </div>
            @endif

        </div>
    </div>
</div>
