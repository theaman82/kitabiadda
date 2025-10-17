<div>
    @if ($showModal)
        <div class="fixed inset-0 bg-gray-800 bg-opacity-60 flex items-center justify-center z-50 px-4">
            <div class="w-full max-w-lg bg-white p-6 rounded-lg border border-gray-300 shadow-lg">

                <!-- Header -->
                <div class="flex items-center justify-between mb-5 pb-3 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">
                        {{ $couponId ? 'Edit Coupon' : 'Create New Coupon' }}
                    </h3>
                    <button 
                        type="button" 
                        wire:click="toggleModal"
                        class="text-gray-500 hover:text-gray-800 focus:outline-none"
                    >✕</button>
                </div>

                @if (session('success'))
                    <div class="bg-green-100 text-green-700 p-3 mb-4 rounded-lg text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <form wire:submit="save" class="space-y-5">

                    <!-- Coupon Code and Discount Type -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="coupon_code" class="block text-sm font-medium text-gray-700 mb-2">
                                Coupon Code <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="coupon_code" 
                                wire:model.live="coupon_code"
                                class="w-full p-3 border border-gray-300 rounded-lg text-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                placeholder="Enter coupon code"
                            >
                            @error('coupon_code')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="discount_type" class="block text-sm font-medium text-gray-700 mb-2">
                                Discount Type <span class="text-red-500">*</span>
                            </label>
                            <select 
                                id="discount_type" 
                                wire:model.live="discount_type"
                                class="w-full p-3 border border-gray-300 rounded-lg text-gray-800 bg-white focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                            >
                                <option value="">Select Discount Type</option>
                                <option value="percentage">Percentage</option>
                                <option value="fixed">Fixed Amount</option>
                                <option value="freeShipping">Free Shipping</option>
                            </select>
                            @error('discount_type')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Discount Value -->
                    @if($discount_type !== 'freeShipping')
                        <div>
                            <label for="discount_value" class="block text-sm font-medium text-gray-700 mb-2">
                                Discount Value <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="number" 
                                id="discount_value" 
                                wire:model="discount_value"
                                class="w-full p-3 border border-gray-300 rounded-lg text-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                placeholder="{{ $discount_type === 'percentage' ? 'Enter percentage (e.g., 10)' : 'Enter fixed amount' }}"
                                step="{{ $discount_type === 'percentage' ? '0.01' : '1' }}"
                                min="0"
                                {{ $discount_type === 'percentage' ? 'max=100' : '' }}
                            >
                            @error('discount_value')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                            @if($discount_type === 'percentage')
                                <p class="text-xs text-gray-500 mt-1">Enter percentage value (0–100)</p>
                            @endif
                        </div>
                    @endif

                    <!-- Minimum Purchase & Start Date -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="minimum_purchase_amount" class="block text-sm font-medium text-gray-700 mb-2">
                                Minimum Purchase Amount <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="number" 
                                id="minimum_purchase_amount" 
                                wire:model="minimum_purchase_amount"
                                class="w-full p-3 border border-gray-300 rounded-lg text-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                placeholder="Enter amount"
                                step="0.01"
                                min="0"
                            >
                            @error('minimum_purchase_amount')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="start_date" class="block text-sm font-medium text-gray-700 mb-2">
                                Start Date <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="date"
                                id="start_date" 
                                wire:model="start_date"
                                class="w-full p-3 border border-gray-300 rounded-lg text-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                min="{{ date('Y-m-d') }}"
                            >
                            @error('start_date')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Expiration Date -->
                    <div>
                        <label for="expiration_date" class="block text-sm font-medium text-gray-700 mb-2">
                            Expiration Date <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="date"
                            id="expiration_date" 
                            wire:model="expiration_date"
                            class="w-full p-3 border border-gray-300 rounded-lg text-gray-800 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                            min="{{ $start_date ? date('Y-m-d', strtotime($start_date . ' +1 day')) : date('Y-m-d', strtotime('+1 day')) }}"
                        >
                        @error('expiration_date')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="flex items-center">
                        <input 
                            type="checkbox" 
                            wire:model="status"
                            class="rounded border-gray-400 text-blue-600 focus:ring-blue-500"
                        >
                        <label class="ml-2 text-sm font-medium text-gray-700">Active Coupon</label>
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-end space-x-3 pt-4 mt-4 border-t border-gray-200">
                        <button 
                            type="button" 
                            wire:click="toggleModal"
                            class="px-5 py-2.5 bg-gray-300 text-gray-800 rounded-lg hover:bg-gray-400 transition text-sm font-medium"
                        >
                            Cancel
                        </button>
                        <button 
                            type="submit" 
                            class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-sm font-medium"
                        >
                            Save Coupon
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
