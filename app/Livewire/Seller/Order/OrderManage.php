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
{ use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $dateFilter = '';
    public $perPage = 10;

    public function getOrderStatsProperty()
    {
        $sellerId = auth()->id();
        
        // Get seller's order items through book variants
        $sellerOrderItems = OrderItem::whereHas('book.bookVariants', function($query) use ($sellerId) {
            $query->where('sold_by', $sellerId);
        })
        ->whereHas('order')
        ->get();

        return [
            'total' => $sellerOrderItems->groupBy('order_id')->count(),
            'pending' => $sellerOrderItems->where('order.status', 'pending')->groupBy('order_id')->count(),
            'processing' => $sellerOrderItems->where('order.status', 'processing')->groupBy('order_id')->count(),
            'completed' => $sellerOrderItems->where('order.status', 'completed')->groupBy('order_id')->count(),
            'canceled' => $sellerOrderItems->where('order.status', 'canceled')->groupBy('order_id')->count(),
        ];
    }

    public function updateOrderStatus($orderId, $status)
    {
        // Only update if the seller has items in this order
        $sellerId = auth()->id();
        
        $hasSellerItems = OrderItem::where('order_id', $orderId)
            ->whereHas('book.bookVariants', function($query) use ($sellerId) {
                $query->where('sold_by', $sellerId);
            })
            ->exists();

        if (!$hasSellerItems) {
            session()->flash('error', 'You are not authorized to update this order.');
            return;
        }

        $order = Order::findOrFail($orderId);
        $order->update(['status' => $status]);
        
        session()->flash('message', "Order #{$order->order_number} status updated to " . ucfirst($status) . ".");
    }

    public function render()
    {
        $sellerId = auth()->id();

        // Get orders that have items sold by this seller
        $orders = Order::with(['user', 'orderItems.book.bookVariants'])
            ->whereHas('orderItems.book.bookVariants', function($query) use ($sellerId) {
                $query->where('sold_by', $sellerId);
            })
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('order_number', 'like', '%' . $this->search . '%')
                      ->orWhereHas('user', function ($q) {
                          $q->where('name', 'like', '%' . $this->search . '%')
                            ->orWhere('email', 'like', '%' . $this->search . '%');
                      });
                });
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->when($this->dateFilter, function ($query) {
                match ($this->dateFilter) {
                    'today' => $query->whereDate('created_at', today()),
                    'week' => $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]),
                    'month' => $query->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()]),
                    default => $query
                };
            })
            ->orderBy('created_at', 'desc')
            ->paginate($this->perPage);

        return view('livewire.seller.order.order-manage', [
            'orders' => $orders,
            'orderStats' => $this->orderStats,
        ]);
    }
}