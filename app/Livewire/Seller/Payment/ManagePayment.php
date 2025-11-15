<?php

namespace App\Livewire\Seller\Payment;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Payment;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

#[Layout('components.layouts.seller')]
class ManagePayment extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $dateFilter = '';
    public $paymentMethodFilter = '';
    public $selectedPayment = null;
    public $showPaymentDetails = false;
    public $stats = [];

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => ''],
        'dateFilter' => ['except' => ''],
        'paymentMethodFilter' => ['except' => ''],
    ];

    public function mount()
    {
        $this->loadStats();
    }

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

    public function updatingPaymentMethodFilter()
    {
        $this->resetPage();
    }

    public function loadStats()
    {
        // FIXED: Use book_variants table for sold_by check
        $baseQuery = Payment::whereHas('order.orderItems.book.bookVariants', function($query) {
            $query->where('sold_by', auth()->id());
        });

        $this->stats = [
            'total_revenue' => (clone $baseQuery)->where('payment_status', 'paid')->sum('amount'),
            'pending_payments' => (clone $baseQuery)->where('payment_status', 'pending')->count(),
            'failed_payments' => (clone $baseQuery)->where('payment_status', 'failed')->count(),
            'refunded_amount' => (clone $baseQuery)->where('payment_status', 'refunded')->sum('amount'),
            'this_month' => (clone $baseQuery)->where('payment_status', 'paid')
                ->whereMonth('payments.created_at', now()->month)
                ->whereYear('payments.created_at', now()->year)
                ->sum('amount'),
            'last_month' => (clone $baseQuery)->where('payment_status', 'paid')
                ->whereMonth('payments.created_at', now()->subMonth()->month)
                ->whereYear('payments.created_at', now()->subMonth()->year)
                ->sum('amount'),
        ];
    }

    public function getPaymentsQuery()
    {
        // FIXED: Use book_variants table for sold_by check
        return Payment::whereHas('order.orderItems.book.bookVariants', function($query) {
                $query->where('sold_by', auth()->id());
            })
            ->with(['order.user', 'order.orderItems.book.bookVariants' => function($query) {
                $query->where('sold_by', auth()->id());
            }])
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('razorpay_payment_id', 'like', '%' . $this->search . '%')
                      ->orWhere('razorpay_order_id', 'like', '%' . $this->search . '%')
                      ->orWhereHas('order', function($q) {
                          $q->where('order_number', 'like', '%' . $this->search . '%');
                      })
                      ->orWhereHas('order.user', function($q) {
                          $q->where('name', 'like', '%' . $this->search . '%')
                            ->orWhere('email', 'like', '%' . $this->search . '%');
                      });
                });
            })
            ->when($this->statusFilter, function($query) {
                $query->where('payment_status', $this->statusFilter);
            })
            ->when($this->paymentMethodFilter, function($query) {
                $query->where('payment_method', $this->paymentMethodFilter);
            })
            ->when($this->dateFilter, function($query) {
                if ($this->dateFilter === 'today') {
                    $query->whereDate('payments.created_at', today());
                } elseif ($this->dateFilter === 'week') {
                    $query->where('payments.created_at', '>=', now()->subWeek());
                } elseif ($this->dateFilter === 'month') {
                    $query->where('payments.created_at', '>=', now()->subMonth());
                } elseif ($this->dateFilter === 'year') {
                    $query->where('payments.created_at', '>=', now()->subYear());
                }
            })
            ->orderBy('payments.created_at', 'desc');
    }

    public function getPaymentsProperty()
    {
        return $this->getPaymentsQuery()->paginate(12);
    }

    public function getPaymentMethodsProperty()
    {
        // FIXED: Use book_variants table for sold_by check
        return Payment::whereHas('order.orderItems.book.bookVariants', function($query) {
                $query->where('sold_by', auth()->id());
            })
            ->select('payment_method', DB::raw('COUNT(*) as count'), DB::raw('SUM(amount) as total'))
            ->where('payment_status', 'paid')
            ->groupBy('payment_method')
            ->get();
    }

    public function render()
    {
        return view('livewire.seller.payment.manage-payment', [
            'payments' => $this->payments,
            'stats' => $this->stats,
            'paymentMethods' => $this->paymentMethods
        ]);
    }
}