<?php

namespace App\Livewire\Seller;

use Auth;
use Cache;
use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Models\Book;
use App\Models\BookVariant;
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
        $sellerId = Auth::id(); // Use authenticated user ID
        
        // Total Books - Count book variants for this seller
        $this->totalBooks = Cache::remember('seller_total_books_' . $sellerId, 300, function() use ($sellerId) {
            return BookVariant::where('sold_by', $sellerId)->count();
        });
        
        // Total Sold Books
        $this->totalSoldBooks = Cache::remember('seller_total_sold_books_' . $sellerId, 300, function() use ($sellerId) {
            return OrderItem::join('books', 'order_items.book_id', '=', 'books.id')
                ->join('book_variants', 'books.id', '=', 'book_variants.book_id')
                ->where('book_variants.sold_by', $sellerId)
                ->sum('order_items.quantity');
        });
        
        // Total Earnings
        $this->totalEarnings = Cache::remember('seller_total_earnings_' . $sellerId, 300, function() use ($sellerId) {
            return OrderItem::join('books', 'order_items.book_id', '=', 'books.id')
                ->join('book_variants', 'books.id', '=', 'book_variants.book_id')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->join('payments', 'orders.id', '=', 'payments.order_id')
                ->where('book_variants.sold_by', $sellerId)
                ->where('payments.payment_status', 'paid')
                ->sum(DB::raw('order_items.quantity * order_items.book_price'));
        });

        // Pending Orders
        $this->pendingOrders = Cache::remember('seller_pending_orders_' . $sellerId, 300, function() use ($sellerId) {
            return Order::whereHas('orderItems.book.bookVariants', function($query) use ($sellerId) {
                    $query->where('sold_by', $sellerId);
                })
                ->where('status', 'pending')
                ->count();
        });

        // Recent Orders
        $this->recentOrders = Order::whereHas('orderItems.book.bookVariants', function($query) use ($sellerId) {
                $query->where('sold_by', $sellerId);
            })
            ->with(['orderItems.book.authors', 'orderItems.book.primaryImage'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Top Selling Books - FIXED: Use custom query to calculate sold quantities
        $this->topSellingBooks = BookVariant::where('sold_by', $sellerId)
            ->with(['book.authors', 'book.primaryImage'])
            ->get()
            ->map(function ($variant) {
                $variant->total_sold = OrderItem::join('books', 'order_items.book_id', '=', 'books.id')
                    ->where('books.id', $variant->book_id)
                    ->sum('order_items.quantity');
                return $variant;
            })
            ->sortByDesc('total_sold')
            ->take(5);
        
        // Out of Stock Books
        $this->outOfStockBooks = BookVariant::where('sold_by', $sellerId)
            ->where('quantity', '<=', 5)
            ->where('status', 'active')
            ->with(['book.authors', 'book.primaryImage'])
            ->limit(4)
            ->get();
        
        // Sales Chart Data
        $this->salesChartData = $this->getSalesChartData($sellerId);
    }
    
    private function getSalesChartData($sellerId)
    {
        $salesData = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $sales = OrderItem::join('books', 'order_items.book_id', '=', 'books.id')
                ->join('book_variants', 'books.id', '=', 'book_variants.book_id')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->join('payments', 'orders.id', '=', 'payments.order_id')
                ->where('book_variants.sold_by', $sellerId)
                ->where('payments.payment_status', 'paid')
                ->whereDate('order_items.created_at', $date)
                ->sum(DB::raw('order_items.quantity * order_items.book_price'));
            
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