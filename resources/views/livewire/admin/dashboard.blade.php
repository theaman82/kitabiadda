<div class="min-h-screen bg-gray-50">
    <div class="flex">
        <div class="flex-1 p-4 md:p-6 lg:p-8">
            <!-- Header Section -->
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-900">Dashboard Overview</h1>
                <p class="text-gray-600 mt-2">Welcome back! Here's what's happening with your store today.</p>
            </div>

            <!-- Stats Cards Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Customers Card -->
                <div
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-all duration-300">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-gray-500 font-medium text-sm">Total Customers</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">10</p>
                        </div>
                        <div class="w-12 h-12 rounded-lg bg-blue-50 flex items-center justify-center">
                            <i class="fas fa-users text-blue-600 text-lg"></i>
                        </div>
                    </div>
                    <div class="flex items-center text-sm">
                        <span class="text-green-500 flex items-center">
                            <i class="fas fa-arrow-up mr-1"></i> 2.5%
                        </span>
                        <span class="text-gray-500 ml-2">vs last month</span>
                    </div>
                </div>

                <!-- Orders Card -->
                <div
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-all duration-300">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-gray-500 font-medium text-sm">Total Orders</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalOrders }}</p>
                        </div>
                        <div class="w-12 h-12 rounded-lg bg-purple-50 flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-purple-600 text-lg"></i>
                        </div>
                    </div>
                    <div class="flex items-center text-sm">
                        <span class="text-green-500 flex items-center">
                            <i class="fas fa-arrow-up mr-1"></i> 5.2%
                        </span>
                        <span class="text-gray-500 ml-2">vs last month</span>
                    </div>
                </div>

                <!-- Revenue Card -->
                <div
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-all duration-300">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-gray-500 font-medium text-sm">Total Revenue</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">
                                ₹{{ number_format($totalRevenue, 0, '.', ',') }}</p>
                        </div>
                        <div class="w-12 h-12 rounded-lg bg-green-50 flex items-center justify-center">
                            <i class="fas fa-dollar-sign text-green-600 text-lg"></i>
                        </div>
                    </div>
                    <div class="flex items-center text-sm">
                        <span class="text-green-500 flex items-center">
                            <i class="fas fa-arrow-up mr-1"></i> 12.8%
                        </span>
                        <span class="text-gray-500 ml-2">vs last month</span>
                    </div>
                </div>

                <!-- Growth Card -->
                <div
                    class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition-all duration-300">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-gray-500 font-medium text-sm">Growth Rate</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($growthPercentage, 2) }}%
                            </p>
                        </div>
                        <div class="w-12 h-12 rounded-lg bg-orange-50 flex items-center justify-center">
                            <i class="fas fa-chart-line text-orange-600 text-lg"></i>
                        </div>
                    </div>
                    <div class="flex items-center text-sm">
                        <span class="text-green-500 flex items-center">
                            <i class="fas fa-arrow-up mr-1"></i> 3.1%
                        </span>
                        <span class="text-gray-500 ml-2">vs last month</span>
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                <!-- Left Column - Recent Orders & Top Books -->
                <div class="xl:col-span-2 space-y-6">
                    <!-- Recent Orders -->
                    <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
                        <div class="flex justify-between items-center mb-6">
                            <div>
                                <h2 class="text-xl font-bold text-gray-900">Recent Orders</h2>
                                <p class="text-gray-500 text-sm mt-1">Latest orders from your customers</p>
                            </div>
                            <a href="{{ route('manage-orders') }}" wire:navigate
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors font-medium flex items-center">
                                View All
                                <i class="fas fa-arrow-right ml-2 text-sm"></i>
                            </a>
                        </div>

                        @if ($recentOrders->count() > 0)
                            <div class="overflow-x-auto rounded-lg border border-gray-200">
                                <table class="w-full">
                                    <thead class="bg-gray-50">
                                        <tr class="text-left text-gray-600">
                                            <th class="py-3 px-4 font-semibold text-sm">Order ID</th>
                                            <th class="py-3 px-4 font-semibold text-sm">Customer</th>
                                            <th class="py-3 px-4 font-semibold text-sm">Date</th>
                                            <th class="py-3 px-4 font-semibold text-sm">Amount</th>
                                            <th class="py-3 px-4 font-semibold text-sm">Status</th>
                                        </tr>
                                    </thead>
                                  <tbody class="divide-y divide-gray-200">
    @foreach ($recentOrders as $order)
        <tr class="hover:bg-gray-50 transition-colors">
            <td class="py-4 px-4 font-medium text-gray-900">
                <a href="{{ route('view-order', $order->id) }}" wire:navigate class="block cursor-pointer">
                    #{{ $order->order_id ?? 'ORD-' . str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                </a>
            </td>
            <td class="py-4 px-4">
                <a href="{{ route('view-order', $order->id) }}" wire:navigate class="block cursor-pointer">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                            <i class="fas fa-user text-blue-600 text-xs"></i>
                        </div>
                        <span class="text-gray-700">{{ $order->user->name ?? 'Guest' }}</span>
                    </div>
                </a>
            </td>
            <td class="py-4 px-4 text-gray-600">
                <a href="{{ route('view-order', $order->id) }}" wire:navigate class="block cursor-pointer">
                    {{ $order->created_at->format('d M Y') }}
                </a>
            </td>
            <td class="py-4 px-4 font-semibold text-gray-900">
                <a href="{{ route('view-order', $order->id) }}" wire:navigate class="block cursor-pointer">
                    ₹{{ number_format($order->total_amount, 2) }}
                </a>
            </td>
            <td class="py-4 px-4">
                <a href="{{ route('view-order', $order->id) }}" wire:navigate class="block cursor-pointer">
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
                    <span class="px-3 py-1 {{ $badgeClass }} border rounded-full text-xs font-medium">
                        {{ ucfirst($status) }}
                    </span>
                </a>
            </td>
        </tr>
    @endforeach
</tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-12">
                                <div
                                    class="w-16 h-16 mx-auto rounded-full bg-gray-100 flex items-center justify-center mb-4">
                                    <i class="fas fa-shopping-cart text-gray-400 text-xl"></i>
                                </div>
                                <h3 class="text-lg font-medium text-gray-900 mb-1">No recent orders</h3>
                                <p class="text-gray-500">New orders will appear here</p>
                            </div>
                        @endif
                    </div>

                </div>
                <!-- Right Sidebar -->
                <div class="space-y-4 lg:space-y-6">
                    <!-- Stock Alerts -->
                    <div class="bg-white p-4 sm:p-6 rounded-xl border border-gray-100 shadow-sm">
                      <div class="flex justify-between items-start sm:items-center mb-4 sm:mb-6">
    <div class="flex-1 min-w-0">
        <h2 class="text-lg sm:text-xl font-bold text-gray-900 truncate">Stock Alerts</h2>
        <p class="text-gray-500 text-xs sm:text-sm mt-1 truncate">Books that need restocking</p>
    </div>
    <span class="bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs font-medium flex-shrink-0 ml-3">
    </span>
</div>
                        @php
                            // Filter books that have variants with quantity less than 5
                            $lowStockBooks = $stockAlerts->filter(function ($book) {
                                return $book->bookVariants->where('quantity', '<', 5)->count() > 0;
                            });
                        @endphp

                        @if ($lowStockBooks->count() > 0)
                            <div class="space-y-2 sm:space-y-3 max-h-80 overflow-y-auto pr-2">
                                @foreach ($lowStockBooks as $book)
                                    @foreach ($book->bookVariants->where('quantity', '<', 5) as $variant)
                                        @php
                                            $alertLevel = match (true) {
                                                $variant->quantity <= 2 => [
                                                    'bg' => 'red',
                                                    'text' => 'Only ' . $variant->quantity . ' left - Critical!',
                                                    'icon' => 'exclamation-triangle',
                                                    'level' => 'Critical',
                                                ],
                                                $variant->quantity <= 5 => [
                                                    'bg' => 'yellow',
                                                    'text' => 'Only ' . $variant->quantity . ' left - Low Stock',
                                                    'icon' => 'exclamation-circle',
                                                    'level' => 'Low Stock',
                                                ],
                                                default => [
                                                    'bg' => 'green',
                                                    'text' => $variant->quantity . ' in stock',
                                                    'icon' => 'check-circle',
                                                    'level' => 'Good',
                                                ],
                                            };
                                        @endphp
                                        <div
                                            class="flex flex-col sm:flex-row sm:justify-between sm:items-center p-3 bg-{{ $alertLevel['bg'] }}-50 rounded-lg border border-{{ $alertLevel['bg'] }}-200 gap-3">
                                            <div class="flex items-center space-x-3 flex-1 min-w-0">
                                                <div
                                                    class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg bg-{{ $alertLevel['bg'] }}-100 flex items-center justify-center flex-shrink-0">
                                                    <i
                                                        class="fas fa-{{ $alertLevel['icon'] }} text-{{ $alertLevel['bg'] }}-600 text-xs sm:text-sm"></i>
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <div class="flex justify-between items-start mb-1">
                                                        <p class="text-gray-900 font-medium text-sm truncate">
                                                            {{ $book->title }}</p>
                                                        <span
                                                            class="bg-{{ $alertLevel['bg'] }}-100 text-{{ $alertLevel['bg'] }}-800 text-xs px-2 py-1 rounded-full font-medium whitespace-nowrap flex-shrink-0 ml-2">
                                                            {{ $alertLevel['level'] }}
                                                        </span>
                                                    </div>
                                                  
                                                    <p
                                                        class="text-{{ $alertLevel['bg'] }}-600 text-xs font-medium mt-2">
                                                        {{ $alertLevel['text'] }}</p>
                                                </div>
                                            </div>
                                            <button wire:click="restokAlert({{ $variant->id }})"
                                                class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 sm:py-1.5 rounded text-xs font-medium transition-colors whitespace-nowrap w-full sm:w-auto text-center">
                                                Restock
                                            </button>
                                        </div>
                                    @endforeach
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-6 sm:py-8">
                                <div
                                    class="w-12 h-12 sm:w-16 sm:h-16 mx-auto rounded-full bg-green-100 flex items-center justify-center mb-3 sm:mb-4">
                                    <i class="fas fa-check-circle text-green-500 text-lg sm:text-xl"></i>
                                </div>
                                <h3 class="text-base sm:text-lg font-medium text-gray-900 mb-1">All books are well
                                    stocked!</h3>
                                <p class="text-gray-500 text-sm">No stock alerts at this time</p>
                            </div>
                        @endif
                    </div>

                    <!-- Quick Stats -->
                    <div class="bg-white p-4 sm:p-6 rounded-xl border border-gray-100 shadow-sm">
                        <h2 class="text-lg sm:text-xl font-bold text-gray-900 mb-4 sm:mb-6">Quick Stats</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-3 sm:gap-4">
                            <!-- Avg Order Value -->
                            <div class="flex justify-between items-center p-3 sm:p-0">
                                <div class="flex items-center flex-1">
                                    <div
                                        class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg bg-blue-50 flex items-center justify-center mr-3 flex-shrink-0">
                                        <i class="fas fa-box text-blue-600 text-sm sm:text-base"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-gray-500 text-xs sm:text-sm truncate">Avg. Order Value</p>
                                        <p class="text-gray-900 font-semibold text-sm sm:text-base truncate">
                                            ₹{{ number_format($averageRevenue, 2) }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Conversion Rate -->
                            <div class="flex justify-between items-center p-3 sm:p-0">
                                <div class="flex items-center flex-1">
                                    <div
                                        class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg bg-green-50 flex items-center justify-center mr-3 flex-shrink-0">
                                        <i class="fas fa-chart-pie text-green-600 text-sm sm:text-base"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-gray-500 text-xs sm:text-sm truncate">Conversion Rate</p>
                                        <p class="text-gray-900 font-semibold text-sm sm:text-base truncate">3.2%</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Return Rate -->
                            <div class="flex justify-between items-center p-3 sm:p-0">
                                <div class="flex items-center flex-1">
                                    <div
                                        class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg bg-purple-50 flex items-center justify-center mr-3 flex-shrink-0">
                                        <i class="fas fa-sync-alt text-purple-600 text-sm sm:text-base"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-gray-500 text-xs sm:text-sm truncate">Return Rate</p>
                                        <p class="text-gray-900 font-semibold text-sm sm:text-base truncate">1.5%</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Additional Stat for better grid layout -->
                            <div class="flex justify-between items-center p-3 sm:p-0">
                                <div class="flex items-center flex-1">
                                    <div
                                        class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg bg-orange-50 flex items-center justify-center mr-3 flex-shrink-0">
                                        <i class="fas fa-clock text-orange-600 text-sm sm:text-base"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-gray-500 text-xs sm:text-sm truncate">Avg. Processing</p>
                                        <p class="text-gray-900 font-semibold text-sm sm:text-base truncate">2.1 days
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
