<div class="bg-white shadow-lg rounded-xl p-8 max-w-5xl mx-auto my-10 border border-gray-200">
    <!-- Header -->
    <div class="flex justify-between items-center mb-8 border-b pb-4">
        <div>
            <h1 class="text-2xl font-bold text-blue-700">Kitabiadda</h1>
            <p class="text-gray-600 text-sm">www.kitabiadda.com</p>
        </div>
        <div class="text-right">
            <h2 class="text-xl font-semibold text-gray-800">Invoice</h2>
            <p class="text-sm text-gray-600">Order #{{ $order->order_number }}</p>
            <p class="text-sm text-gray-600">Date: {{ $order->created_at->format('d M, Y') }}</p>
        </div>
    </div>

    <!-- Customer Details -->
    <div class="grid grid-cols-2 gap-8 mb-8">
        <div>
            <h3 class="font-semibold text-gray-800 mb-1">Billed To:</h3>
            <p class="text-gray-700">{{ $order->user->name }}</p>
            <p class="text-gray-600 text-sm">{{ $order->user->email }}</p>
        </div>
        <div>
            <h3 class="font-semibold text-gray-800 mb-1">Payment Details:</h3>
            <p class="text-gray-700">Payment Method:
                <span class="font-medium">{{ ucfirst($order->payment_method ?? 'N/A') }}</span>
            </p>
        </div>
    </div>

    <!-- Order Items Table -->
    <table class="min-w-full border border-gray-300 rounded-lg overflow-hidden">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border-b">#</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border-b">Book</th>
                <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700 border-b">Quantity</th>
                <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700 border-b">Price</th>
                <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700 border-b">Total</th>
            </tr>
        </thead>
        <tbody>
            @php $count = 1; @endphp
            @foreach ($order->orderItems as $item)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $count++ }}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $item->book->title ?? 'Unknown' }}</td>
                    <td class="px-4 py-3 text-sm text-center text-gray-700">{{ $item->quantity }}</td>
                    <td class="px-4 py-3 text-sm text-center text-gray-700">₹{{ number_format($item->book_price, 2) }}</td>
                    <td class="px-4 py-3 text-sm text-center text-gray-800 font-medium">
                        ₹{{ number_format($item->book_price * $item->quantity, 2) }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Summary Section -->
    @php
        // $subtotal = $order->orderItems->sum(fn($i) => $i->price * $i->quantity);
        $discount = $order->total_discount ?? 0;
        $couponDiscount = $order->coupon_discount ?? 0;
        $shipping = $order->shipping_charge ?? 0;
        $grandTotal = $subtotal - $discount - $couponDiscount + $shipping;
    @endphp

    <div class="flex justify-end mt-8">
        <div class="w-1/3">
            <div class="flex justify-between py-2">
                <span class="text-gray-600">Subtotal:</span>
                <span class="font-medium text-gray-800">₹{{ number_format($subtotal, 2) }}</span>
            </div>
            @if($discount > 0)
                <div class="flex justify-between py-2 text-green-600">
                    <span>Discount:</span>
                    <span>-₹{{ number_format($discount, 2) }}</span>
                </div>
            @endif
            @if($couponDiscount > 0)
                <div class="flex justify-between py-2 text-green-600">
                    <span>Coupon Discount:</span>
                    <span>-₹{{ number_format($couponDiscount, 2) }}</span>
                </div>
            @endif
            <div class="flex justify-between py-2">
                <span class="text-gray-600">Shipping:</span>
                <span class="text-gray-800">₹{{ number_format($order->shipping_charge, 2) }}</span>
            </div>
            <div class="border-t mt-3 pt-3 flex justify-between text-lg font-semibold text-blue-700">
                <span>Total:</span>
                <span>₹{{ number_format($total, 2) }}</span>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="mt-10 text-center text-gray-500 text-sm border-t pt-4">
        <p>Thank you for your order!</p>
        <p>For any support, contact:
            <a href="mailto:support@kitabiadda.com" class="text-blue-600">support@kitabiadda.com</a>
        </p>
    </div>
</div>
