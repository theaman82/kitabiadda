<?php

namespace App\Livewire\Seller\Order;

use App\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\Component;
#[Layout('components.layouts.seller')]

class ViewOrderDeatils extends Component
{  public $order;
    public $subtotal;
    public $total;
    public $sellerItems;

    public function mount($id)
    {
        $sellerId = auth()->id();
        
        // Load order with seller-specific items
        $this->order = Order::with([
            'user', 
            'coupon',
            'orderItems.book.bookVariants' => function($query) use ($sellerId) {
                $query->where('sold_by', $sellerId);
            }
        ])->findOrFail($id);

        // Filter order items to only show seller's items
        $this->sellerItems = $this->order->orderItems->filter(function($item) use ($sellerId) {
            return $item->book && $item->book->bookVariants->contains('sold_by', $sellerId);
        });

        // Calculate seller-specific totals
        $this->calculateTotals();
    }

    public function updateStatus($status)
    {
        $sellerId = auth()->id();
        
        // Check if seller has items in this order
        $hasSellerItems = OrderItem::where('order_id', $this->order->id)
            ->whereHas('book.bookVariants', function($query) use ($sellerId) {
                $query->where('sold_by', $sellerId);
            })
            ->exists();

        if (!$hasSellerItems) {
            $this->dispatch('notify', message: 'You are not authorized to update this order.', type: 'error');
            return;
        }

        $validStatuses = ['pending', 'processing', 'completed', 'canceled'];

        if (in_array($status, $validStatuses)) {
            $this->order->update(['status' => $status]);
            $this->dispatch('notify', message: 'Order status updated successfully!');
        }
    }

    private function calculateTotals()
    {
        // Calculate seller-specific subtotal
        $this->subtotal = $this->sellerItems->sum(function($item) {
            return $item->book_price * $item->quantity;
        });

        // Calculate seller-specific total
        // Note: Discounts and shipping are applied proportionally or based on your business logic
        $totalItemsInOrder = $this->order->orderItems->sum('quantity');
        $sellerItemsCount = $this->sellerItems->sum('quantity');
        
        if ($totalItemsInOrder > 0) {
            $sellerRatio = $sellerItemsCount / $totalItemsInOrder;
            
            // Apply proportional discount and shipping
            $proportionalDiscount = ($this->order->total_discount ?? 0) * $sellerRatio;
            $proportionalCouponDiscount = ($this->order->coupon_discount ?? 0) * $sellerRatio;
            $proportionalShipping = ($this->order->shipping_charge ?? 0) * $sellerRatio;
            
            $this->total = $this->subtotal - $proportionalDiscount - $proportionalCouponDiscount + $proportionalShipping;
        } else {
            $this->total = $this->subtotal;
        }
    }

    public function render()
    {
        return view('livewire.seller.order.view-order-deatils', [
            'order' => $this->order,
            'sellerItems' => $this->sellerItems,
            'subtotal' => $this->subtotal,
            'total' => $this->total,
        ]);
    }
}
