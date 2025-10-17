<div class="p-6 bg-gray-50 min-h-screen">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl text-gray-800">Payment Management</h1>
                <p class="text-gray-600 mt-1">Monitor and manage payment transactions</p>
            </div>
            <div class="flex gap-2">
                <button class="px-4 py-2 border border-gray-300 text-gray-700 rounded transition-colors hover:bg-gray-50">
                    Export
                </button>
                <button wire:click="$refresh" class="px-4 py-2 bg-blue-600 text-white rounded transition-colors hover:bg-blue-700">
                    Refresh
                </button>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <!-- Total Revenue -->
        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-gray-600 text-sm">Total Revenue</p>
            <p class="text-2xl text-gray-800 mt-1">₹{{ number_format($totalAmount, 2) }}</p>
            <p class="text-gray-500 text-xs mt-1">From successful payments</p>
        </div>

        <!-- Total Payments -->
        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-gray-600 text-sm">Total Payments</p>
            <p class="text-2xl text-gray-800 mt-1">{{ $totalPayments }}</p>
            <p class="text-gray-500 text-xs mt-1">All transactions</p>
        </div>

        <!-- Paid Payments -->
        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-gray-600 text-sm">Successful</p>
            <p class="text-2xl text-gray-800 mt-1">{{ $paidPayments }}</p>
            <p class="text-gray-500 text-xs mt-1">Paid transactions</p>
        </div>

        <!-- Pending Payments -->
        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-gray-600 text-sm">Pending</p>
            <p class="text-2xl text-gray-800 mt-1">{{ $pendingPayments }}</p>
            <p class="text-gray-500 text-xs mt-1">Awaiting payment</p>
        </div>
    </div>

    <!-- Filters and Table -->
    <div class="bg-white border border-gray-300 rounded">
        <!-- Filters -->
        <div class="p-4 border-b border-gray-300">
            <div class="flex flex-col lg:flex-row lg:items-center gap-4">
                <div class="flex-1">
                    <input type="text" 
                           wire:model.live.debounce.300ms="search" 
                           placeholder="Search payments..."
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                </div>
                
                <div class="flex flex-col sm:flex-row gap-2">
                    <select wire:model.live="statusFilter" class="px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="paid">Paid</option>
                        <option value="failed">Failed</option>
                        <option value="refunded">Refunded</option>
                    </select>

                    <select wire:model.live="methodFilter" class="px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <option value="">All Methods</option>
                        <option value="card">Card</option>
                        <option value="upi">UPI</option>
                        <option value="netbanking">Net Banking</option>
                        <option value="wallet">Wallet</option>
                        <option value="cod">Cash on Delivery</option>
                    </select>

                    <select wire:model.live="perPage" class="px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <option value="10">10 per page</option>
                        <option value="25">25 per page</option>
                        <option value="50">50 per page</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Payment Details</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Order & Customer</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Amount</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Method</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Status</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Date</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($querys as $payment)
                        <tr class="border-b border-gray-300 hover:bg-gray-50">
                            <!-- Payment Details -->
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-800">#{{ $payment->id }}</div>
                                <div class="text-xs text-gray-500 mt-1">
                                    @if($payment->razorpay_payment_id)
                                        {{ substr($payment->razorpay_payment_id, 0, 8) }}...
                                    @else
                                        No Gateway ID
                                    @endif
                                </div>
                            </td>

                            <!-- Order & Customer -->
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-800">
                                    {{ $payment->order->order_number ?? 'N/A' }}
                                </div>
                                <div class="text-xs text-gray-500 mt-1">
                                    {{ $payment->order->user->name ?? 'Unknown Customer' }}
                                </div>
                            </td>

                            <!-- Amount -->
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-800">
                                    ₹{{ number_format($payment->amount, 2) }}
                                </div>
                                <div class="text-xs text-gray-500 uppercase">
                                    {{ $payment->currency }}
                                </div>
                            </td>

                            <!-- Payment Method -->
                            <td class="px-4 py-3">
                                <span class="inline-block px-2 py-1 text-xs text-gray-700 bg-gray-100 rounded border border-gray-300 capitalize">
                                    {{ $payment->payment_method }}
                                </span>
                            </td>

                            <!-- Status -->
                            <td class="px-4 py-3">
                                @php
                                    $statusColors = [
                                        'paid' => 'bg-green-100 text-green-800 border-green-300',
                                        'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
                                        'failed' => 'bg-red-100 text-red-800 border-red-300',
                                        'refunded' => 'bg-purple-100 text-purple-800 border-purple-300'
                                    ];
                                    $color = $statusColors[$payment->payment_status] ?? $statusColors['pending'];
                                @endphp
                                <span class="inline-block px-2 py-1 text-xs rounded border {{ $color }} capitalize">
                                    {{ $payment->payment_status }}
                                </span>
                            </td>

                            <!-- Date -->
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-800">
                                    {{ $payment->created_at->format('M j, Y') }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $payment->created_at->format('h:i A') }}
                                </div>
                            </td>

                            <!-- Actions -->
                            <td class="px-4 py-3">
                                <div class="flex gap-1">
                                    <!-- View -->
                                    <a wire:navigate href="{{ route('view-payments', $payment->id) }}" 
                                       class="px-2 py-1 text-xs text-blue-600 bg-blue-50 rounded border border-blue-200 hover:bg-blue-100 transition-colors">
                                        View
                                    </a>

                                    <!-- Status Dropdown -->
                                    <div class="relative" x-data="{ open: false }">
                                        <button @click="open = !open"
                                                class="px-2 py-1 text-xs text-gray-600 bg-gray-50 rounded border border-gray-300 hover:bg-gray-100 transition-colors">
                                            Status
                                        </button>
                                        
                                        <div x-show="open" 
                                             @click.away="open = false"
                                             class="absolute right-0 mt-1 w-32 bg-white rounded border border-gray-300 shadow z-10 py-1">
                                            <button wire:click="updateStatus({{ $payment->id }}, 'pending')"
                                                    class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 w-full text-left">
                                                Pending
                                            </button>
                                            <button wire:click="updateStatus({{ $payment->id }}, 'paid')"
                                                    class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 w-full text-left">
                                                Paid
                                            </button>
                                            <button wire:click="updateStatus({{ $payment->id }}, 'failed')"
                                                    class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 w-full text-left">
                                                Failed
                                            </button>
                                            <button wire:click="updateStatus({{ $payment->id }}, 'refunded')"
                                                    class="block px-3 py-2 text-sm text-purple-600 hover:bg-gray-50 w-full text-left">
                                                Refunded
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center">
                                <div class="text-gray-500">
                                    <div class="text-lg mb-2">No payments found</div>
                                    <p class="text-sm">No payment transactions match your current filters.</p>
                                    <button wire:click="$set('search', '')" class="text-blue-600 hover:text-blue-700 mt-2">
                                        Clear filters
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-4 py-3 bg-gray-50 border-t border-gray-300">
            {{ $querys->links() }}
        </div>
    </div>

    <!-- Additional Stats -->
    <div class="bg-white border border-gray-300 rounded p-4 mt-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
            <div>
                <p class="text-sm text-gray-600">Failed Payments</p>
                <p class="text-lg text-gray-800">{{ $failedPayments ?? 0 }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Refunded</p>
                <p class="text-lg text-gray-800">{{ $refundedPayments ?? 0 }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Success Rate</p>
                <p class="text-lg text-green-600">
                    {{ $totalPayments > 0 ? round(($paidPayments / $totalPayments) * 100, 1) : 0 }}%
                </p>
            </div>
            <div>
                <p class="text-sm text-gray-600">Avg. Transaction</p>
                <p class="text-lg text-gray-800">
                    ₹{{ $totalPayments > 0 ? number_format($totalAmount / $totalPayments, 2) : 0 }}
                </p>
            </div>
        </div>
    </div>

    <!-- Success Message -->
    @if(session()->has('message'))
        <div x-data="{ show: true }" 
             x-show="show" 
             x-transition
             x-init="setTimeout(() => show = false, 4000)"
             class="fixed bottom-4 right-4 bg-green-500 text-white px-4 py-2 rounded border border-green-600">
            {{ session('message') }}
        </div>
    @endif
</div>