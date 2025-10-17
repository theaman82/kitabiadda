<?php

namespace App\Livewire\Admin\Payment;

use App\Models\Payment;
use Livewire\Attributes\Layout;
use Livewire\Component;
#[Layout('components.layouts.admin')]

class ViewPayment extends Component
{
    public $payment;
    
    public function mount($id)
    {
        $this->payment = Payment::with(['order.user', 'order.orderItems'])
                              ->findOrFail($id);
    }

    public function updateStatus($status)
    {
        $validStatuses = ['pending', 'paid', 'failed', 'refunded'];
        
        if (in_array($status, $validStatuses)) {
            $this->payment->update([
                'payment_status' => $status,
                'payment_date' => $status === 'paid' ? now() : $this->payment->payment_date
            ]);
            
            $this->dispatch('notify', message: 'Payment status updated successfully!');
        }
    }

    public function render()
    {
        return view('livewire.admin.payment.view-payment', [
            'payment' => $this->payment
        ]);
    }
}