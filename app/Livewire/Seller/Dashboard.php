<?php

namespace App\Livewire\Seller;

use Cache;
use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class Dashboard extends Component
{
    #[Layout('components.layouts.seller')]
    
    public $totalBooks;
    public $totalSoldBooks;
    public $totalEarnings;
    public $pendingOrders;
    public $recentOrders;
    public $topSellingBooks;
    public $outOfStockBooks;
    public $salesChartData;
    
    public function mount()
    {
        $this->loadDashboardData();
    }
    
    public function loadDashboardData()
    {
        // Total Books
        $this->totalBooks = Cache::remember('seller_total_books_' . auth()->id(), 300, function() {
            return Book::where('sold_by', auth()->id())->count();
        });
        
        // Total Sold Books
        $this->totalSoldBooks = Cache::remember('seller_total_sold_books_' . auth()->id(), 300, function() {
            return OrderItem::whereHas('book', function($query) {
                $query->where('sold_by', auth()->id());
            })->sum('quantity');
        });
        
        // Total Earnings
        $this->totalEarnings = Cache::remember('seller_total_earnings_' . auth()->id(), 300, function() {
            return Payment::where('payment_status', 'paid')
                ->whereHas('order.orderItems.book', function($query) {
                    $query->where('sold_by', auth()->id());
            })->sum('amount');
        });

        // Pending Orders
        $this->pendingOrders = Cache::remember('seller_pending_orders_' . auth()->id(), 300, function() {
            return Order::where('status', 'pending')
                ->whereHas('orderItems.book', function($query) {
                    $query->where('sold_by', auth()->id());
                })->count();
        });

        // Recent Orders
        $this->recentOrders = Order::whereHas('orderItems.book', function($query) {
                $query->where('sold_by', auth()->id());
            })
            ->with(['orderItems.book'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Top Selling Books
        $this->topSellingBooks = Book::where('sold_by', auth()->id())
            ->withSum(['orderItems as total_sold' => function($query) {
                $query->select(DB::raw('COALESCE(SUM(quantity), 0)'));
            }], 'quantity')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();
        
        // Out of Stock Books
        $this->outOfStockBooks = Book::where('sold_by', auth()->id())
            ->where('quantity', '<=', 0)
            ->limit(4)
            ->get();
        
        // Sales Chart Data (Last 7 days)
        $this->salesChartData = $this->getSalesChartData();
    }
    
    private function getSalesChartData()
    {
        $salesData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $sales = Payment::where('payment_status', 'paid')
                ->whereDate('created_at', $date)
                ->whereHas('order.orderItems.book', function($query) {
                    $query->where('sold_by', auth()->id());
                })
                ->sum('amount');
            
            $salesData[] = [
                'date' => now()->subDays($i)->format('M j'),
                'sales' => $sales
            ];
        }
        
        return $salesData;
    }
    
    public function render()
    {
        return view('livewire.seller.dashboard');
    }
}