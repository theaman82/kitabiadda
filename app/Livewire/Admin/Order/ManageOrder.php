<?php

namespace App\Livewire\Admin\Order;

use App\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class ManageOrder extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $perPage = 10;

    public function updateStatus($orderId, $status)
    {
        $order = Order::findOrFail($orderId);
        $order->update(['status' => $status]);
        
        session()->flash('message', "Order #{$order->order_number} status updated to {$status}.");
    }

    public function deleteOrder($orderId)
    {
        $order = Order::findOrFail($orderId);
        $orderNumber = $order->order_number;
        $order->delete();
        
        session()->flash('message', "Order #{$orderNumber} has been deleted successfully.");
    }

    public function render()
    {
        $query = Order::with(['user', 'address', 'orderItems.book'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('order_number', 'like', '%' . $this->search . '%')
                      ->orWhereHas('user', function ($q) {
                          $q->where('name', 'like', '%' . $this->search . '%');
                      });
                });
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->latest();

        $orders = $query->paginate($this->perPage);

        return view('livewire.admin.order.manage-order', [
            'orders' => $orders,
            'totalOrders' => Order::count(),
            'pendingOrders' => Order::where('status', 'pending')->count(),
            'processingOrders' => Order::where('status', 'processing')->count(),
            'completedOrders' => Order::where('status', 'completed')->count(),
        ]);
    }
}