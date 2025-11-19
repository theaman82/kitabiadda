<?php

namespace App\Livewire\Admin;

use App\Events\StockAlert;
use App\Models\Book;
use App\Models\Notification;
use App\Models\Order;
use App\Models\User;
use Cache;
use Illuminate\Container\Attributes\Cache as AttributesCache;
use Illuminate\Support\Facades\Auth;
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

    public $growthPercentage;

    #[Layout('components.layouts.admin')]
    public function mount()
    {
        // Total Orders
        
        $this->totalOrders = Cache::remember('total_orders', 60, fn() => Order::count());
        $this->totalRevenue = Order::sum('total_amount');
        $this->averageRevenue = $this->totalOrders > 0 ? $this->totalRevenue / $this->totalOrders : 0;
        $lastMonthRevenue = Order::where('created_at', '>=', now()->subDays(30))->sum('total_amount');

        if ($lastMonthRevenue > 0) {
            $this->growthPercentage = (($this->totalRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100;
        } else {
            $this->growthPercentage = 0;
        }
        $this->recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();
        $this->stockAlerts = Book::with(['bookVariants' => function($query) {
    }])->get();

     $test=  $this->topSellingBooks = Cache::remember('top_selling_books', 60, function () {
    return Book::query()
        ->select(
            'books.*',
            \DB::raw('STRING_AGG(authors.name, \', \') AS author_names'),
            \DB::raw('SUM(order_items.quantity) AS total_sold')
        )
        ->join('order_items', 'books.id', '=', 'order_items.book_id')

        // Correct many-to-many join
        ->leftJoin('book_authors', 'books.id', '=', 'book_authors.book_id')
        ->leftJoin('authors', 'book_authors.author_id', '=', 'authors.id')

        ->groupBy('books.id')
        ->orderByDesc('total_sold')
        ->limit(4)
        ->get();
});



    }




    public function restokAlert($bookId)
    {
       $book = Book::with('bookVariants')->find($bookId); // <-- pass book ID

if (!$book) {
    return;
}

// Check each variant stock
foreach ($book->bookVariants as $variant) {

    // If variant quantity is low
    if ($variant->quantity <= 5) {

        $seller = User::find($variant->sold_by);
        
        if ($seller) {

            // Save notification
            Notification::create([
                'book_id' => $book->id,
                'seller_id' => $seller->id,
                'message' => "⚠️ Stock Alert: '{$book->title}' ({$variant->condition}) SKU: {$variant->sku} is below 5!",
            ]);

            // Trigger Pusher Event
            event(new StockAlert($book, $seller));

            $this->dispatch("notify", message: "Notification Sent Successfully");
        }
    }
}

    }


    public function render()
    {
        return view('livewire.admin.dashboard');
    }
}
