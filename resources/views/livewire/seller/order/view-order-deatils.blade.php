<div class="min-h-screen bg-gray-50 py-6 px-4">
    <div class="max-w-6xl mx-auto">
        
        <!-- Header -->
        <div class="mb-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <h1 class="text-2xl text-gray-800">Order Details</h1>
                    <p class="text-gray-600 mt-1">Order #{{ $order->order_number }}</p>
                </div>
                
                <div class="flex flex-col sm:flex-row gap-3">
                    <a wire:navigate href="{{ route('seller.order.manage') }}" 
                       class="inline-flex items-center gap-2 px-4 py-2 border border-gray-300 text-gray-700 rounded hover:bg-gray-50 transition-colors">
                        Back to Orders
                    </a>
                    
                    <!-- Status Badge -->
                    <div class="inline-flex items-center gap-2 px-4 py-2 border rounded
                        @switch($order->status)
                            @case('pending') bg-yellow-50 border-yellow-300 text-yellow-800 @break
                            @case('processing') bg-blue-50 border-blue-300 text-blue-800 @break
                            @case('completed') bg-green-50 border-green-300 text-green-800 @break
                            @case('canceled') bg-red-50 border-red-300 text-red-800 @break
                        @endswitch">
                        {{ ucfirst($order->status) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Left Column - Order Items -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Order Items Card -->
                <div class="bg-white border border-gray-300 rounded">
                    <div class="px-4 py-3 border-b border-gray-300">
                        <h2 class="text-lg text-gray-800">Order Items</h2>
                    </div>
                    
                    <div class="p-4">
                        <div class="space-y-4">
                            @foreach($order->orderItems as $item)
                            <div class="flex items-start gap-4 py-4 border-b border-gray-300 last:border-b-0">
                                <!-- Book Image -->
                                <div class="flex-shrink-0 w-16 h-20 bg-gray-200 rounded border border-gray-300 flex items-center justify-center">
                                    @if($item->book && $item->book->cover_image)
                                        <img src="{{ asset('storage/' . $item->book->cover_image) }}" 
                                             alt="{{ $item->book_title }}" 
                                             class="w-full h-full object-cover rounded">
                                    @else
                                        <span class="text-gray-400">No Image</span>
                                    @endif
                                </div>
                                
                                <!-- Item Details -->
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-gray-800 truncate">{{ $item->book_title }}</h3>
                                    <p class="text-sm text-gray-600 mt-1">Quantity: {{ $item->quantity }}</p>
                                    <div class="flex items-center gap-2 mt-2">
                                        <span class="text-lg text-gray-800">
                                            ₹{{ number_format($item->book_price * $item->quantity, 2) }}
                                        </span>
                                        {{-- @if($item->book_discount > 0)
                                            <span class="text-sm text-green-600 line-through">
                                                ₹{{ number_format($item->book_price * $item->quantity, 2) }}
                                            </span>
                                        @endif --}}
                                    </div>
                                </div>
                                
                                <!-- Subtotal -->
                                <div class="text-right">
                                    <p class="text-gray-800">₹{{ number_format($item->book_price * $item->quantity, 2) }}</p>
                                    <p class="text-sm text-gray-500">each ₹{{ number_format($item->book_price, 2) }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Shipping Address Card -->
                <div class="bg-white border border-gray-300 rounded">
                    <div class="px-4 py-3 border-b border-gray-300">
                        <h2 class="text-lg text-gray-800">Shipping Address</h2>
                    </div>
                    
                    <div class="p-4">
                        @php
                            $shippingAddress = is_string($order->shipping_address) 
                                ? json_decode($order->shipping_address, true) 
                                : $order->shipping_address;
                        @endphp
                        
                        @if($shippingAddress)
                        <div class="space-y-2">
                            <p class="text-gray-800">{{ $shippingAddress['name'] ?? '' }}</p>
                            <p class="text-gray-700">{{ $shippingAddress['address_line1'] ?? '' }}</p>
                            @if(isset($shippingAddress['address_line2']) && $shippingAddress['address_line2'])
                                <p class="text-gray-700">{{ $shippingAddress['address_line2'] }}</p>
                            @endif
                            <p class="text-gray-700">
                                {{ $shippingAddress['city'] ?? '' }}, 
                                {{ $shippingAddress['state'] ?? '' }} - 
                                {{ $shippingAddress['pincode'] ?? '' }}
                            </p>
                            <p class="text-gray-700">{{ $shippingAddress['country'] ?? '' }}</p>
                            <p class="text-gray-700 mt-2">
                                Phone: {{ $shippingAddress['contact'] ?? '' }}
                            </p>
                        </div>
                        @else
                        <p class="text-gray-500">No shipping address provided</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column - Order Summary -->
            <div class="space-y-6">
                
                <!-- Order Summary Card -->
                <div class="bg-white border border-gray-300 rounded">
                    <div class="px-4 py-3 border-b border-gray-300">
                        <h2 class="text-lg text-gray-800">Order Summary</h2>
                    </div>
                    
                    <div class="p-4">
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="text-gray-800">₹{{ number_format($subtotal) }}</span>
                            </div>
                            
                            @if($order->total_discount > 0)
                            <div class="flex justify-between text-green-600">
                                <span>Discount</span>
                                <span>-₹{{ number_format($order->total_discount, 2) }}</span>
                            </div>
                            @endif
                            
                            @if($order->coupon_discount)
                            <div class="flex justify-between text-green-600">
                                <span>Coupon Discount</span>
                                <span>-₹{{ ($order->coupon_discount) }}</span>
                            </div>
                            @endif
                            
                            <div class="flex justify-between">
                                <span class="text-gray-600">Shipping</span>
                                <span class="text-gray-800">₹{{ number_format($order->shipping_charge, 2) }}</span>
                            </div>
                            
                            <div class="border-t border-gray-300 pt-3 mt-3">
                                <div class="flex justify-between text-lg">
                                    <span class="text-gray-800">Total Amount</span>
                                    <span class="text-blue-600">₹{{ number_format($total, 2) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Information Card -->
                <div class="bg-white border border-gray-300 rounded">
                    <div class="px-4 py-3 border-b border-gray-300">
                        <h2 class="text-lg text-gray-800">Order Information</h2>
                    </div>
                    
                    <div class="p-4 space-y-3">
                        <div>
                            <label class="text-sm text-gray-600 block">Order Number</label>
                            <p class="text-gray-800">{{ $order->order_number }}</p>
                        </div>
                        
                        <div>
                            <label class="text-sm text-gray-600 block">Order Date</label>
                            <p class="text-gray-800">{{ $order->created_at->format('M d, Y \a\t h:i A') }}</p>
                        </div>
                        
                        <div>
                            <label class="text-sm text-gray-600 block">Customer</label>
                            <p class="text-gray-800">{{ $order->user->name ?? 'N/A' }}</p>
                            <p class="text-sm text-gray-600">{{ $order->user->email ?? '' }}</p>
                        </div>
                        
                        @if($order->coupon)
                        <div>
                            <label class="text-sm text-gray-600 block">Coupon Used</label>
                            <p class="text-gray-800">{{ $order->coupon->code }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Order Actions Card -->
                <div class="bg-white border border-gray-300 rounded">
                    <div class="px-4 py-3 border-b border-gray-300">
                        <h2 class="text-lg text-gray-800">Update Status</h2>
                    </div>
                    
                    <div class="p-4">
                        <div class="grid grid-cols-2 gap-2">
                            <button wire:click="updateStatus('pending')" 
                                    class="px-3 py-2 text-sm border rounded text-center transition-colors
                                           {{ $order->status === 'pending' ? 'bg-yellow-100 border-yellow-300 text-yellow-800' : 'border-gray-300 hover:bg-gray-50' }}">
                                Pending
                            </button>
                            <button wire:click="updateStatus('processing')" 
                                    class="px-3 py-2 text-sm border rounded text-center transition-colors
                                           {{ $order->status === 'processing' ? 'bg-blue-100 border-blue-300 text-blue-800' : 'border-gray-300 hover:bg-gray-50' }}">
                                Processing
                            </button>
                            <button wire:click="updateStatus('completed')" 
                                    class="px-3 py-2 text-sm border rounded text-center transition-colors
                                           {{ $order->status === 'completed' ? 'bg-green-100 border-green-300 text-green-800' : 'border-gray-300 hover:bg-gray-50' }}">
                                Completed
                            </button>
                            <button wire:click="updateStatus('canceled')" 
                                    class="px-3 py-2 text-sm border rounded text-center transition-colors
                                           {{ $order->status === 'canceled' ? 'bg-red-100 border-red-300 text-red-800' : 'border-gray-300 hover:bg-gray-50' }}">
                                Canceled
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white border border-gray-300 rounded">
                    <div class="px-4 py-3 border-b border-gray-300">
                        <h2 class="text-lg text-gray-800">Quick Actions</h2>
                    </div>
                    
                    <div class="p-4">
                       <div class="flex flex-col sm:flex-row gap-3">
                            <!-- Print Invoice Button -->
                            <a 
                                wire:navigate 
                                href="{{ route('order-invoice', $order->id) }}" 
                                class="group flex items-center justify-center gap-2 w-full px-4 py-2.5 
                                    text-sm font-medium text-blue-600 bg-white border border-blue-600 
                                    rounded-lg hover:bg-blue-50 hover:border-blue-700 
                                    focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 
                                    transition-all duration-200"
                                aria-label="Print invoice for order"
                            >
                                <svg class="w-4 h-4 text-blue-600 group-hover:text-blue-700 transition-colors" 
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                        d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                </svg>
                                Print Invoice
                            </a>

                            <!-- Send Email Button -->
                            <a 
                                href="#" 
                                class="group flex items-center justify-center gap-2 w-full px-4 py-2.5 
                                    text-sm font-medium text-green-600 bg-white border border-green-600 
                                    rounded-lg hover:bg-green-50 hover:border-green-700 
                                    focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 
                                    transition-all duration-200"
                                aria-label="Send invoice via email">
                                <svg class="w-4 h-4 text-green-600 group-hover:text-green-700 transition-colors" 
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                Send Email
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>