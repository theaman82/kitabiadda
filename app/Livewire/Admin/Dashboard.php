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
        $this->stockAlerts = Book::all();

       $this->topSellingBooks = Cache::remember('top_selling_books', 60, function () {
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
        $book = Book::find($bookId);
        if (!$book)
            return;

        $seller = $book->seller; // assuming book has relation `seller()`

        if ($seller) {
            // Save notification in DB
            Notification::create([
                'book_id' => $book->id,
                'seller_id' => $seller->id,
                'message' => "⚠️ Your book '{$book->title}' stock is below 5!",
            ]);

            // Send event through Pusher
            event(new StockAlert($book, $seller));
            $this->dispatch("notify", message: "Notification Sent Sucessfull");
        }
    }


    public function render()
    {
        return view('livewire.admin.dashboard');
    }
}
