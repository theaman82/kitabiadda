<?php

namespace App\Livewire\Admin\Invoice;

use App\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.admin')]



class OrderInvoice extends Component
{
    public $order;
    public $subtotal;
    public $total;
    public function mount($id){
         $this->order = Order::with(['user', 'orderItems.book'])->findOrFail($id);
    }
    public function render()
    {
         $this->subtotal = $this->order->orderItems->sum(
            fn($item) => $item->book_price * $item->quantity
        );

        $this->total = $this->subtotal
            - ($this->order->total_discount ?? 0)
            - ($this->order->coupon_discount ?? 0)
            + ($this->order->shipping_charge ?? 0);
                return view('livewire.admin.invoice.order-invoice', [
            'order' => $this->order,
            'subtotal' => $this->subtotal,
            'total' => $this->total,
        ]);

    }
}
