<div class="p-6 bg-gray-100 min-h-screen">

    {{-- Page Header --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Seller Overview</h1>
        <a href="#" class="text-sm text-blue-600 hover:underline">← Back to Sellers</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-white rounded-2xl shadow p-6 text-center">
            <p class="text-sm text-gray-500 mb-2">Total Listed Books</p>
            <h3 class="text-3xl font-bold text-blue-600">48</h3>
        </div>
        <div class="bg-white rounded-2xl shadow p-6 text-center">
            <p class="text-sm text-gray-500 mb-2">Total Sold Books</p>
            <h3 class="text-3xl font-bold text-green-600">31</h3>
        </div>
        <div class="bg-white rounded-2xl shadow p-6 text-center">
            <p class="text-sm text-gray-500 mb-2">Active Listings</p>
            <h3 class="text-3xl font-bold text-yellow-600">17</h3>
        </div>
    </div>







    {{-- Book List --}}
    <div class="bg-white rounded-2xl shadow-md p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Books Listed by Seller</h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left border border-gray-200 rounded-lg">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-3 px-4 border-b text-sm font-medium text-gray-600">#</th>
                        <th class="py-3 px-4 border-b text-sm font-medium text-gray-600">Book Title</th>
                        <th class="py-3 px-4 border-b text-sm font-medium text-gray-600">Category</th>
                        <th class="py-3 px-4 border-b text-sm font-medium text-gray-600">Price</th>
                        <th class="py-3 px-4 border-b text-sm font-medium text-gray-600">Status</th>
                        <th class="py-3 px-4 border-b text-sm font-medium text-gray-600">Date Added</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="hover:bg-gray-50">
                        <td class="py-3 px-4 border-b text-gray-700">1</td>
                        <td class="py-3 px-4 border-b text-gray-700">Rich Dad Poor Dad</td>
                        <td class="py-3 px-4 border-b text-gray-700">Finance</td>
                        <td class="py-3 px-4 border-b text-gray-700">₹250</td>
                        <td class="py-3 px-4 border-b"><span
                                class="bg-green-100 text-green-700 text-xs font-medium px-2 py-1 rounded">Sold</span>
                        </td>
                        <td class="py-3 px-4 border-b text-gray-700">Oct 12, 2025</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="py-3 px-4 border-b text-gray-700">2</td>
                        <td class="py-3 px-4 border-b text-gray-700">Atomic Habits</td>
                        <td class="py-3 px-4 border-b text-gray-700">Self-Help</td>
                        <td class="py-3 px-4 border-b text-gray-700">₹300</td>
                        <td class="py-3 px-4 border-b"><span
                                class="bg-yellow-100 text-yellow-700 text-xs font-medium px-2 py-1 rounded">Active</span>
                        </td>
                        <td class="py-3 px-4 border-b text-gray-700">Nov 1, 2025</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="py-3 px-4 border-b text-gray-700">3</td>
                        <td class="py-3 px-4 border-b text-gray-700">Think Like a Monk</td>
                        <td class="py-3 px-4 border-b text-gray-700">Motivational</td>
                        <td class="py-3 px-4 border-b text-gray-700">₹220</td>
                        <td class="py-3 px-4 border-b"><span
                                class="bg-green-100 text-green-700 text-xs font-medium px-2 py-1 rounded">Sold</span>
                        </td>
                        <td class="py-3 px-4 border-b text-gray-700">Sep 28, 2025</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-md p-6 mt-8">
        <div class="flex items-center space-x-6">
            <img src="https://i.pravatar.cc/100?img=3" alt="Seller Avatar"
                class="w-24 h-24 rounded-full border border-gray-300">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Amit Sharma</h2>
                <p class="text-gray-500 text-sm">Seller ID: #SLLR1023</p>
                <p class="mt-2 text-gray-600">📍 Lucknow, Uttar Pradesh</p>
                <p class="text-gray-600">📞 +91 98765 43210</p>
                <p class="text-gray-600">✉️ amit.sharma@example.com</p>
            </div>
        </div>
    </div>
    {{-- Shop Details --}}
    <div class="bg-white rounded-2xl shadow-md p-6 mt-10">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Shop Details</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-gray-600"><strong>Shop Name:</strong> Sharma Book Store</p>
                <p class="text-gray-600"><strong>Shop Type:</strong> Used Books</p>
                <p class="text-gray-600"><strong>Since:</strong> 2019</p>
            </div>
            <div>
                <p class="text-gray-600"><strong>Address:</strong> 22/1 Hazratganj, Lucknow</p>
                <p class="text-gray-600"><strong>Opening Hours:</strong> 10:00 AM - 8:00 PM</p>
                <p class="text-gray-600"><strong>Rating:</strong> ⭐ 4.6 / 5 (123 Reviews)</p>
            </div>
        </div>
    </div>

</div>