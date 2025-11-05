<div class="min-h-screen bg-gray-50 py-6 px-4">
    <div class="max-w-6xl mx-auto">
        
        <!-- Header -->
        <div class="mb-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <h1 class="text-2xl text-gray-800">Payment Details</h1>
                    <p class="text-gray-600 mt-1">Payment #{{ $payment->id }}</p>
                </div>
                
                <div class="flex flex-col sm:flex-row gap-3">
                    <a wire:navigate href="{{ route('seller.manage.payment') }}" 
                       class="inline-flex items-center gap-2 px-4 py-2 border border-gray-300 text-gray-700 rounded hover:bg-gray-50 transition-colors">
                        Back to Payments
                    </a>
                    
                    <!-- Status Badge -->
                    <div class="inline-flex items-center gap-2 px-4 py-2 border rounded
                        @switch($payment->payment_status)
                            @case('pending') bg-yellow-50 border-yellow-300 text-yellow-800 @break
                            @case('paid') bg-green-50 border-green-300 text-green-800 @break
                            @case('failed') bg-red-50 border-red-300 text-red-800 @break
                            @case('refunded') bg-blue-50 border-blue-300 text-blue-800 @break
                        @endswitch">
                        {{ ucfirst($payment->payment_status) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Left Column - Payment Details -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Payment Information Card -->
                <div class="bg-white border border-gray-300 rounded">
                    <div class="px-4 py-3 border-b border-gray-300">
                        <h2 class="text-lg text-gray-800">Payment Information</h2>
                    </div>
                    
                    <div class="p-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Basic Payment Details -->
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm text-gray-600 block mb-1">Payment ID</label>
                                    <p class="text-gray-800">#{{ $payment->id }}</p>
                                </div>
                                
                                <div>
                                    <label class="text-sm text-gray-600 block mb-1">Order Number</label>
                                    <p class="text-blue-600">
                                        @if($payment->order)
                                            {{ $payment->order->order_number }}
                                        @else
                                            N/A
                                        @endif
                                    </p>
                                </div>
                                
                                <div>
                                    <label class="text-sm text-gray-600 block mb-1">Payment Method</label>
                                    <p class="text-gray-800 capitalize">{{ $payment->payment_method }}</p>
                                </div>
                                
                                <div>
                                    <label class="text-sm text-gray-600 block mb-1">Currency</label>
                                    <p class="text-gray-800">{{ $payment->currency }}</p>
                                </div>
                            </div>
                            
                            <!-- Amount & Dates -->
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm text-gray-600 block mb-1">Amount</label>
                                    <p class="text-2xl text-green-600">
                                        ₹{{ number_format($payment->amount, 2) }}
                                    </p>
                                </div>
                                
                                <div>
                                    <label class="text-sm text-gray-600 block mb-1">Created Date</label>
                                    <p class="text-gray-800">{{ $payment->created_at->format('M d, Y \a\t h:i A') }}</p>
                                </div>
                                
                                @if($payment->payment_date)
                                <div>
                                    <label class="text-sm text-gray-600 block mb-1">Payment Date</label>
                                    <p class="text-gray-800">{{ $payment->payment_date->format('M d, Y \a\t h:i A') }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Razorpay Details Card -->
                @if($payment->razorpay_payment_id || $payment->razorpay_order_id)
                <div class="bg-white border border-gray-300 rounded">
                    <div class="px-4 py-3 border-b border-gray-300">
                        <h2 class="text-lg text-gray-800">Razorpay Details</h2>
                    </div>
                    
                    <div class="p-4">
                        <div class="space-y-3">
                            @if($payment->razorpay_payment_id)
                            <div>
                                <label class="text-sm text-gray-600 block mb-1">Payment ID</label>
                                <p class="text-sm bg-gray-50 p-2 rounded border border-gray-300">
                                    {{ $payment->razorpay_payment_id }}
                                </p>
                            </div>
                            @endif
                            
                            @if($payment->razorpay_order_id)
                            <div>
                                <label class="text-sm text-gray-600 block mb-1">Order ID</label>
                                <p class="text-sm bg-gray-50 p-2 rounded border border-gray-300">
                                    {{ $payment->razorpay_order_id }}
                                </p>
                            </div>
                            @endif
                            
                            @if($payment->razorpay_signature)
                            <div>
                                <label class="text-sm text-gray-600 block mb-1">Signature</label>
                                <p class="text-sm bg-gray-50 p-2 rounded border border-gray-300 break-all">
                                    {{ $payment->razorpay_signature }}
                                </p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                <!-- Order Summary Card -->
                @if($payment->order)
                <div class="bg-white border border-gray-300 rounded">
                    <div class="px-4 py-3 border-b border-gray-300">
                        <h2 class="text-lg text-gray-800">Order Summary</h2>
                    </div>
                    
                    <div class="p-4">
                        <div class="space-y-3">
                            <!-- Customer Info -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div>
                                    <label class="text-sm text-gray-600 block mb-1">Customer</label>
                                    <p class="text-gray-800">{{ $payment->order->user->name ?? 'N/A' }}</p>
                                    <p class="text-sm text-gray-600">{{ $payment->order->user->email ?? '' }}</p>
                                </div>
                                
                                <div>
                                    <label class="text-sm text-gray-600 block mb-1">Order Total</label>
                                    <p class="text-lg text-gray-800">₹{{ number_format($payment->order->total_amount, 2) }}</p>
                                </div>
                            </div>
                            
                            <!-- Order Items -->
                            <div>
                                <label class="text-sm text-gray-600 block mb-2">Items</label>
                                <div class="space-y-2">
                                    @foreach($payment->order->orderItems as $item)
                                    <div class="flex justify-between items-center py-2 border-b border-gray-300 last:border-b-0">
                                        <div class="flex-1">
                                            <p class="text-gray-800">{{ $item->book_title }}</p>
                                            <p class="text-sm text-gray-600">Qty: {{ $item->quantity }} × ₹{{ number_format($item->book_price, 2) }}</p>
                                        </div>
                                        <span class="text-gray-800">₹{{ number_format($item->subtotal, 2) }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Notes Card -->
                @if($payment->notes)
                <div class="bg-white border border-gray-300 rounded">
                    <div class="px-4 py-3 border-b border-gray-300">
                        <h2 class="text-lg text-gray-800">Notes</h2>
                    </div>
                    
                    <div class="p-4">
                        <p class="text-gray-700 whitespace-pre-wrap">{{ $payment->notes }}</p>
                    </div>
                </div>
                @endif
            </div>

            <!-- Right Column - Actions & Status -->
            <div class="space-y-6">
                
                <!-- Payment Status Card -->
                <div class="bg-white border border-gray-300 rounded">
                    <div class="px-4 py-3 border-b border-gray-300">
                        <h2 class="text-lg text-gray-800">Payment Status</h2>
                    </div>
                    
                    <div class="p-4">
                        <div class="space-y-2">
                            <button wire:click="updateStatus('pending')" 
                                    class="w-full flex items-center justify-between px-3 py-2 border rounded text-left transition-colors
                                           {{ $payment->payment_status === 'pending' ? 'bg-yellow-50 border-yellow-300' : 'border-gray-300 hover:bg-gray-50' }}">
                                <div>
                                    <p class="text-gray-800">Pending</p>
                                    <p class="text-xs text-gray-500">Payment initiated</p>
                                </div>
                                @if($payment->payment_status === 'pending')
                                <span class="text-yellow-600">✓</span>
                                @endif
                            </button>
                            
                            <button wire:click="updateStatus('paid')" 
                                    class="w-full flex items-center justify-between px-3 py-2 border rounded text-left transition-colors
                                           {{ $payment->payment_status === 'paid' ? 'bg-green-50 border-green-300' : 'border-gray-300 hover:bg-gray-50' }}">
                                <div>
                                    <p class="text-gray-800">Paid</p>
                                    <p class="text-xs text-gray-500">Payment successful</p>
                                </div>
                                @if($payment->payment_status === 'paid')
                                <span class="text-green-600">✓</span>
                                @endif
                            </button>
                            
                            <button wire:click="updateStatus('failed')" 
                                    class="w-full flex items-center justify-between px-3 py-2 border rounded text-left transition-colors
                                           {{ $payment->payment_status === 'failed' ? 'bg-red-50 border-red-300' : 'border-gray-300 hover:bg-gray-50' }}">
                                <div>
                                    <p class="text-gray-800">Failed</p>
                                    <p class="text-xs text-gray-500">Payment failed</p>
                                </div>
                                @if($payment->payment_status === 'failed')
                                <span class="text-red-600">✓</span>
                                @endif
                            </button>
                            
                            <button wire:click="updateStatus('refunded')" 
                                    class="w-full flex items-center justify-between px-3 py-2 border rounded text-left transition-colors
                                           {{ $payment->payment_status === 'refunded' ? 'bg-blue-50 border-blue-300' : 'border-gray-300 hover:bg-gray-50' }}">
                                <div>
                                    <p class="text-gray-800">Refunded</p>
                                    <p class="text-xs text-gray-500">Amount refunded</p>
                                </div>
                                @if($payment->payment_status === 'refunded')
                                <span class="text-blue-600">✓</span>
                                @endif
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions Card -->
                <div class="bg-white border border-gray-300 rounded">
                    <div class="px-4 py-3 border-b border-gray-300">
                        <h2 class="text-lg text-gray-800">Quick Actions</h2>
                    </div>
                    
                    <div class="p-4 space-y-2">
                        <button class="w-full px-3 py-2 border border-blue-600 text-blue-600 rounded hover:bg-blue-50 transition-colors">
                            Generate Receipt
                        </button>
                        
                        @if($payment->payment_status === 'paid')
                        <button class="w-full px-3 py-2 border border-orange-600 text-orange-600 rounded hover:bg-orange-50 transition-colors">
                            Process Refund
                        </button>
                        @endif
                        
                        <button class="w-full px-3 py-2 border border-gray-600 text-gray-600 rounded hover:bg-gray-50 transition-colors">
                            Send Receipt
                        </button>
                    </div>
                </div>

                <!-- Timeline Card -->
                <div class="bg-white border border-gray-300 rounded">
                    <div class="px-4 py-3 border-b border-gray-300">
                        <h2 class="text-lg text-gray-800">Payment Timeline</h2>
                    </div>
                    
                    <div class="p-4">
                        <div class="space-y-3">
                            <div class="flex items-start gap-3">
                                <div class="w-2 h-2 bg-green-500 rounded-full mt-2"></div>
                                <div class="flex-1">
                                    <p class="text-gray-800">Payment Created</p>
                                    <p class="text-sm text-gray-500">{{ $payment->created_at->format('M d, Y h:i A') }}</p>
                                </div>
                            </div>
                            
                            @if($payment->payment_date)
                            <div class="flex items-start gap-3">
                                <div class="w-2 h-2 bg-green-500 rounded-full mt-2"></div>
                                <div class="flex-1">
                                    <p class="text-gray-800">Payment Completed</p>
                                    <p class="text-sm text-gray-500">{{ $payment->payment_date->format('M d, Y h:i A') }}</p>
                                </div>
                            </div>
                            @endif
                            
                            <div class="flex items-start gap-3">
                                <div class="w-2 h-2 bg-gray-300 rounded-full mt-2"></div>
                                <div class="flex-1">
                                    <p class="text-gray-800">Last Updated</p>
                                    <p class="text-sm text-gray-500">{{ $payment->updated_at->format('M d, Y h:i A') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>