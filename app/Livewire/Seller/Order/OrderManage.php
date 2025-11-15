<?php

namespace App\Livewire\Seller\Order;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\BookVariant;

#[Layout('components.layouts.seller')]
class OrderManage extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $dateFilter = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => ''],
        'dateFilter' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updatingDateFilter()
    {
        $this->resetPage();
    }

    public function updateOrderStatus($orderId, $status)
    {
        // Get order with items that have book variants belonging to this seller
        $order = Order::where('id', $orderId)
            ->whereHas('orderItems.book.bookVariants', function($query) {
                $query->where('sold_by', auth()->id());
            })
            ->firstOrFail();

        $order->update(['status' => $status]);

        // If order is completed, update book variant quantities
        if ($status === 'completed') {
            foreach ($order->orderItems as $item) {
                if ($item->book) {
                    $bookVariant = BookVariant::where('book_id', $item->book_id)
                        ->where('sold_by', auth()->id())
                        ->first();
                    
                    if ($bookVariant) {
                        $bookVariant->decrement('quantity', $item->quantity);
                    }
                }
            }
        }

        session()->flash('message', "Order status updated to " . ucfirst($status));
    }

    public function getOrdersQuery()
    {
        return Order::whereHas('orderItems.book.bookVariants', function($query) {
                $query->where('sold_by',auth()->id());
            })
            ->with(['user', 'orderItems' => function($query) {
                $query->whereHas('book.bookVariants', function($q) {
                    $q->where('sold_by', auth()->id());
                });
            }, 'orderItems.book.bookVariants' => function($query) {
                $query->where('sold_by', auth()->id());
            }])
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('order_number', 'like', '%' . $this->search . '%')
                      ->orWhereHas('user', function($q) {
                          $q->where('name', 'like', '%' . $this->search . '%')
                            ->orWhere('email', 'like', '%' . $this->search . '%');
                      });
                });
            })
            ->when($this->statusFilter, function($query) {
                $query->where('status', $this->statusFilter);
            })
            ->when($this->dateFilter, function($query) {
                if ($this->dateFilter === 'today') {
                    $query->whereDate('created_at', today());
                } elseif ($this->dateFilter === 'week') {
                    $query->where('created_at', '>=', now()->subWeek());
                } elseif ($this->dateFilter === 'month') {
                    $query->where('created_at', '>=', now()->subMonth());
                }
            })
            ->orderBy('created_at', 'desc');
    }

    public function getOrdersProperty()
    {
        return $this->getOrdersQuery()->paginate(10);
    }

    public function getOrderStatsProperty()
    {
        $baseQuery = Order::whereHas('orderItems.book.bookVariants', function($query) {
            $query->where('sold_by', auth()->id());
        });

        return [
            'total' => $baseQuery->count(),
            'pending' => (clone $baseQuery)->where('status', 'pending')->count(),
            'processing' => (clone $baseQuery)->where('status', 'processing')->count(),
            'completed' => (clone $baseQuery)->where('status', 'completed')->count(),
            'canceled' => (clone $baseQuery)->where('status', 'canceled')->count(),
        ];
    }

    public function render()
    {
        return view('livewire.seller.order.order-manage', [
            'orders' => $this->orders,
            'orderStats' => $this->orderStats
        ]);
    }
}