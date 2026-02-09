<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable implements FilamentUser, MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
        'avatar', // Baru
        'points'  // Baru
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return (bool) $this->is_admin;
    }

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // Helper untuk mengambil URL Avatar
    public function getAvatarUrlAttribute()
    {
        if ($this->avatar && Storage::disk('public')->exists($this->avatar)) {
            return Storage::url($this->avatar);
        }

        // Fallback ke UI Avatars jika belum upload foto
        $name = urlencode($this->name);
        return "https://ui-avatars.com/api/?name={$name}&color=7F9CF5&background=EBF4FF";
    }

    /**
     * Hitung dan tambahkan poin berdasarkan total belanja.
     * Panggil method ini saat Order status = 'completed' / 'paid'
     */
    public function awardPoints(int $transactionAmount)
    {
        // Ambil setting rate dari Store (default 10.000)
        $store = \App\Models\Store::first();
        $rate = $store->point_exchange_rate ?? 10000;

        // Hitung poin (pembulatan ke bawah)
        // Contoh: Belanja 25.000 / 10.000 = 2 Poin
        $earnedPoints = floor($transactionAmount / $rate);

        if ($earnedPoints > 0) {
            $this->increment('points', $earnedPoints);
        }
    }

    /**
     * Cek apakah User memenuhi syarat total belanja untuk klaim hadiah tertentu
     */
    public function hasSpentAtLeast($amount)
    {
        // Logika sementara return true agar fitur jalan
        // Jika sudah ada relasi order, bisa gunakan:
        // return $this->orders()->where('payment_status', 'paid')->sum('total_price') >= $amount;

        return true;
    }
}
