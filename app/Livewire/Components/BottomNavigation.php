<?php

namespace App\Livewire\Components;

use Livewire\Component;
use App\Models\Store; // Jangan lupa import model Store

class BottomNavigation extends Component
{
    public $activeMenu;
    public $store; // Tambahkan properti ini

    public function mount()
    {
        $this->activeMenu = $this->getActiveMenu();

        // Ambil data toko pertama
        $this->store = Store::first();
    }

    public function getActiveMenu()
    {
        $currentRoute = request()->route()->getName();

        return match($currentRoute) {
            'home' => 'home',
            'store' => 'store',
            'shopping-cart' => 'shopping-cart',
            'orders' => 'orders',
            'about-us' => 'about-us',
            'profile' => 'profile',
            default => 'home'
        };
    }

    public function setActiveMenu($menu)
    {
        $this->activeMenu = $menu;
    }

    public function render()
    {
        return view('livewire.components.bottom-navigation');
    }


}
