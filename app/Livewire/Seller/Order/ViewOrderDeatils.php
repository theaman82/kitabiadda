<?php

namespace App\Livewire\Seller\Order;

use App\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\Component;
#[Layout('components.layouts.seller')]

class ViewOrderDeatils extends Component
{

    
    public $order;
    public $subtotal;
    public $total;

    public function mount($id)
    {
        $this->order = Order::with(['user', 'orderItems.book', 'coupon'])
            ->findOrFail($id);
    }

    public function updateStatus($status)
    {
        $validStatuses = ['pending', 'processing', 'completed', 'canceled'];

        if (in_array($status, $validStatuses)) {
            $this->order->update(['status' => $status]);
            $this->dispatch('notify', message: 'Order status updated successfully!');
        }
    }

    public function render()
    {
        
        $this->subtotal = $this->order->orderItems->sum(
            fn($item) =>
            $item->book_price * $item->quantity
        );

        $this->total = $this->subtotal
            - ($this->order->total_discount ?? 0)
            - ($this->order->coupon_discount ?? 0)
            + ($this->order->shipping_charge ?? 0);
        return view('livewire.seller.order.view-order-deatils', [
            'order'    => $this->order,
            'subtotal' => $this->subtotal,
            'total'    => $this->total,
        ]
    );
    }
}
