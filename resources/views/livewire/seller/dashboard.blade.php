<div class="min-h-screen p-6">
    <div id="toast" class="fixed bottom-5 right-5 bg-white border shadow-lg rounded-lg p-4 hidden z-50">
    <p id="title" class="font-semibold text-gray-800"></p>
    <p id="body" class="text-sm text-gray-600"></p>
</div>
<audio id="sound" src="/sounds/Notificaion.mp3" preload="auto"></audio>

    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-[#19183B] flex items-center gap-3">
                <div class="w-12 h-12 bg-[#19183B] rounded-xl flex items-center justify-center">
                    <i class="fas fa-chart-line text-white text-lg"></i>
                </div>
                Seller Dashboard
            </h1>
            <p class="text-[#708993] text-base mt-2">Welcome back! Here's your bookstore performance overview</p>
        </div>

        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Books Card -->
            <div class="bg-white rounded-2xl border border-[#A1C2BD] p-6 shadow-sm hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-[#708993]">Total Books</p>
                        <h3 class="text-2xl font-bold text-[#19183B] mt-1">{{ $totalBooks }}</h3>
                        <p class="text-xs text-[#708993] mt-1">Available in your store</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                        <i class="fas fa-book-open text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <!-- Total Sold Books Card -->
            <div class="bg-white rounded-2xl border border-[#A1C2BD] p-6 shadow-sm hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-[#708993]">Books Sold</p>
                        <h3 class="text-2xl font-bold text-[#19183B] mt-1">{{ number_format($totalSoldBooks) }}</h3>
                        <p class="text-xs text-[#708993] mt-1">All time sales</p>
                    </div>
                    <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                        <i class="fas fa-shopping-cart text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <!-- Total Earnings Card -->
            <div class="bg-white rounded-2xl border border-[#A1C2BD] p-6 shadow-sm hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-[#708993]">Total Earnings</p>
                        <h3 class="text-2xl font-bold text-[#19183B] mt-1">₹{{ number_format($totalEarnings, 2) }}</h3>
                        <p class="text-xs text-[#708993] mt-1">Lifetime revenue</p>
                    </div>
                    <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center">
                        <i class="fas fa-rupee-sign text-purple-600 text-xl"></i>
                    </div>
                </div>
            </div>
            
            <!-- Pending Orders Card -->
            <div class="bg-white rounded-2xl border border-[#A1C2BD] p-6 shadow-sm hover:shadow-md transition-all duration-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-[#708993]">Pending Orders</p>
                        <h3 class="text-2xl font-bold text-[#19183B] mt-1">{{ $pendingOrders }}</h3>
                        <p class="text-xs text-[#708993] mt-1">Need your attention</p>
                    </div>
                    <div class="w-12 h-12 bg-yellow-50 rounded-xl flex items-center justify-center">
                        <i class="fas fa-clock text-yellow-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

     
        
        <!-- Recent Orders and Top Selling Books -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Recent Orders -->
            <div class="bg-white rounded-2xl border border-[#A1C2BD] p-6 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-[#19183B]">Recent Orders</h3>
                    <a wire:navigate href="{{ route('seller.order.manage') }}" class="text-sm text-[#19183B] hover:text-[#2a2852] font-medium flex items-center gap-1">
                        View All
                        <i class="fas fa-chevron-right text-xs"></i>
                    </a>
                </div>
                <div class="space-y-3">
                    @forelse($recentOrders as $order)
                    @php
                        // Filter order items that belong to this seller
                        $sellerOrderItems = $order->orderItems->filter(function($orderItem) {
                            return $orderItem->book && 
                                   $orderItem->book->bookVariants->contains('sold_by', auth()->id());
                        });
                        
                        $sellerTotal = $sellerOrderItems->sum('subtotal');
                    @endphp
                    <div class="flex items-center justify-between p-4 bg-[#F8FDFB] rounded-xl border border-[#A1C2BD]/50 transition-all hover:border-[#19183B] hover:shadow-sm">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-[#19183B] rounded-lg flex items-center justify-center">
                                <i class="fas fa-receipt text-white text-sm"></i>
                            </div>
                            <div>
                                <p class="font-medium text-[#19183B] text-sm">{{ $order->order_number }}</p>
                                <p class="text-xs text-[#708993]">
                                    {{ $sellerOrderItems->count() }} item{{ $sellerOrderItems->count() > 1 ? 's' : '' }} • 
                                    {{ $order->created_at->format('M j, g:i A') }}
                                </p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-[#19183B]">₹{{ number_format($sellerTotal, 2) }}</p>
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                    'processing' => 'bg-blue-100 text-blue-800 border-blue-200',
                                    'completed' => 'bg-green-100 text-green-800 border-green-200',
                                    'canceled' => 'bg-red-100 text-red-800 border-red-200'
                                ];
                            @endphp
                            <span class="inline-block px-2 py-1 text-xs {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800 border-gray-200' }} rounded-full border capitalize">
                                {{ $order->status }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8 text-[#708993]">
                        <i class="fas fa-inbox text-3xl mb-3 opacity-50"></i>
                        <p class="font-medium">No recent orders</p>
                        <p class="text-sm mt-1">Orders will appear here once customers start purchasing</p>
                    </div>
                    @endforelse
                </div>
            </div>
           <!-- Top Selling Books Section -->
<div class="bg-white rounded-2xl border border-[#A1C2BD] p-6 shadow-sm">
    <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-semibold text-[#19183B]">Top Selling Books</h3>
        <a wire:navigate href="{{ route('seller.books.list') }}" class="text-sm text-[#19183B] hover:text-[#2a2852] font-medium flex items-center gap-1">
            View All
            <i class="fas fa-chevron-right text-xs"></i>
        </a>
    </div>
    <div class="space-y-3">
        @forelse($topSellingBooks as $variant)
        <div class="flex items-center gap-4 p-4 bg-[#F8FDFB] rounded-xl border border-[#A1C2BD]/50 transition-all hover:border-[#19183B] hover:shadow-sm">
            <div class="w-12 h-16 bg-[#E7F2EF] rounded-lg flex items-center justify-center shadow-sm border border-[#A1C2BD]">
                @if($variant->book && $variant->book->primaryImage)
                    <img src="{{ $variant->book->primaryImage->image_path }}" alt="{{ $variant->book->title }}" class="w-full h-full object-cover rounded-lg">
                @else
                    <i class="fas fa-book text-[#708993]"></i>
                @endif
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-medium text-[#19183B] text-sm truncate">{{ $variant->book->title ?? 'Unknown Book' }}</p>
                <p class="text-xs text-[#708993] truncate">
                    {{ $variant->book->authors->first()->name ?? 'Unknown Author' }} • {{ ucfirst($variant->condition) }}
                </p>
                <div class="flex items-center gap-2 mt-1">
                    <span class="inline-flex items-center px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full font-medium">
                        <i class="fas fa-chart-line mr-1 text-xs"></i>
                        {{ $variant->total_sold ?? 0 }} sold
                    </span>
                    <span class="text-xs text-[#708993]">
                        ₹{{ number_format($variant->price, 2) }}
                    </span>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-8 text-[#708993]">
            <i class="fas fa-book-open text-3xl mb-3 opacity-50"></i>
            <p class="font-medium">No books sold yet</p>
            <p class="text-sm mt-1">Start adding books to see sales data</p>
        </div>
        @endforelse
    </div>
</div>
        </div>
        
        <!-- Out of Stock Books -->
        <div class="bg-white rounded-2xl border border-[#A1C2BD] p-6 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-[#19183B]">Books Currently Out of Stock</h3>
                <a wire:navigate href="{{ route('seller.books.list') }}" class="text-sm text-[#19183B] hover:text-[#2a2852] font-medium flex items-center gap-1">
                    Manage Stock
                    <i class="fas fa-chevron-right text-xs"></i>
                </a>
            </div>
            @if($outOfStockBooks->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($outOfStockBooks as $variant)
                <div class="p-4 bg-red-50 rounded-xl border border-red-200 transition-all hover:shadow-md group">
                    <div class="w-full h-32 bg-white rounded-lg flex items-center justify-center mb-3 shadow-sm border border-red-100">
                        @if($variant->book && $variant->book->primaryImage)
                            <img src="{{ $variant->book->primaryImage->image_path }}" alt="{{ $variant->book->title }}" class="w-full h-full object-cover rounded-lg">
                        @else
                            <i class="fas fa-book text-red-400 text-2xl"></i>
                        @endif
                    </div>
                    <p class="font-medium text-[#19183B] text-sm truncate mb-1">{{ $variant->book->title ?? 'Unknown Book' }}</p>
                    <p class="text-xs text-[#708993] mb-2 truncate">{{ $variant->book->authors->first()->name ?? 'Unknown Author' }}</p>
                    <p class="text-xs text-[#708993] mb-3">Condition: {{ ucfirst($variant->condition) }}</p>
                    <div class="flex justify-between items-center">
                        <span class="inline-flex items-center px-2 py-1 text-xs bg-red-100 text-red-800 rounded-full font-medium">
                            <i class="fas fa-exclamation-triangle mr-1 text-xs"></i>
                            Out of Stock
                        </span>
                        @if($variant->book)
                        <a wire:navigate href="{{ route('seller.books.edit', $variant->book->slug) }}" 
                           class="text-xs text-[#19183B] hover:text-[#2a2852] font-medium group-hover:underline">
                            Restock
                        </a>
                        @else
                        <span class="text-xs text-[#708993]">N/A</span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-8 text-[#708993]">
                <i class="fas fa-check-circle text-3xl mb-3 text-green-500"></i>
                <p class="font-medium">All books are in stock!</p>
                <p class="text-sm mt-1">Great job managing your inventory</p>
            </div>
            @endif
        </div>
    </div>
<script>
    const audio = document.getElementById('sound');
    const toast = document.getElementById('toast');
    const titleEl = document.getElementById('title');
    const bodyEl = document.getElementById('body');

    // Initialize Pusher
    const pusher = new Pusher('733dcbae2ffc0a35d30d', { cluster: 'ap2' });
    const channel = pusher.subscribe('seller-stock-alerts');

    channel.bind('stock-restocked', function(data) {
        titleEl.textContent = `${data.title} Restocked`;
        bodyEl.textContent = `By ${data.admin} • Author: ${data.author}`;

        toast.classList.remove('hidden');
        toast.classList.add('animate-fade-in-up');

        // Hide after 5 seconds
        setTimeout(() => {
            toast.classList.add('hidden');
        }, 5000);

        // Play notification sound
        audio.currentTime = 0;
        audio.play().catch(() => {});
    });
</script>


</div>

{{-- <!-- Alpine.js for dropdown functionality -->
<script src="//unpkg.com/alpinejs" defer></script> --}}