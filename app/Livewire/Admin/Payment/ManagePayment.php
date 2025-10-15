<?php

namespace App\Livewire\Admin\Payment;

use App\Models\Payment;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class ManagePayment extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $methodFilter = '';
    public $perPage = 10;

    public function updateStatus($paymentId, $status)
    {
        $payment = Payment::findOrFail($paymentId);
        $payment->update([
            'payment_status' => $status,
            'payment_date' => $status === 'paid' ? now() : null
        ]);
        
        // Clear cached counts when status changes
        Cache::forget('total_payments');
        Cache::forget('paid_payments');
        Cache::forget('pending_payments');
        Cache::forget('failed_payments');
        
        session()->flash('message', "Payment #{$payment->id} status updated to {$status}.");
    }

    public function deletePayment($paymentId)
    {
        $payment = Payment::findOrFail($paymentId);
        $payment->delete();
        
        // Clear cached counts when payment is deleted
        Cache::forget('total_payments');
        Cache::forget('paid_payments');
        Cache::forget('pending_payments');
        Cache::forget('failed_payments');
        
        session()->flash('message', "Payment #{$paymentId} has been deleted successfully.");
    }

    public function render()
    {
        $query = Payment::with(['order.user'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('razorpay_payment_id', 'like', '%' . $this->search . '%')
                      ->orWhere('razorpay_order_id', 'like', '%' . $this->search . '%')
                      ->orWhereHas('order', function ($q) {
                          $q->where('order_number', 'like', '%' . $this->search . '%');
                      })
                      ->orWhereHas('order.user', function ($q) {
                          $q->where('name', 'like', '%' . $this->search . '%');
                      });
                });
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('payment_status', $this->statusFilter);
            })
            ->when($this->methodFilter, function ($query) {
                $query->where('payment_method', $this->methodFilter);
            })
            ->latest();

        $payments = $query->paginate($this->perPage);

        // Get counts
        $totalPayments = Payment::count();
        $paidPayments = Payment::where('payment_status', 'paid')->count();
        $pendingPayments = Payment::where('payment_status', 'pending')->count();
        $failedPayments = Payment::where('payment_status', 'failed')->count();
        $refundedPayments = Payment::where('payment_status', 'refunded')->count();
        $totalAmount = Payment::where('payment_status', 'paid')->sum('amount');

        return view('livewire.admin.payment.manage-payment', [
            'payments' => $payments,
            'totalPayments' => $totalPayments,
            'paidPayments' => $paidPayments,
            'pendingPayments' => $pendingPayments,
            'failedPayments' => $failedPayments,
            'refundedPayments' => $refundedPayments,
            'totalAmount' => $totalAmount,
        ]);
    }
}