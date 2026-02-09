<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Store;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;

class Profile extends Component
{
    use WithFileUploads; // 2. Gunakan Trait

    public $name;
    public $email;
    public $whatsapp;

    // Properti Baru
    public $points = 0;
    public $avatar;      // Path avatar lama (string)
    public $newAvatar;   // File avatar baru (temporary uploaded file)

    public function render()
    {
        return view('livewire.profile');
    }

    public function mount()
    {
        $user = auth()->user();
        $this->whatsapp = Store::first()->whatsapp ?? ''; // Safety check pakai ??
        $this->name = $user->name;
        $this->email = $user->email;

        $this->points = $user->points;
        $this->avatar = $user->avatar_url; // Menggunakan accessor dari Model
    }

    // Validasi real-time saat file dipilih
    public function updatedNewAvatar()
    {
        $this->validate([
            'newAvatar' => 'image|max:2048', // Max 2MB
        ]);
    }

    public function saveProfile()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'newAvatar' => 'nullable|image|max:2048',
        ]);

        $user = auth()->user();
        $dataToUpdate = ['name' => $this->name];

        // Logic Upload Gambar
        if ($this->newAvatar) {
            // Hapus avatar lama jika ada (dan bukan avatar default/url luar)
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Simpan yang baru
            $path = $this->newAvatar->store('avatars', 'public');
            $dataToUpdate['avatar'] = $path;
        }

        $user->update($dataToUpdate);

        // Reset input file
        $this->newAvatar = null;

        // Refresh tampilan avatar
        $this->avatar = $user->avatar_url;

        // Kirim notifikasi (SweetAlert jika ada, atau session flash)
        $this->dispatch('showAlert', [
            'message' => 'Profil berhasil diperbarui',
            'type' => 'success'
        ]);
    }

    public function logout()
    {
        auth()->logout();
        return redirect()->route('home');
    }
}
