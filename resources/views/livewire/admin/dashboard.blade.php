<div class="min-h-screen">
    <div class="flex">
        <div class="flex-1  md:p-6 lg:p-8">

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="p-5 rounded-xl bg-light shadow-sm border border-accent hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start mb-3">
                        <p class="text-gray font-medium">Customers</p>
                        <div class="w-10 h-10 rounded-full bg-accent/20 flex items-center justify-center">
                            <i class="fas fa-users text-primary"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-semibold text-primary">10</p>
                </div>

                <!-- Orders -->
                <div class="p-5 rounded-xl bg-light shadow-sm border border-accent hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <p class="text-gray font-medium">Orders</p>
                        <div class="w-10 h-10 rounded-full bg-accent/20 flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-primary"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-semibold text-primary">{{ $totalOrders }}</p>
                </div>

                <!-- Revenue -->
                <div class="p-5 rounded-xl bg-light shadow-sm border border-accent hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start mb-3">
                        <p class="text-gray font-medium">Revenue</p>
                        <div class="w-10 h-10 rounded-full bg-accent/20 flex items-center justify-center">
                            <i class="fas fa-dollar-sign text-primary"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-semibold text-primary">
                        ₹{{ number_format($totalRevenue, 0, '.', ',') }}
                    </p>
                </div>
            </div>


            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                <!-- Left Column - Recent Orders & Top Books -->
                <div class="xl:col-span-2 space-y-6">
                    <!-- Recent Orders -->
                    <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-xl font-semibold text-gray-900">Recent Orders</h2>
                            <a href="{{ route('manage-orders') }}" wire:navigate
                                class="bg-primary hover:bg-secondary text-white px-4 py-2 rounded-lg transition-colors font-medium">
                                View All
                            </a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[600px]">
                                <thead>
                                    <tr class="text-left text-gray-600 border-b border-gray-200">
                                        <th class="pb-3 font-medium">Order ID</th>
                                        <th class="pb-3 font-medium">Customer</th>
                                        <th class="pb-3 font-medium">Date</th>
                                        <th class="pb-3 font-medium">Amount</th>
                                        <th class="pb-3 font-medium">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse ($recentOrders as $order)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="py-4 font-medium text-gray-900">
                                                #{{ $order->order_id ?? 'ORD-' . str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                                            </td>
                                            <td class="py-4">
                                                <span class="text-gray-700">{{ $order->user->name ?? 'Guest' }}</span>
                                            </td>
                                            <td class="text-gray-600">{{ $order->created_at->format('d M Y') }}</td>
                                            <td class="font-semibold text-gray-900">
                                                ₹{{ number_format($order->total_amount, 2) }}</td>
                                            <td>
                                                @php
                                                    $status = strtolower($order->status);
                                                    $badgeClass = match ($status) {
                                                        'completed' => 'bg-green-100 text-green-800 border-green-200',
                                                        'processing' => 'bg-blue-100 text-blue-800 border-blue-200',
                                                        'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                                        'cancelled' => 'bg-red-100 text-red-800 border-red-200',
                                                        default => 'bg-gray-100 text-gray-800 border-gray-200',
                                                    };
                                                @endphp
                                                <span
                                                    class="px-3 py-1 {{ $badgeClass }} border rounded-full text-sm font-medium">
                                                    {{ ucfirst($status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="py-8 text-center text-gray-500">
                                                <div class="flex flex-col items-center">
                                                    <i class="fas fa-shopping-cart text-3xl text-gray-300 mb-2"></i>
                                                    <p>No recent orders found</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Most Selling Books -->
                    <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-xl font-semibold text-gray-900">Most Selling Books</h2>
                            <a href="#"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg transition-colors font-medium">
                                View All
                            </a>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            <!-- Book Card 1 -->
                            <div
                                class="bg-white rounded-lg border border-gray-200 overflow-hidden hover:shadow-md transition-all duration-200">
                                <div class="relative">
                                    <img src="https://via.placeholder.com/300x200?text=Book+1" alt="The Silent Library"
                                        class="w-full h-40 object-cover">
                                    <span
                                        class="absolute top-2 right-2 bg-indigo-600 text-white text-xs px-2 py-1 rounded font-medium">
                                        120 Sold
                                    </span>
                                </div>
                                <div class="p-4">
                                    <h3 class="text-gray-900 font-semibold text-sm mb-1 line-clamp-1">The Silent Library
                                    </h3>
                                    <p class="text-gray-500 text-xs mb-3">by John Carter</p>
                                    <div class="flex justify-between items-center">
                                        <span class="text-indigo-600 font-bold text-sm">₹499</span>
                                        <button
                                            class="bg-gray-600 hover:bg-gray-700 text-white text-xs px-3 py-1.5 rounded transition-colors">
                                            Edit
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Book Card 2 -->
                            <div
                                class="bg-white rounded-lg border border-gray-200 overflow-hidden hover:shadow-md transition-all duration-200">
                                <div class="relative">
                                    <img src="https://via.placeholder.com/300x200?text=Book+2" alt="The Moonlight Tales"
                                        class="w-full h-40 object-cover">
                                    <span
                                        class="absolute top-2 right-2 bg-indigo-600 text-white text-xs px-2 py-1 rounded font-medium">
                                        98 Sold
                                    </span>
                                </div>
                                <div class="p-4">
                                    <h3 class="text-gray-900 font-semibold text-sm mb-1 line-clamp-1">The Moonlight
                                        Tales</h3>
                                    <p class="text-gray-500 text-xs mb-3">by Emma Davis</p>
                                    <div class="flex justify-between items-center">
                                        <span class="text-indigo-600 font-bold text-sm">₹399</span>
                                        <button
                                            class="bg-gray-600 hover:bg-gray-700 text-white text-xs px-3 py-1.5 rounded transition-colors">
                                            Edit
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Book Card 3 -->
                            <div
                                class="bg-white rounded-lg border border-gray-200 overflow-hidden hover:shadow-md transition-all duration-200">
                                <div class="relative">
                                    <img src="https://via.placeholder.com/300x200?text=Book+3" alt="Winds of Change"
                                        class="w-full h-40 object-cover">
                                    <span
                                        class="absolute top-2 right-2 bg-indigo-600 text-white text-xs px-2 py-1 rounded font-medium">
                                        85 Sold
                                    </span>
                                </div>
                                <div class="p-4">
                                    <h3 class="text-gray-900 font-semibold text-sm mb-1 line-clamp-1">Winds of Change
                                    </h3>
                                    <p class="text-gray-500 text-xs mb-3">by Alex Morgan</p>
                                    <div class="flex justify-between items-center">
                                        <span class="text-indigo-600 font-bold text-sm">₹450</span>
                                        <button
                                            class="bg-gray-600 hover:bg-gray-700 text-white text-xs px-3 py-1.5 rounded transition-colors">
                                            Edit
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Book Card 4 -->
                            <div
                                class="bg-white rounded-lg border border-gray-200 overflow-hidden hover:shadow-md transition-all duration-200">
                                <div class="relative">
                                    <img src="https://via.placeholder.com/300x200?text=Book+4" alt="Dreams of Tomorrow"
                                        class="w-full h-40 object-cover">
                                    <span
                                        class="absolute top-2 right-2 bg-indigo-600 text-white text-xs px-2 py-1 rounded font-medium">
                                        72 Sold
                                    </span>
                                </div>
                                <div class="p-4">
                                    <h3 class="text-gray-900 font-semibold text-sm mb-1 line-clamp-1">Dreams of Tomorrow
                                    </h3>
                                    <p class="text-gray-500 text-xs mb-3">by Sarah Blake</p>
                                    <div class="flex justify-between items-center">
                                        <span class="text-indigo-600 font-bold text-sm">₹520</span>
                                        <button
                                            class="bg-gray-600 hover:bg-gray-700 text-white text-xs px-3 py-1.5 rounded transition-colors">
                                            Edit
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Sidebar -->
                <div class="space-y-6">
                    <!-- Stock Alerts -->
                    <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-sm">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-xl font-semibold text-gray-900">Stock Alerts</h2>
                            <span
                                class="bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-medium">
                                {{ $stockAlerts->count() }}
                            </span>
                        </div>
                        <div class="space-y-3">
                            @forelse ($stockAlerts as $book)
                                @php
                                    $alertLevel = match (true) {
                                        $book->quantity <= 2 => [
                                            'bg' => 'red',
                                            'text' => 'Only ' . $book->quantity . ' left',
                                            'icon' => 'exclamation-triangle'
                                        ],
                                        $book->quantity <= 5 => [
                                            'bg' => 'yellow',
                                            'text' => 'Only ' . $book->quantity . ' left',
                                            'icon' => 'exclamation-circle'
                                        ],
                                        default => [
                                            'bg' => 'green',
                                            'text' => $book->quantity . ' in stock',
                                            'icon' => 'check-circle'
                                        ],
                                    };
                                @endphp
                                <div
                                    class="flex justify-between items-center p-3 bg-{{ $alertLevel['bg'] }}-50 rounded-lg border border-{{ $alertLevel['bg'] }}-200">
                                    <div class="flex items-center space-x-3">
                                        <div
                                            class="w-10 h-10 rounded-lg bg-{{ $alertLevel['bg'] }}-100 flex items-center justify-center">
                                            <i
                                                class="fas fa-{{ $alertLevel['icon'] }} text-{{ $alertLevel['bg'] }}-600 text-sm"></i>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-gray-900 font-medium text-sm truncate">{{ $book->title }}</p>
                                            <p class="text-{{ $alertLevel['bg'] }}-600 text-xs">{{ $alertLevel['text'] }}
                                            </p>
                                        </div>
                                    </div>
                                    <a href="#" wire:navigate
                                        class="bg-{{ $alertLevel['bg'] }}-600 hover:bg-{{ $alertLevel['bg'] }}-700 text-white px-3 py-1.5 rounded text-xs font-medium transition-colors whitespace-nowrap">
                                        Restock
                                    </a>
                                </div>
                            @empty
                                <div class="text-center py-6">
                                    <i class="fas fa-check-circle text-green-500 text-3xl mb-3"></i>
                                    <p class="text-gray-600 text-sm">All books are well stocked!</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>