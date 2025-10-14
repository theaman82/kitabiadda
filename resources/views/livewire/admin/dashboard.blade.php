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
                    <p class="text-3xl font-semibold text-slate-800">245</p>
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
                    <p class="text-3xl font-semibold text-slate-800">₹12,450</p>
                    <div class="flex items-center mt-2">
                        <i class="fas fa-arrow-up text-emerald-500 mr-1"></i>
                        <span class="text-sm text-emerald-500 font-medium">15% increase</span>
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
                        <button
                            class="text-white bg-teal-600 px-4 py-2 rounded-lg font-medium transition hover:bg-teal-700">View
                            All</button>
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
                                <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                    <td class="py-4 font-medium text-slate-800">#ORD-7842</td>
                                    <td class="flex items-center py-4">
                                        <div
                                            class="w-8 h-8 rounded-full bg-teal-100 flex items-center justify-center mr-3">
                                            <span class="text-sm font-medium text-teal-700">AH</span>
                                        </div>
                                        <span class="text-slate-700">Ahmed Hassan</span>
                                    </td>
                                    <td class="text-slate-600">12 May 2023</td>
                                    <td class="font-medium text-slate-800">₹45.99</td>
                                    <td><span
                                            class="px-3 py-1 bg-emerald-100 text-emerald-800 rounded-full text-sm font-medium">Completed</span>
                                    </td>
                                </tr>
                                <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                    <td class="py-4 font-medium text-slate-800">#ORD-7841</td>
                                    <td class="flex items-center py-4">
                                        <div
                                            class="w-8 h-8 rounded-full bg-cyan-100 flex items-center justify-center mr-3">
                                            <span class="text-sm font-medium text-cyan-700">FA</span>
                                        </div>
                                        <span class="text-slate-700">Fatima Ali</span>
                                    </td>
                                    <td class="text-slate-600">11 May 2023</td>
                                    <td class="font-medium text-slate-800">₹32.50</td>
                                    <td><span
                                            class="px-3 py-1 bg-emerald-100 text-emerald-800 rounded-full text-sm font-medium">Completed</span>
                                    </td>
                                </tr>
                                <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                    <td class="py-4 font-medium text-slate-800">#ORD-7840</td>
                                    <td class="flex items-center py-4">
                                        <div
                                            class="w-8 h-8 rounded-full bg-amber-100 flex items-center justify-center mr-3">
                                            <span class="text-sm font-medium text-amber-700">OK</span>
                                        </div>
                                        <span class="text-slate-700">Omar Khan</span>
                                    </td>
                                    <td class="text-slate-600">10 May 2023</td>
                                    <td class="font-medium text-slate-800">₹67.25</td>
                                    <td><span
                                            class="px-3 py-1 bg-amber-100 text-amber-800 rounded-full text-sm font-medium">Processing</span>
                                    </td>
                                </tr>
                                <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                    <td class="py-4 font-medium text-slate-800">#ORD-7839</td>
                                    <td class="flex items-center py-4">
                                        <div
                                            class="w-8 h-8 rounded-full bg-rose-100 flex items-center justify-center mr-3">
                                            <span class="text-sm font-medium text-rose-700">ZA</span>
                                        </div>
                                        <span class="text-slate-700">Zainab Ahmed</span>
                                    </td>
                                    <td class="text-slate-600">9 May 2023</td>
                                    <td class="font-medium text-slate-800">₹28.75</td>
                                    <td><span
                                            class="px-3 py-1 bg-emerald-100 text-emerald-800 rounded-full text-sm font-medium">Completed</span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="py-4 font-medium text-slate-800">#ORD-7838</td>
                                    <td class="flex items-center py-4">
                                        <div
                                            class="w-8 h-8 rounded-full bg-teal-100 flex items-center justify-center mr-3">
                                            <span class="text-sm font-medium text-teal-700">BR</span>
                                        </div>
                                        <span class="text-slate-700">Bilal Raza</span>
                                    </td>
                                    <td class="text-slate-600">8 May 2023</td>
                                    <td class="font-medium text-slate-800">₹54.00</td>
                                    <td><span
                                            class="px-3 py-1 bg-amber-100 text-amber-800 rounded-full text-sm font-medium">Processing</span>
                                    </td>
                                </tr>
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
                                    <div
                                        class="w-10 h-10 rounded-lg bg-rose-100 flex items-center justify-center mr-3">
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
                                    <div
                                        class="w-10 h-10 rounded-lg bg-rose-100 flex items-center justify-center mr-3">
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
