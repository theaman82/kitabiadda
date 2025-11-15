<?php

namespace App\Livewire\Seller;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Header extends Component
{
    public $notifications = [];

    public function mount()
    {
        $this->loadNotifications();
    }

    public function loadNotifications()
    {
        $this->notifications = Notification::where('seller_id', Auth::id())
            ->latest()
            ->take(10)
            ->get();
    }

    public function render()
    {
        return view('livewire.seller.header');
    }
}