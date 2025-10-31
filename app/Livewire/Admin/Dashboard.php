<?php

namespace App\Livewire\Admin;

use App\Models\Book;
use App\Models\Order;
use App\Models\User;
use Cache;
use Illuminate\Container\Attributes\Cache as AttributesCache;
use Illuminate\Support\Facades\Cache as FacadesCache;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Dashboard extends Component
{
    public $totalOrders;
    public $totalRevenue;
    public $recentOrders;
    public $stockAlerts;
    public $totalCustomers;
    public $averageRevenue;
    public $topSellingBooks;

    #[Layout('components.layouts.admin')]
    public function mount()
    {
        // Total Orders
        $this->totalOrders = Cache::remember('total_orders', 60, fn() => Order::count());
        $this->totalRevenue = Order::sum('total_amount');
        $this->averageRevenue = $this->totalOrders > 0 ? $this->totalRevenue / $this->totalOrders : 0;
        $this->recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();
        $this->stockAlerts = Book::where('quantity', '<=', 5)
            ->orderBy('quantity')
            ->take(3)
            ->get();

        $this->topSellingBooks = Cache::remember('top_selling_books', 60, function () {
            return Book::select(
                'books.*',
                'authors.name as author_name'
            )
                ->join('order_items', 'books.id', '=', 'order_items.book_id')
                ->leftJoin('authors', 'books.author_id', '=', 'authors.id') 
                ->selectRaw('SUM(order_items.quantity) as total_sold')
                ->groupBy('books.id', 'authors.name')
                ->orderByDesc('total_sold')
                ->take(4)
                ->get();
        });
    }

    public function render()
    {
        return view('livewire.admin.dashboard');
    }
}
