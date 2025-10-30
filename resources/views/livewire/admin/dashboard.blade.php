<div class="min-h-screen">
    <div class="flex">
        <div class="flex-1  md:p-6 lg:p-8">
            <!-- Header Section -->
            <div class="mb-8">
                <h1 class="text-2xl md:text-3xl text-slate-800">Dashboard Overview</h1>
                <p class="text-slate-600 mt-2">Welcome back! Here's what's happening with your bookstore today.</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
                <!-- Customers Card -->
                <div class="bg-white p-5 rounded-lg border border-slate-200">
                    <div class="flex justify-between items-start mb-4">
                        <p class="text-slate-500">CUSTOMERS</p>
                        <div class="w-10 h-10 rounded-full bg-teal-100 flex items-center justify-center">
                            <i class="fas fa-users text-teal-600"></i>
                        </div>
                    </div>
                    <p class="text-3xl text-slate-800">10</p>
                   
                </div>

                <!-- Orders Card -->
                <div class="bg-white p-5 rounded-lg border border-slate-200">
                    <div class="flex justify-between items-start mb-4">
                        <p class="text-slate-500">ORDERS</p>
                        <div class="w-10 h-10 rounded-full bg-cyan-100 flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-cyan-600"></i>
                        </div>
                    </div>
                    <p class="text-3xl text-slate-800">{{ $totalOrders }}</p>
                   
                </div>

                <!-- Revenue Card -->
                <div class="bg-white p-5 rounded-lg border border-slate-200">
                    <div class="flex justify-between items-start mb-4">
                        <p class="text-slate-500">REVENUE</p>
                        <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center">
                            <i class="fas fa-dollar-sign text-amber-600"></i>
                        </div>
                    </div>
                    <p class="text-3xl text-slate-800">₹{{ number_format($totalRevenue, 0, '.', ',') }}</p>
                    
                </div>

                <!-- Average Revenue Card -->
                <div class="bg-white p-5 rounded-lg border border-slate-200">
                    <div class="flex justify-between items-start mb-4">
                        <p class="text-slate-500">AVERAGE REVENUE</p>
                        <div class="w-10 h-10 rounded-full bg-rose-100 flex items-center justify-center">
                            <i class="fas fa-chart-bar text-rose-600"></i>
                        </div>
                    </div>
                    <p class="text-3xl text-slate-800">₹{{ number_format($averageRevenue, 2) }}</p>
                  
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                <!-- Recent Orders -->
                <div class="xl:col-span-2 bg-white p-6 rounded-lg border border-slate-200">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl text-slate-800">Recent Orders</h2>
                        <a href="{{ route('manage-orders') }}" wire:navigate
                            class="text-white bg-teal-600 px-4 py-2 rounded-lg transition hover:bg-teal-700">
                            View All
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="text-left text-slate-500 border-b border-slate-200">
                                    <th class="pb-3">Order ID</th>
                                    <th class="pb-3">Customer</th>
                                    <th class="pb-3">Date</th>
                                    <th class="pb-3">Amount</th>
                                    <th class="pb-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentOrders as $order)
                                    <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                        <td class="py-4 text-slate-800">
                                            #{{ $order->order_id ?? 'ORD-' . str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                                        </td>
                                        <td class="flex items-center py-4">
                                            <div class="w-8 h-8 rounded-full flex items-center justify-center mr-3 bg-slate-100 text-slate-600">
                                                <span class="text-sm">
                                                    {{ \Str::substr(optional($order->user)->name ?? 'NA', 0, 2) }}
                                                </span>
                                            </div>
                                            <span class="text-slate-700">{{ $order->user->name ?? 'Guest' }}</span>
                                        </td>
                                        <td class="text-slate-600">{{ $order->created_at->format('d M Y') }}</td>
                                        <td class="text-slate-800">₹{{ number_format($order->total_amount, 2) }}</td>
                                        <td>
                                            @php
                                                $status = strtolower($order->status);
                                                $badgeClass = match ($status) {
                                                    'completed' => 'bg-emerald-100 text-emerald-800',
                                                    'processing' => 'bg-amber-100 text-amber-800',
                                                    'pending' => 'bg-gray-100 text-gray-800',
                                                    'cancelled' => 'bg-red-100 text-red-800',
                                                    default => 'bg-slate-100 text-slate-800',
                                                };
                                            @endphp
                                            <span class="px-3 py-1 {{ $badgeClass }} rounded-full text-sm">
                                                {{ ucfirst($status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-8 text-center text-slate-500">
                                            No recent orders found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right Sidebar -->
                <div class="space-y-6">
                    <!-- Stock Alerts -->
                    <div class="bg-white p-6 rounded-lg border border-slate-200">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-xl text-slate-800">Stock Alerts</h2>
                            <span class="bg-rose-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm">
                                {{ $stockAlerts->count() }}
                            </span>
                        </div>
                        <div class="space-y-4">
                            @forelse ($stockAlerts as $book)
                                @php
                                    $alertLevel = match (true) {
                                        $book->quantity <= 2 => ['bg' => 'rose', 'text' => 'Only ' . $book->quantity . ' left in stock'],
                                        $book->quantity <= 5 => ['bg' => 'amber', 'text' => 'Only ' . $book->quantity . ' left in stock'],
                                        default => ['bg' => 'emerald', 'text' => $book->quantity . ' in stock'],
                                    };
                                @endphp
                                <div class="flex justify-between items-center p-3 bg-{{ $alertLevel['bg'] }}-50 rounded-lg border border-{{ $alertLevel['bg'] }}-100">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 rounded-lg bg-{{ $alertLevel['bg'] }}-100 flex items-center justify-center mr-3">
                                            <i class="fas fa-book text-{{ $alertLevel['bg'] }}-600"></i>
                                        </div>
                                        <div>
                                            <p class="text-slate-800">{{ $book->title }}</p>
                                            <p class="text-sm text-{{ $alertLevel['bg'] }}-600">{{ $alertLevel['text'] }}</p>
                                        </div>
                                    </div>
                                    <a href="" wire:navigate
                                        class="text-white bg-{{ $alertLevel['bg'] }}-500 px-3 py-1 rounded-lg text-sm transition hover:bg-{{ $alertLevel['bg'] }}-600">
                                        Restock
                                    </a>
                                </div>
                            @empty
                                <div class="text-center text-slate-500 py-4">
                                    <i class="fas fa-check-circle text-emerald-500 text-2xl mb-2"></i>
                                    <p>All books are well stocked!</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-white p-6 rounded-lg border border-slate-200">
                        <h2 class="text-xl text-slate-800 mb-6">Quick Actions</h2>
                        <div class="grid grid-cols-2 gap-4">
                            <a href="" wire:navigate
                                class="bg-teal-600 text-white p-4 rounded-lg flex flex-col items-center justify-center transition-all hover:bg-teal-700">
                                <i class="fas fa-plus text-xl mb-2"></i>
                                <span>Add Product</span>
                            </a>
                            <a href="{{ route('manage-orders') }}" wire:navigate
                                class="bg-cyan-600 text-white p-4 rounded-lg flex flex-col items-center justify-center transition-all hover:bg-cyan-700">
                                <i class="fas fa-shopping-cart text-xl mb-2"></i>
                                <span>View Orders</span>
                            </a>
                            <a href="{{ route('manage-coupons') }}" wire:navigate
                                class="bg-amber-500 text-white p-4 rounded-lg flex flex-col items-center justify-center transition-all hover:bg-amber-600">
                                <i class="fas fa-tag text-xl mb-2"></i>
                                <span>Coupons</span>
                            </a>
                            <a href="{{ route('manage-users') }}" wire:navigate
                                class="bg-emerald-500 text-white p-4 rounded-lg flex flex-col items-center justify-center transition-all hover:bg-emerald-600">
                                <i class="fas fa-users text-xl mb-2"></i>
                                <span>Manage Users</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>