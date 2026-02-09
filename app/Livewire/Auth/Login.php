<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth; // Perbaikan 1: Facade Auth yang benar
use App\Models\Store; // Perbaikan 2: Import Model Store

class Login extends Component
{
    public $email = '';
    public $password = '';
    public $showPassword = false;

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required|min:8',
    ];

    protected $messages = [
        'email.required' => 'Email wajib diisi',
        'email.email' => 'Format email tidak valid',
        'password.required' => 'Password wajib diisi',
        'password.min' => 'Password minimal 8 karakter'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function togglePassword()
    {
        $this->showPassword = !$this->showPassword;
    }

    public function login()
    {
        // 1. Validasi
        $this->validate();

        // 2. Proses Login
        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            session()->regenerate();

            $user = Auth::user();

            // Redirect sesuai role
            if ($user->is_admin) {
                return redirect()->intended('/admin');
            }

            return redirect()->intended(route('home'));
        }

        // 3. Jika Gagal
        $this->addError('email', 'Email atau password salah.');
        $this->password = '';
    }

    public function render()
    {
        // Ambil data store pertama
        $store = Store::first();

        return view('livewire.auth.login', [
            'store' => $store // Kirim data store ke view
        ])->layout('components.layouts.app', ['title' => 'Login']);
    }
}
