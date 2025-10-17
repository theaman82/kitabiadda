<?php

namespace App\Livewire\Admin\Order;

use App\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout("components.layouts.admin")]
class ViewOrder extends Component
{
    public $order;
    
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
        return view('livewire.admin.order.view-order', [
            'order' => $this->order
        ]);
    }
}