<div class="min-h-screen bg-gray-50">
   
<div id="toast" class="fixed bottom-5 right-5 bg-white border shadow-lg rounded-lg p-4 hidden z-50">
    <p id="title" class="font-semibold text-gray-800"></p>
    <p id="body" class="text-sm text-gray-600"></p>
</div>
<audio id="sound" src="/sounds/Notificaion.mp3" preload="auto"></audio>

    <!-- Main Content -->
    <div class="">
        <!-- Stats Overview -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Books Card -->
            <div class="bg-white rounded  border border-gray-100 p-6 border border-gray-300 transition-all ">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Books</p>
                        <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $totalBooks }}</h3>
                        <p class="text-xs text-gray-500 mt-1">Available in your store</p>
                    </div>
                    <div class="p-3 bg-blue-50 rounded-lg">
                        <i class="fas fa-book text-blue-500 text-xl"></i>
                    </div>
                </div>
               
            </div>
            
            <!-- Total Sold Books Card -->
            <div class="bg-white rounded border border-gray-300 p-6 transition-all ">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Books Sold</p>
                        <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ number_format($totalSoldBooks) }}</h3>
                        <p class="text-xs text-gray-500 mt-1">All time sales</p>
                    </div>
                    <div class="p-3 bg-green-50 rounded-lg">
                        <i class="fas fa-shopping-cart text-green-500 text-xl"></i>
                    </div>
                </div>
             
            </div>
            
            <!-- Total Earnings Card -->
            <div class="bg-white rounded border border-gray-300 p-6 transition-all ">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Earnings</p>
                        <h3 class="text-2xl font-bold text-gray-800 mt-1">₹{{ number_format($totalEarnings, 2) }}</h3>
                        <p class="text-xs text-gray-500 mt-1">Lifetime revenue</p>
                    </div>
                    <div class="p-3 bg-purple-50 rounded-lg">
                        <i class="fas fa-dollar-sign text-purple-500 text-xl"></i>
                    </div>
                </div>
               
            </div>
            
            <!-- Pending Orders Card -->
            <div class="bg-white rounded border border-gray-300 p-6 transition-all ">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Pending Orders</p>
                        <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $pendingOrders }}</h3>
                        <p class="text-xs text-gray-500 mt-1">Need your attention</p>
                    </div>
                    <div class="p-3 bg-yellow-50 rounded-lg">
                        <i class="fas fa-clock text-yellow-500 text-xl"></i>
                    </div>
                </div>
               
            </div>
        </div>
       
        
        <!-- Recent Orders and Top Selling Books -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            <!-- Recent Orders -->
            <div class="bg-white rounded border border-gray-300 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-800">Recent Orders</h3>
                    <a href="#" class="text-sm text-blue-600 hover:text-blue-800 font-medium flex items-center">
                        View All
                        <i class="fas fa-chevron-right ml-1 text-xs"></i>
                    </a>
                </div>
                <div class="space-y-4">
                    @forelse($recentOrders as $order)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg transition-all hover:bg-gray-100">
                        <div>
                            <p class="font-medium text-gray-800">{{ $order->order_number }}</p>
                            <p class="text-xs text-gray-500">
                                {{ $order->orderItems->count() }} book{{ $order->orderItems->count() > 1 ? 's' : '' }} • 
                                {{ $order->created_at->format('M j, Y g:i A') }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="font-medium text-gray-800">₹{{ number_format($order->total_amount, 2) }}</p>
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'processing' => 'bg-blue-100 text-blue-800',
                                    'completed' => 'bg-green-100 text-green-800',
                                    'canceled' => 'bg-red-100 text-red-800'
                                ];
                            @endphp
                            <span class="inline-block px-2 py-1 text-xs {{ $statusColors[$order->status] }} rounded-full capitalize">
                                {{ $order->status }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-inbox text-3xl mb-2"></i>
                        <p>No recent orders</p>
                    </div>
                    @endforelse
                </div>
            </div>
            
            <!-- Top Selling Books -->
            <div class="bg-white rounded border border-gray-300 p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-800">Top Selling Books</h3>
                    <a href="#" class="text-sm text-blue-600 hover:text-blue-800 font-medium flex items-center">
                        View All
                        <i class="fas fa-chevron-right ml-1 text-xs"></i>
                    </a>
                </div>
                <div class="space-y-4">
                    @forelse($topSellingBooks as $book)
                    <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg transition-all hover:bg-gray-100">
                        <div class="w-12 h-16 bg-gradient-to-br from-blue-100 to-blue-200 rounded flex items-center justify-center ">
                            <i class="fas fa-book text-blue-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800 truncate">{{ $book->title }}</p>
                            <p class="text-xs text-gray-500">{{ $book->author->name ?? 'Unknown Author' }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-medium text-gray-800">{{ $book->total_sold }} sold</p>
                            <div class="flex items-center text-yellow-400 text-xs">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= 4)
                                        <i class="fas fa-star"></i>
                                    @else
                                        <i class="fas fa-star-half-alt"></i>
                                    @endif
                                @endfor
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-book-open text-3xl mb-2"></i>
                        <p>No books sold yet</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
        
        <!-- Out of Stock Books -->
        <div class="bg-white rounded border border-gray-300 p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-800">Books Currently Out of Stock</h3>
                <a href="#" class="text-sm text-blue-600 hover:text-blue-800 font-medium flex items-center">
                    Restock All
                    <i class="fas fa-chevron-right ml-1 text-xs"></i>
                </a>
            </div>
            @if($outOfStockBooks->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($outOfStockBooks as $book)
                <div class="p-4 bg-red-50 rounded-lg border border-red-100 transition-all hover:shadow-md">
                    <div class="w-full h-32 bg-white rounded flex items-center justify-center mb-3 shadow-sm">
                        <i class="fas fa-book text-red-400 text-2xl"></i>
                    </div>
                    <p class="font-medium text-gray-800 truncate">{{ $book->title }}</p>
                    <p class="text-xs text-gray-500 mb-2">{{ $book->author->name ?? 'Unknown Author' }}</p>
                    <div class="flex justify-between items-center">
                        <span class="inline-block px-2 py-1 text-xs bg-red-100 text-red-800 rounded-full">Out of Stock</span>
                        <button class="text-xs text-blue-600 hover:text-blue-800 font-medium">Restock</button>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-check-circle text-3xl mb-2 text-green-500"></i>
                <p>All books are in stock!</p>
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