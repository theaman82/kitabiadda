<div class="min-h-screen bg-gray-50 py-8 px-4 print:bg-white print:py-0 print:px-0" x-data x-on:print-receipt.window="window.print()">
    <!-- Error Message -->
    @if($error)
    <div class="max-w-4xl mx-auto mb-6">
        <div class="bg-red-50 border border-red-200 rounded-lg p-6">
            <div class="flex items-center gap-3">
                <i class="fas fa-exclamation-triangle text-red-500 text-xl"></i>
                <div>
                    <h3 class="text-red-800 font-semibold">Error Loading Order</h3>
                    <p class="text-red-600 mt-1">{{ $error }}</p>
                </div>
            </div>
            <div class="mt-4">
                <a wire:navigate href="{{ route('seller.order.manage') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    <i class="fas fa-arrow-left"></i>
                    Back to Orders
                </a>
            </div>
        </div>
    </div>
    @endif

    @if(!$error && $order)
    <!-- Print Controls -->
    <div class="max-w-4xl mx-auto mb-6 print:hidden">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Order Receipt</h1>
                    <p class="text-gray-600">Order #{{ $order->order_number }}</p>
                    <p class="text-sm text-blue-600 mt-1">
                        Showing {{ $sellerItems->count() }} of {{ $order->orderItems->count() }} items (Your items only)
                    </p>
                </div>
                <div class="flex gap-3">
                    <a wire:navigate href="{{ route('seller.view.order', $order->id) }}" 
                       class="inline-flex items-center gap-2 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fas fa-arrow-left"></i>
                        Back to Order
                    </a>
                    <button onclick="window.print()" 
                            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-print"></i>
                        Print Receipt
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Receipt Content -->
    <div class="max-w-4xl mx-auto bg-white shadow-lg rounded-lg border border-gray-200 print:shadow-none print:border-0">
        
        <!-- Receipt Header -->
        <div class="border-b border-gray-200 p-8 print:p-6">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
                <div class="flex-1">
                    <div class="flex items-center gap-4 mb-4">
                        <!-- Your Logo Here -->
                        <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-lg">KB</span>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Kitabiadda</h1>
                            <p class="text-gray-600">Books & Knowledge Store</p>
                        </div>
                    </div>
                    <div class="text-sm text-gray-600">
                        <p>Seller Receipt</p>
                        <p class="text-xs mt-1">Generated on: {{ now()->format('M d, Y \a\t h:i A') }}</p>
                    </div>
                </div>
                
                <div class="text-right">
                    <h2 class="text-2xl font-bold text-gray-900">RECEIPT</h2>
                    <p class="text-gray-600 mt-1">Order #{{ $order->order_number }}</p>
                    <div class="mt-2 inline-flex items-center gap-2 px-3 py-1 rounded-full text-sm font-medium
                        @switch($order->status)
                            @case('pending') bg-yellow-100 text-yellow-800 @break
                            @case('processing') bg-blue-100 text-blue-800 @break
                            @case('completed') bg-green-100 text-green-800 @break
                            @case('canceled') bg-red-100 text-red-800 @break
                        @endswitch">
                        {{ ucfirst($order->status) }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Order & Seller Information -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 p-8 print:p-6 print:gap-6 border-b border-gray-200">
            <!-- Order Information -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Information</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Order Number:</span>
                        <span class="font-medium text-gray-900">{{ $order->order_number }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Order Date:</span>
                        <span class="font-medium text-gray-900">{{ $order->created_at->format('M d, Y \a\t h:i A') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Payment Status:</span>
                        <span class="font-medium text-green-600">Paid</span>
                    </div>
                    @if($order->coupon)
                    <div class="flex justify-between">
                        <span class="text-gray-600">Coupon Used:</span>
                        <span class="font-medium text-gray-900">{{ $order->coupon->coupon_code }}</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Seller Information -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Seller Information</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Seller Name:</span>
                        <span class="font-medium text-gray-900">{{ auth()->user()->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Seller Email:</span>
                        <span class="font-medium text-gray-900">{{ auth()->user()->email }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Items Sold:</span>
                        <span class="font-medium text-gray-900">{{ $sellerItems->count() }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer & Shipping Information -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 p-8 print:p-6 print:gap-6 border-b border-gray-200">
            <!-- Customer Information -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Customer Information</h3>
                <div class="space-y-2">
                    <p class="font-medium text-gray-900">{{ $order->user->name ?? 'N/A' }}</p>
                    <p class="text-gray-600">{{ $order->user->email ?? 'N/A' }}</p>
                    <p class="text-gray-600">Customer ID: {{ $order->user->id ?? 'N/A' }}</p>
                </div>
            </div>

            <!-- Shipping Address -->
            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Shipping Address</h3>
                @php
                    $shippingAddress = is_string($order->shipping_address) 
                        ? json_decode($order->shipping_address, true) 
                        : $order->shipping_address;
                @endphp
                
                @if($shippingAddress)
                <div class="space-y-2">
                    <p class="font-medium text-gray-900">{{ $shippingAddress['name'] ?? '' }}</p>
                    <p class="text-gray-600">{{ $shippingAddress['address_line1'] ?? '' }}</p>
                    @if(isset($shippingAddress['address_line2']) && $shippingAddress['address_line2'])
                        <p class="text-gray-600">{{ $shippingAddress['address_line2'] }}</p>
                    @endif
                    <p class="text-gray-600">
                        {{ $shippingAddress['city'] ?? '' }}, 
                        {{ $shippingAddress['state'] ?? '' }} - 
                        {{ $shippingAddress['pincode'] ?? '' }}
                    </p>
                    <p class="text-gray-600">{{ $shippingAddress['country'] ?? '' }}</p>
                    <p class="text-gray-600 mt-2">
                        <i class="fas fa-phone mr-2"></i>
                        {{ $shippingAddress['contact'] ?? '' }}
                    </p>
                </div>
                @else
                <p class="text-gray-500">No shipping address provided</p>
                @endif
            </div>
        </div>

        <!-- Order Items -->
        <div class="p-8 print:p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Order Items (Your Products)</h3>
            
            @if($sellerItems->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="text-left py-3 font-semibold text-gray-900">Product</th>
                            <th class="text-center py-3 font-semibold text-gray-900">Price</th>
                            <th class="text-center py-3 font-semibold text-gray-900">Qty</th>
                            <th class="text-center py-3 font-semibold text-gray-900">Discount</th>
                            <th class="text-right py-3 font-semibold text-gray-900">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sellerItems as $item)
                        <tr class="border-b border-gray-100">
                            <td class="py-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-16 bg-gray-100 rounded border flex-shrink-0 flex items-center justify-center">
                                        @if($item->book && $item->book->images && $item->book->images->count() > 0)
                                            @php
                                                $primaryImage = $item->book->images->where('is_primary', true)->first();
                                                $firstImage = $item->book->images->first();
                                                $image = $primaryImage ?? $firstImage;
                                            @endphp
                                            <img src="{{ $image->image_path }}" 
                                                 alt="{{ $item->book_title }}" 
                                                 class="w-full h-full object-cover rounded">
                                        @else
                                            <span class="text-gray-400 text-xs">No Image</span>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $item->book_title }}</p>
                                        @if($item->book && $item->book->authors && $item->book->authors->count() > 0)
                                            <p class="text-sm text-gray-600 mt-1">
                                                By {{ $item->book->authors->pluck('name')->join(', ') }}
                                            </p>
                                        @endif
                                        <p class="text-xs text-gray-500 mt-1">
                                            SKU: {{ $item->book->bookVariants->first()->sku ?? 'N/A' }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 text-center">
                                <p class="text-gray-900">₹{{ number_format($item->book_price, 2) }}</p>
                            </td>
                            <td class="py-4 text-center">
                                <p class="text-gray-900">{{ $item->quantity }}</p>
                            </td>
                            <td class="py-4 text-center">
                                <p class="text-green-600">-₹{{ number_format(($item->book_discount ?? 0) * $item->quantity, 2) }}</p>
                            </td>
                            <td class="py-4 text-right">
                                <p class="font-semibold text-gray-900">₹{{ number_format($item->subtotal ?? ($item->book_price * $item->quantity), 2) }}</p>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-exclamation-circle text-3xl mb-2"></i>
                <p>No items found that belong to you in this order</p>
            </div>
            @endif
        </div>

        <!-- Payment Summary -->
        <div class="p-8 print:p-6">
            <div class="max-w-md ml-auto">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Payment Summary</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal (Your Items):</span>
                        <span class="text-gray-900">₹{{ number_format($sellerSubtotal, 2) }}</span>
                    </div>
                    
                    @if($order->total_discount > 0)
                    <div class="flex justify-between text-green-600">
                        <span>Discount:</span>
                        <span>-₹{{ number_format(($order->total_discount * ($sellerItems->sum('quantity') / $order->orderItems->sum('quantity'))), 2) }}</span>
                    </div>
                    @endif
                    
                    @if($order->coupon_discount)
                    <div class="flex justify-between text-green-600">
                        <span>Coupon Discount:</span>
                        <span>-₹{{ number_format(($order->coupon_discount * ($sellerItems->sum('quantity') / $order->orderItems->sum('quantity'))), 2) }}</span>
                    </div>
                    @endif
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Shipping:</span>
                        <span class="text-gray-900">₹{{ number_format(($order->shipping_charge * ($sellerItems->sum('quantity') / $order->orderItems->sum('quantity'))), 2) }}</span>
                    </div>
                    
                    <div class="border-t border-gray-200 pt-3 mt-3">
                        <div class="flex justify-between text-lg font-bold">
                            <span class="text-gray-900">Your Total:</span>
                            <span class="text-blue-600">₹{{ number_format($sellerTotal, 2) }}</span>
                        </div>
                    </div>

                    <!-- Order Total Comparison -->
                    <div class="text-xs text-gray-500 border-t pt-2 mt-2">
                        <p>Full order total: ₹{{ number_format($order->total_amount, 2) }}</p>
                        <p>Your share: {{ $order->total_amount > 0 ? number_format(($sellerTotal / $order->total_amount) * 100, 1) : 0 }}%</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Receipt Footer -->
        <div class="border-t border-gray-200 p-8 print:p-6 bg-gray-50 print:bg-white">
            <div class="text-center">
                <p class="text-gray-600 mb-2">Thank you for selling with Kitabiadda!</p>
                <p class="text-sm text-gray-500">
                    This is a computer-generated receipt. No signature is required.
                </p>
                <p class="text-sm text-gray-500 mt-2">
                    Order ID: {{ $order->id }} | Receipt Generated: {{ now()->format('Y-m-d H:i:s') }}
                </p>
            </div>
        </div>
    </div>
    @endif
</div>