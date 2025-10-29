<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Dashboard extends Component
{
    public $totalOrders;
    public $totalRevenue;
    public $revenueIncrease;
    public $recentOrders; 
    public $stockAlerts;

    #[Layout('components.layouts.admin')]
    public function mount()
    {
        $this->totalOrders = Order::count();

        $this->totalRevenue = Order::sum('total_amount');

        $this->revenueIncrease = $this->calculateRevenueIncrease();

        
        $this->recentOrders = Order::with('user') 
            ->latest()
            ->take(5)
            ->get();
            $this->stockAlerts =::where('stock', '<=', 5)   // low-stock threshold
            ->orderBy('stock')
            ->take(10)               // optional – limit to 10 alerts
            ->get();
    }

    private function calculateRevenueIncrease()
    {
        $currentPeriodStart = now()->startOfMonth();
        $previousPeriodStart = now()->subMonth()->startOfMonth();
        $previousPeriodEnd = now()->subMonth()->endOfMonth();

        $currentRevenue = Order::where('created_at', '>=', $currentPeriodStart)
            ->sum('total_amount');

        $previousRevenue = Order::whereBetween('created_at', [$previousPeriodStart, $previousPeriodEnd])
            ->sum('total_amount');

        if ($previousRevenue > 0) {
            return round((($currentRevenue - $previousRevenue) / $previousRevenue) * 100, 2);
        }

        return 0;
    }

    public function render()
    {
        return view('livewire.admin.dashboard');
    }
}