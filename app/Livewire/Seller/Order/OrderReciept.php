<?php

namespace App\Livewire\Seller\Order;

use App\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\Component;
// #[Layout('components.layouts.seller')]

class OrderReciept extends Component
{public $order;
    public $sellerItems;
    public $sellerSubtotal;
    public $sellerTotal;
    public $sellerId;
    public $orderId;
    public $error = null;

    public function mount($orderId)
    {
        $this->orderId = $orderId;
        $this->sellerId = auth()->id();
        
        try {
            // Load order with seller-specific items
            $this->order = Order::with([
                'user',
                'coupon',
                'orderItems.book.authors',
                'orderItems.book.images',
                'orderItems.book.bookVariants' => function($query) {
                    $query->where('sold_by', $this->sellerId);
                }
            ])->find($orderId);

            // Check if order exists
            if (!$this->order) {
                $this->error = "Order #{$orderId} not found.";
                return;
            }

            // Check if order has orderItems
            if (!$this->order->orderItems) {
                $this->error = "No order items found for this order.";
                return;
            }

            // Filter to only show seller's items
            $this->sellerItems = $this->order->orderItems->filter(function($item) {
                if (!$item->book) {
                    return false;
                }
                
                // Check if book has variants and if any belong to this seller
                return $item->book->bookVariants && 
                       $item->book->bookVariants->contains('sold_by', $this->sellerId);
            });

            // Check if seller has any items in this order
            if ($this->sellerItems->count() === 0) {
                $this->error = "You don't have any items in this order.";
                return;
            }

            $this->calculateSellerTotals();

        } catch (\Exception $e) {
            $this->error = "Error loading order: " . $e->getMessage();
        }
    }

    private function calculateSellerTotals()
    {
        // Calculate seller-specific subtotal
        $this->sellerSubtotal = $this->sellerItems->sum(function($item) {
            return $item->subtotal ?? ($item->book_price * $item->quantity);
        });

        // Calculate proportional totals
        $totalItemsInOrder = $this->order->orderItems->sum('quantity');
        $sellerItemsCount = $this->sellerItems->sum('quantity');
        
        if ($totalItemsInOrder > 0) {
            $sellerRatio = $sellerItemsCount / $totalItemsInOrder;
            
            $proportionalDiscount = ($this->order->total_discount ?? 0) * $sellerRatio;
            $proportionalCouponDiscount = ($this->order->coupon_discount ?? 0) * $sellerRatio;
            $proportionalShipping = ($this->order->shipping_charge ?? 0) * $sellerRatio;
            
            $this->sellerTotal = $this->sellerSubtotal - $proportionalDiscount - $proportionalCouponDiscount + $proportionalShipping;
        } else {
            $this->sellerTotal = $this->sellerSubtotal;
        }
    }

    public function printReceipt()
    {
        $this->dispatch('print-receipt');
    }

  
    public function render()
    {
        return view('livewire.seller.order.order-reciept');
    }
}
