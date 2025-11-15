<div class="p-6">
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-sm text-gray-600">Total Seller</p>
            <p class="text-2xl text-gray-800 mt-1">10</p>
        </div>

        <!-- Add more stats if needed -->
        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-sm text-gray-600">Active Seller</p>
            <p class="text-2xl text-green-600 mt-1">29</p>
        </div>

        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-sm text-gray-600">Seller Requests</p>
            <p class="text-2xl text-red-600 mt-1">50</p>
        </div>

        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-sm text-gray-600">Verified Seller</p>
            <p class="text-2xl text-red-600 mt-1">50</p>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="bg-white border border-gray-300 rounded mb-6">
        <div class="p-4 border-b border-gray-300">
            <div class="flex flex-col md:flex-row  items-center justify-end">
                <!-- Search -->
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <input type="text" wire:model.live="search" placeholder="Search Seller..."
                        class=" px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select wire:model.live="statusFilter"
                        class="px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>

        </div>

        <!-- Books Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Seller Name</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Email</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-300">
                    @forelse($sellers as $seller)
                        <tr>
                            <td class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">
                                {{ $seller->name }}</td>
                            <td class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">
                                {{ $seller->email }}</td>
                            <td class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">
                                 <!-- View Button -->
                                    {{-- <a wire:navigate href="{{ route('view-seller', $seller->id) }}"
                                       class="px-2 py-1 text-xs text-blue-600 bg-blue-50 rounded border border-blue-200 hover:bg-blue-100 transition-colors">
                                        View Seller
                                    </a></td> --}}
                        </tr>
                    @empty
                        <tr>No Record Found</tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-4 py-3 bg-gray-50 border-t border-gray-300">
        </div>
    </div>
</div>