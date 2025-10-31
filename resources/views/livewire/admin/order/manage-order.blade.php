<div class="p-6">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl text-gray-800">Manage Orders</h1>
        <p class="text-gray-600">View and manage all customer orders</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-sm text-gray-600">Total Orders</p>
            <p class="text-2xl text-gray-800 mt-1">{{ $totalOrders }}</p>
        </div>

        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-sm text-gray-600">Pending</p>
            <p class="text-2xl text-gray-800 mt-1">{{ $pendingOrders }}</p>
        </div>

        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-sm text-gray-600">Processing</p>
            <p class="text-2xl text-gray-800 mt-1">{{ $processingOrders }}</p>
        </div>

        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-sm text-gray-600">Completed</p>
            <p class="text-2xl text-gray-800 mt-1">{{ $completedOrders }}</p>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="bg-white border border-gray-300 rounded mb-6">
        <div class="p-4 border-b border-gray-300">
            <div class="flex flex-col md:flex-row gap-4">
                <!-- Search -->
                <div class="flex-1">
                    <input type="text" 
                           wire:model.live="search" 
                           placeholder="Search by order number or customer..."
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                </div>

                <!-- Status Filter -->
                <select wire:model.live="statusFilter" class="px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="completed">Completed</option>
                    <option value="canceled">Canceled</option>
                </select>

                <!-- Per Page -->
                <select wire:model.live="perPage" class="px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    <option value="10">10 per page</option>
                    <option value="25">25 per page</option>
                    <option value="50">50 per page</option>
                    <option value="100">100 per page</option>
                </select>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Order #</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Customer</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Amount</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Status</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Date</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr class="border-b border-gray-300 hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-800">{{ $order->order_number }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-800">{{ $order->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $order->user->email }}</div>
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    // Calculate subtotal from all order items (price × quantity)
                                    $subtotal = $order->orderItems->sum(function ($item) {
                                        return $item->book_price * $item->quantity;
                                    });
                                @endphp

                                <div class="text-sm text-gray-800">₹{{ number_format($subtotal, 2) }}</div>
                                @if($order->total_discount)
                                    <div class="text-xs text-green-600">-₹{{ number_format($order->total_discount, 2) }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $statusColors = [
                                        'completed' => 'bg-green-100 text-green-800 border-green-300',
                                        'processing' => 'bg-blue-100 text-blue-800 border-blue-300',
                                        'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
                                        'canceled' => 'bg-red-100 text-red-800 border-red-300'
                                    ];
                                    $color = $statusColors[$order->status] ?? $statusColors['pending'];
                                @endphp
                                <span class="inline-block px-2 py-1 text-xs rounded border {{ $color }} capitalize">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-800">
                                    {{ $order->created_at->format('M d, Y') }}
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <!-- View Button -->
                                    <a wire:navigate href="{{ route('view-order', $order->id) }}"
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
                                             class="absolute right-0 mt-1 w-40 bg-white rounded border border-gray-300 shadow z-10 py-1">
                                            <button wire:click="updateStatus({{ $order->id }}, 'pending')"
                                                    class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 w-full text-left">
                                                Mark as Pending
                                            </button>
                                            <button wire:click="updateStatus({{ $order->id }}, 'processing')"
                                                    class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 w-full text-left">
                                                Mark as Processing
                                            </button>
                                            <button wire:click="updateStatus({{ $order->id }}, 'completed')"
                                                    class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 w-full text-left">
                                                Mark as Completed
                                            </button>
                                            <button wire:click="updateStatus({{ $order->id }}, 'canceled')"
                                                    class="block px-3 py-2 text-sm text-red-600 hover:bg-gray-50 w-full text-left">
                                                Cancel Order
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Delete Button -->
                                    <button onclick="confirm('Are you sure you want to delete this order?') || event.stopImmediatePropagation()"
                                            wire:click="deleteOrder({{ $order->id }})"
                                            class="px-2 py-1 text-xs text-red-600 bg-red-50 rounded border border-red-200 hover:bg-red-100 transition-colors">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-4 text-center text-sm text-gray-500">
                                No orders found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-4 py-3 bg-gray-50 border-t border-gray-300">
            {{ $orders->links() }}
        </div>
    </div>

    <!-- Flash Message -->
    @if(session()->has('message'))
        <div x-data="{ show: true }" 
             x-show="show" 
             x-transition
             x-init="setTimeout(() => show = false, 3000)"
             class="fixed bottom-4 right-4 bg-green-500 text-white px-4 py-2 rounded border border-green-600">
            {{ session('message') }}
        </div>
    @endif
</div>