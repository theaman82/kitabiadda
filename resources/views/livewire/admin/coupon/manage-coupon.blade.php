<div class="p-6">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl text-gray-800">Manage Coupons</h1>
        <p class="text-gray-600">Create and manage discount coupons</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-sm text-gray-600">Total Coupons</p>
            <p class="text-2xl text-gray-800 mt-1">{{ $totalCoupons }}</p>
        </div>

        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-sm text-gray-600">Active Coupons</p>
            <p class="text-2xl text-gray-800 mt-1">{{ $activeCoupons }}</p>
        </div>

        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-sm text-gray-600">Expired Coupons</p>
            <p class="text-2xl text-gray-800 mt-1">{{ $expiredCoupons }}</p>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="bg-white border border-gray-300 rounded mb-6">
        <div class="p-4 border-b border-gray-300">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex flex-col md:flex-row gap-4 flex-1">
                    <!-- Search -->
                    <div class="flex-1 md:max-w-xs">
                        <input type="text" wire:model.live="search" placeholder="Search coupon code..."
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    </div>

                    <!-- Status Filter -->
                    <select wire:model.live="statusFilter"
                        class="px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <option value="">All Status</option>
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>

                    <!-- Discount Type Filter -->
                    <select wire:model.live="discountTypeFilter"
                        class="px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <option value="">All Types</option>
                        <option value="percentage">Percentage</option>
                        <option value="fixed">Fixed Amount</option>
                        <option value="freeShipping">Free Shipping</option>
                    </select>

                    <!-- Per Page -->
                    <select wire:model.live="perPage"
                        class="px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <option value="10">10 per page</option>
                        <option value="25">25 per page</option>
                        <option value="50">50 per page</option>
                    </select>
                </div>

                <!-- Create New Button -->
                <button wire:click="$dispatch('toggleModal')"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition-colors">
                    Create New
                </button>
            </div>
        </div>

        <!-- Coupons Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Code</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Discount</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Min. Purchase</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Validity</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Status</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-300">
                    @forelse($coupons as $coupon)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-800">{{ $coupon->coupon_code }}</div>
                                <div class="text-xs text-gray-500 capitalize">{{ $coupon->discount_type }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-800">
                                    @if ($coupon->discount_type === 'percentage')
                                        {{ $coupon->discount_value }}%
                                    @elseif($coupon->discount_type === 'fixed')
                                        ₹{{ number_format($coupon->discount_value, 2) }}
                                    @else
                                        Free Shipping
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                ₹{{ number_format($coupon->minimum_purchase_amount, 2) }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-800">
                                    {{ $coupon->start_date }}
                                </div>
                                <div class="text-sm text-gray-500">
                                    to {{ $coupon->expiration_date }}
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" 
                                               wire:click="toggleStatus('{{ $coupon->id }}')"
                                               class="sr-only peer" 
                                               {{ $coupon->status ? 'checked' : '' }}
                                               wire:loading.attr="disabled">
                                        <div class="w-11 h-6 bg-gray-300 rounded-full peer peer-focus:outline-none peer-checked:bg-green-500 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all transition-colors duration-300 peer-checked:after:translate-x-full"></div>
                                    </label>
                                    <span class="text-sm text-gray-600">
                                        {{ $coupon->status ? 'Active' : 'Inactive' }}
                                    </span>
                                    <span wire:loading wire:target="toggleStatus('{{ $coupon->id }}')" class="text-gray-500">
                                        ...
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <!-- Edit Button -->
                                    <button wire:click="$dispatch('toggleModal', { id: {{ $coupon->id }} })" 
                                            class="px-2 py-1 text-xs text-blue-600 bg-blue-50 rounded border border-blue-200 hover:bg-blue-100 transition-colors">
                                        Edit
                                    </button>

                                    <!-- Delete Button -->
                                    <button wire:click="confirmDelete({{ $coupon->id }})"
                                            class="px-2 py-1 text-xs text-red-600 bg-red-50 rounded border border-red-200 hover:bg-red-100 transition-colors">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center">
                                <div class="text-gray-500">
                                    <p class="text-lg text-gray-800">No coupons found</p>
                                    <p class="text-sm mt-1">Get started by creating a new coupon.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-4 py-3 bg-gray-50 border-t border-gray-300">
            {{ $coupons->links() }}
        </div>
    </div>

    @livewire('admin.coupon.add-coupon')
    @livewire('admin.component.delete-modal')
</div>