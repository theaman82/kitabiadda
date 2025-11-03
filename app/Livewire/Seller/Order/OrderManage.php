<?php

namespace App\Livewire\Seller\Order;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Order;
use App\Models\OrderItem;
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
        $order = Order::where('id', $orderId)
            ->whereHas('orderItems.book', function($query) {
                $query->where('sold_by', auth()->id());
            })
            ->firstOrFail();

        $order->update(['status' => $status]);

        // If order is completed, update book quantities
        if ($status === 'completed') {
            foreach ($order->orderItems as $item) {
                if ($item->book && $item->book->sold_by == auth()->id()) {
                    $item->book->decrement('quantity', $item->quantity);
                }
            }
        }

        session()->flash('message', "Order status updated to " . ucfirst($status));
    }

    public function getOrdersQuery()
    {
        return Order::whereHas('orderItems.book', function($query) {
                $query->where('sold_by', auth()->id());
            })
            ->with(['user', 'orderItems.book'])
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
        $baseQuery = Order::whereHas('orderItems.book', function($query) {
            $query->where('sold_by', auth()->id());
        });

        return [
            'total' => $baseQuery->count(),
            'pending' => $baseQuery->where('status', 'pending')->count(),
            'processing' => $baseQuery->where('status', 'processing')->count(),
            'completed' => $baseQuery->where('status', 'completed')->count(),
            'canceled' => $baseQuery->where('status', 'canceled')->count(),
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