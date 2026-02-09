<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Reward;
use App\Models\Redemption;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class LoyaltyRewards extends Component
{
    public $activeTab = 'catalog';

    // [BARU] Tambahkan method mount untuk menangkap parameter URL
    public function mount()
    {
        // Jika di URL ada ?tab=history, maka otomatis buka tab history
        if (request()->get('tab') === 'history') {
            $this->activeTab = 'history';
        }
    }

    public function render()
    {
        $rewards = Reward::where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('points_required', 'asc')
            ->get();

        $histories = [];
        if (Auth::check()) {
            $histories = Redemption::with('reward')
                ->where('user_id', Auth::id())
                ->latest()
                ->get();
        }

        return view('livewire.loyalty-rewards', [
            'rewards' => $rewards,
            'histories' => $histories
        ])->layout('components.layouts.app');
    }

    public function setTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function redeem($rewardId)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $reward = Reward::find($rewardId);

        // 1. Validasi Keberadaan Hadiah
        if (!$reward || !$reward->is_active || $reward->stock <= 0) {
            $this->dispatch('showAlert', ['message' => 'Maaf, hadiah ini sudah tidak tersedia.', 'type' => 'error']);
            return;
        }

        // 2. Validasi Poin Cukup
        if ($user->points < $reward->points_required) {
            $this->dispatch('showAlert', ['message' => 'Poin Anda tidak mencukupi untuk hadiah ini.', 'type' => 'error']);
            return;
        }

        // 3. Validasi Min. Belanja (Syarat Khusus)
        if ($reward->min_purchase_requirement > 0) {
            if (!$user->hasSpentAtLeast($reward->min_purchase_requirement)) {
                $this->dispatch('showAlert', ['message' => 'Anda belum memenuhi syarat total belanja untuk hadiah eksklusif ini.', 'type' => 'error']);
                return;
            }
        }

        // --- PROSES PENUKARAN ---

        // A. Kurangi Poin User
        $user->decrement('points', $reward->points_required);

        // B. Kurangi Stok Hadiah
        $reward->decrement('stock');

        // C. Buat Record Penukaran
        Redemption::create([
            'user_id' => $user->id,
            'reward_id' => $reward->id,
            'code' => 'RDM-' . strtoupper(Str::random(8)),
            'points_spent' => $reward->points_required,
            'status' => 'pending', // Menunggu validasi admin
        ]);

        $this->dispatch('showAlert', [
            'message' => 'Berhasil! Penukaran poin sedang diproses admin.',
            'type' => 'success'
        ]);
    }
}
