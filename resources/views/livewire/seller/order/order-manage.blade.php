<div class="min-h-screen bg-gray-50 p-6">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Order Management</h1>
                <p class="text-gray-600">Manage and track all your customer orders</p>
            </div>
        </div>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-5 md:grid-cols-5 gap-4 mb-8">
        <div class="bg-white rounded-lg p-4 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Orders</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $orderStats['total'] }}</h3>
                </div>
                <div class="p-2 bg-blue-50 rounded-lg">
                    <i class="fas fa-shopping-bag text-blue-500"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg p-4 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Pending</p>
                    <h3 class="text-2xl font-bold text-yellow-600">{{ $orderStats['pending'] }}</h3>
                </div>
                <div class="p-2 bg-yellow-50 rounded-lg">
                    <i class="fas fa-clock text-yellow-500"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg p-4 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Processing</p>
                    <h3 class="text-2xl font-bold text-blue-600">{{ $orderStats['processing'] }}</h3>
                </div>
                <div class="p-2 bg-blue-50 rounded-lg">
                    <i class="fas fa-cog text-blue-500"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg p-4 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Completed</p>
                    <h3 class="text-2xl font-bold text-green-600">{{ $orderStats['completed'] }}</h3>
                </div>
                <div class="p-2 bg-green-50 rounded-lg">
                    <i class="fas fa-check-circle text-green-500"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg p-4 border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Canceled</p>
                    <h3 class="text-2xl font-bold text-red-600">{{ $orderStats['canceled'] }}</h3>
                </div>
                <div class="p-2 bg-red-50 rounded-lg">
                    <i class="fas fa-times-circle text-red-500"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="bg-white rounded-lg border border-gray-100 shadow-sm p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="md:col-span-2">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <input 
                        type="text" 
                        wire:model.live="search"
                        class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Search by order number or customer..."
                    >
                </div>
            </div>
            
            <div>
                <select wire:model.live="statusFilter" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="completed">Completed</option>
                    <option value="canceled">Canceled</option>
                </select>
            </div>
            
            <div>
                <select wire:model.live="dateFilter" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Time</option>
                    <option value="today">Today</option>
                    <option value="week">This Week</option>
                    <option value="month">This Month</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session()->has('message'))
    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg flex items-center">
        <i class="fas fa-check-circle mr-2"></i>
        {{ session('message') }}
    </div>
    @endif

    @if(session()->has('error'))
    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded-lg flex items-center">
        <i class="fas fa-exclamation-circle mr-2"></i>
        {{ session('error') }}
    </div>
    @endif

    <!-- Orders Table -->
    <div class="bg-white rounded-lg border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Items</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($orders as $order)
                    @php
                        // Calculate seller-specific totals for this order
                        $sellerItems = $order->orderItems->filter(function($item) {
                            return $item->bookVariant && $item->bookVariant->sold_by == auth()->id();
                        });
                        
                        $sellerItemsCount = $sellerItems->count();
                        $sellerTotalAmount = $sellerItems->sum('subtotal');
                    @endphp
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $order->order_number }}</div>
                            <div class="text-xs text-gray-500">#{{ $order->id }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $order->user->name }}</div>
                            <div class="text-sm text-gray-500">{{ $order->user->email }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">
                                {{ $sellerItemsCount }} item(s)
                            </div>
                            <div class="text-xs text-gray-500">
                                {{ $order->orderItems->count() }} total items in order
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">
                                ${{ number_format($sellerTotalAmount, 2) }}
                            </div>
                            <div class="text-xs text-gray-500">
                                ${{ number_format($order->total_amount, 2) }} total order
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'processing' => 'bg-blue-100 text-blue-800',
                                    'completed' => 'bg-green-100 text-green-800',
                                    'canceled' => 'bg-red-100 text-red-800'
                                ];
                            @endphp
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $statusColors[$order->status] }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $order->created_at->format('M j, Y g:i A') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <!-- Status Dropdown -->
                            <div class="relative inline-block" x-data="{ open: false }">
                                <button 
                                    @click="open = !open"
                                    class="text-green-600 hover:text-green-900 px-3 py-1 border border-green-300 rounded-lg hover:bg-green-50 transition-colors text-sm"
                                >
                                    <i class="fas fa-edit mr-1"></i>
                                    Status
                                </button>
                                <div 
                                    x-show="open" 
                                    @click.away="open = false"
                                    class="absolute right-0 mt-1 w-40 bg-white border border-gray-200 rounded-lg shadow-lg z-10"
                                >
                                    <div class="py-1">
                                        <button 
                                            wire:click="updateOrderStatus({{ $order->id }}, 'pending')"
                                            class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center"
                                        >
                                            <span class="w-2 h-2 bg-yellow-500 rounded-full mr-2"></span>
                                            Pending
                                        </button>
                                        <button 
                                            wire:click="updateOrderStatus({{ $order->id }}, 'processing')"
                                            class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center"
                                        >
                                            <span class="w-2 h-2 bg-blue-500 rounded-full mr-2"></span>
                                            Processing
                                        </button>
                                        <button 
                                            wire:click="updateOrderStatus({{ $order->id }}, 'completed')"
                                            class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 flex items-center"
                                        >
                                            <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                                            Completed
                                        </button>
                                        <button 
                                            wire:click="updateOrderStatus({{ $order->id }}, 'canceled')"
                                            class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100 flex items-center"
                                        >
                                            <span class="w-2 h-2 bg-red-500 rounded-full mr-2"></span>
                                            Cancel
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- View Button -->
                            <a wire:navigate href="{{ route('seller.view.order', $order->id) }}" 
                               class="inline-block text-blue-600 hover:text-blue-900 px-3 py-1 border border-blue-300 rounded-lg hover:bg-blue-50 transition-colors text-sm">
                                <i class="fas fa-eye mr-1"></i>
                                View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-3xl mb-2 text-gray-300"></i>
                            <p>No orders found</p>
                            @if($search || $statusFilter || $dateFilter)
                                <p class="text-sm mt-1">Try adjusting your filters</p>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($orders->hasPages())
        <div class="bg-white px-6 py-3 border-t border-gray-200">
            {{ $orders->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Alpine.js for dropdown functionality -->
<script src="//unpkg.com/alpinejs" defer></script>