<div class="min-h-screen">
    <div class="flex">

        <div class="flex-1 p-4 md:p-6 lg:p-8">
            <!-- Header Section -->
            <div class="mb-8">
                <h1 class="text-2xl md:text-3xl font-semibold text-slate-800">Dashboard Overview</h1>
                <p class="text-slate-600 mt-2">Welcome back! Here's what's happening with your bookstore today.
                </p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
                <div class="stat-card bg-white p-5 rounded-2xl border border-slate-200 flex flex-col shadow-sm">
                    <div class="flex justify-between items-start mb-4">
                        <p class="text-slate-500">CUSTOMERS</p>
                        <div class="w-10 h-10 rounded-full bg-teal-100 flex items-center justify-center">
                            <i class="fas fa-users text-teal-600"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-semibold text-slate-800">786</p>
                    <div class="flex items-center mt-2">
                        <i class="fas fa-arrow-up text-emerald-500 mr-1"></i>
                        <span class="text-sm text-emerald-500 font-medium">12% increase</span>
                    </div>
                </div>

                <div class="stat-card bg-white p-5 rounded-2xl border border-slate-200 flex flex-col shadow-sm">
                    <div class="flex justify-between items-start mb-4">
                        <p class="text-slate-500">ORDERS</p>
                        <div class="w-10 h-10 rounded-full bg-cyan-100 flex items-center justify-center">
                            <i class="fas fa-shopping-cart text-cyan-600"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-semibold text-slate-800">{{ $totalOrders }}</p>
                    <div class="flex items-center mt-2">
                        <i class="fas fa-arrow-up text-emerald-500 mr-1"></i>
                        <span class="text-sm text-emerald-500 font-medium">8% increase</span>
                    </div>
                </div>

                <div class="stat-card bg-white p-5 rounded-2xl border border-slate-200 flex flex-col shadow-sm">
                    <div class="flex justify-between items-start mb-4">
                        <p class="text-slate-500">REVENUE</p>
                        <div class="w-10 h-10 rounded-full bg-amber-100 flex items-center justify-center">
                            <i class="fas fa-dollar-sign text-amber-600"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-semibold text-slate-800">₹{{ number_format($totalRevenue, 0, '.', ',') }}
                    </p>
                    <div class="flex items-center mt-2">
                        @if ($revenueIncrease > 0)
                            <i class="fas fa-arrow-up text-emerald-500 mr-1"></i>
                            <span class="text-sm text-emerald-500 font-medium">{{ $revenueIncrease }}% increase</span>
                        @elseif ($revenueIncrease < 0)
                            <i class="fas fa-arrow-down text-red-500 mr-1"></i>
                            <span class="text-sm text-red-500 font-medium">{{ abs($revenueIncrease) }}% decrease</span>
                        @else
                            <i class="fas fa-minus text-gray-500 mr-1"></i>
                            <span class="text-sm text-gray-500 font-medium">No change</span>
                        @endif
                    </div>
                </div>

                <div class="stat-card bg-white p-5 rounded-2xl border border-slate-200 flex flex-col shadow-sm">
                    <div class="flex justify-between items-start mb-4">
                        <p class="text-slate-500">AVERAGE REVENUE</p>
                        <div class="w-10 h-10 rounded-full bg-rose-100 flex items-center justify-center">
                            <i class="fas fa-chart-bar text-rose-600"></i>
                        </div>
                    </div>
                    <p class="text-3xl font-semibold text-slate-800">₹50.81</p>
                    <div class="flex items-center mt-2">
                        <i class="fas fa-arrow-up text-emerald-500 mr-1"></i>
                        <span class="text-sm text-emerald-500 font-medium">5% increase</span>
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                <!-- Recent Orders -->
                <div class="xl:col-span-2 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-semibold text-slate-800">Recent Orders</h2>
                        <a href=""
                            class="text-white bg-teal-600 px-4 py-2 rounded-lg font-medium transition hover:bg-teal-700">
                            View All
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="text-left text-slate-500 border-b border-slate-200">
                                    <th class="pb-3 font-medium">Order ID</th>
                                    <th class="pb-3 font-medium">Customer</th>
                                    <th class="pb-3 font-medium">Date</th>
                                    <th class="pb-3 font-medium">Amount</th>
                                    <th class="pb-3 font-medium">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentOrders as $order)
                                    <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                        <td class="py-4 font-medium text-slate-800">
                                            #{{ $order->order_id ?? 'ORD-' . str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                                        </td>
                                        <td class="flex items-center py-4">
                                            <div class="w-8 h-8 rounded-full flex items-center justify-center mr-3"
                                                style="background-color: {{ \Str::random(6) }}20; color: #{{ \Str::random(6) }}">
                                                <span class="text-sm font-medium">
                                                    {{ \Str::substr(optional($order->user)->name ?? 'NA', 0, 2) }}
                                                </span>
                                            </div>
                                            <span class="text-slate-700">{{ $order->user->name ?? 'Guest' }}</span>
                                        </td>
                                        <td class="text-slate-600">{{ $order->created_at->format('d M Y') }}</td>
                                        <td class="font-medium text-slate-800">₹{{ number_format($order->total_amount, 2) }}
                                        </td>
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
                                            <span class="px-3 py-1 {{ $badgeClass }} rounded-full text-sm font-medium">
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
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-xl font-semibold text-slate-800">Stock Alerts</h2>
                            <span
                                class="bg-rose-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-sm font-medium">3</span>
                        </div>
                        <div class="space-y-4">
                            <div
                                class="flex justify-between items-center p-3 bg-rose-50 rounded-xl border border-rose-100">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-lg bg-rose-100 flex items-center justify-center mr-3">
                                        <i class="fas fa-book text-rose-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-slate-800 font-medium">Mathematics Grade 10</p>
                                        <p class="text-sm text-rose-600">Only 3 left in stock</p>
                                    </div>
                                </div>
                                <button
                                    class="text-white bg-rose-500 px-3 py-1 rounded-lg text-sm font-medium transition hover:bg-rose-600">Restock</button>
                            </div>
                            <div
                                class="flex justify-between items-center p-3 bg-amber-50 rounded-xl border border-amber-100">
                                <div class="flex items-center">
                                    <div
                                        class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center mr-3">
                                        <i class="fas fa-book text-amber-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-slate-800 font-medium">Physics Grade 11</p>
                                        <p class="text-sm text-amber-600">Only 5 left in stock</p>
                                    </div>
                                </div>
                                <button
                                    class="text-white bg-amber-500 px-3 py-1 rounded-lg text-sm font-medium transition hover:bg-amber-600">Restock</button>
                            </div>
                            <div
                                class="flex justify-between items-center p-3 bg-rose-50 rounded-xl border border-rose-100">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-lg bg-rose-100 flex items-center justify-center mr-3">
                                        <i class="fas fa-book text-rose-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-slate-800 font-medium">English Literature</p>
                                        <p class="text-sm text-rose-600">Only 2 left in stock</p>
                                    </div>
                                </div>
                                <button
                                    class="text-white bg-rose-500 px-3 py-1 rounded-lg text-sm font-medium transition hover:bg-rose-600">Restock</button>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <h2 class="text-xl font-semibold text-slate-800 mb-6">Quick Actions</h2>
                        <div class="grid grid-cols-2 gap-4">
                            <button
                                class="bg-teal-600 text-white p-4 rounded-xl flex flex-col items-center justify-center transition-all hover:bg-teal-700 hover:shadow-md">
                                <i class="fas fa-plus text-xl mb-2"></i>
                                <span class="font-medium">Add Product</span>
                            </button>
                            <button
                                class="bg-cyan-600 text-white p-4 rounded-xl flex flex-col items-center justify-center transition-all hover:bg-cyan-700 hover:shadow-md">
                                <i class="fas fa-shopping-cart text-xl mb-2"></i>
                                <span class="font-medium">New Order</span>
                            </button>
                            <button
                                class="bg-amber-500 text-white p-4 rounded-xl flex flex-col items-center justify-center transition-all hover:bg-amber-600 hover:shadow-md">
                                <i class="fas fa-chart-line text-xl mb-2"></i>
                                <span class="font-medium">View Reports</span>
                            </button>
                            <button
                                class="bg-emerald-500 text-white p-4 rounded-xl flex flex-col items-center justify-center transition-all hover:bg-emerald-600 hover:shadow-md">
                                <i class="fas fa-users text-xl mb-2"></i>
                                <span class="font-medium">Manage Users</span>
                            </button>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                        <h2 class="text-xl font-semibold text-slate-800 mb-6">Recent Activity</h2>
                        <div class="space-y-4">
                            <div class="flex items-start">
                                <div
                                    class="w-8 h-8 rounded-full bg-teal-100 flex items-center justify-center mr-3 mt-1">
                                    <i class="fas fa-shopping-cart text-teal-600 text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-slate-800 font-medium">New order #ORD-7842 placed</p>
                                    <p class="text-sm text-slate-500">2 hours ago</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div
                                    class="w-8 h-8 rounded-full bg-cyan-100 flex items-center justify-center mr-3 mt-1">
                                    <i class="fas fa-user text-cyan-600 text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-slate-800 font-medium">New customer registered</p>
                                    <p class="text-sm text-slate-500">5 hours ago</p>
                                </div>
                            </div>
                            <div class="flex items-start">
                                <div
                                    class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center mr-3 mt-1">
                                    <i class="fas fa-book text-emerald-600 text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-slate-800 font-medium">Product "Chemistry Grade 12" added
                                    </p>
                                    <p class="text-sm text-slate-500">Yesterday</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>