<div class="min-h-screen bg-[#E7F2EF] py-8 px-4">
    <div class="max-w-6xl mx-auto">
        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[#19183B]">Book Details</h1>
                <p class="text-[#708993] text-sm mt-1">Complete information about the selected book</p>
            </div>

            <div class="flex gap-3">
                <a wire:navigate href="{{ route('seller.books.list') }}"
                    class="px-4 py-2.5 bg-[#708993] text-white rounded-lg hover:bg-[#5a727a] transition-all duration-300 font-medium">
                    Back to Books
                </a>
                <a href="#"
                    class="px-4 py-2.5 bg-[#19183B] text-white rounded-lg hover:bg-[#2a2852] transition-all duration-300 font-medium">
                    Edit Book
                </a>
            </div>
        </div>

        <!-- Book Details Card -->
        <div class="bg-white rounded-xl border border-[#A1C2BD] overflow-hidden shadow-sm">
            <div class="grid md:grid-cols-3 gap-6 p-6">
                <!-- Book Cover & Basic Info -->
                <div class="md:col-span-1">
                    <div class="bg-[#E7F2EF] rounded-lg p-4 text-center border border-[#A1C2BD]">
                        <div class="w-48 h-64 mx-auto bg-[#A1C2BD] rounded flex items-center justify-center mb-4 overflow-hidden">
                            <img src="{{ asset($book->primaryImage?->image_path ?? 'images/no-image.png') }}" 
                                 class="w-full h-full object-cover" alt="{{ $book->title }}">
                        </div>
                        <h2 class="text-xl font-bold text-[#19183B] mb-2">{{ $book->title }}</h2>
                        <p class="text-[#708993] text-sm mb-4">
                            by {{ $book->author?->name ?? 'Unknown Author' }}
                        </p>

                        <div class="flex justify-center gap-4 mb-4">
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-[#A1C2BD] text-[#19183B]">
                                Rating: 4.5/5
                            </span>
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-[#E7F2EF] text-[#19183B]">
                                Views: 1.2K
                            </span>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="mt-4 space-y-2">
                        <button
                            class="w-full py-2.5 bg-[#19183B] text-white rounded-lg hover:bg-[#2a2852] transition-all duration-300">
                            Add to Inventory
                        </button>
                        <button
                            class="w-full py-2.5 border border-[#A1C2BD] text-[#19183B] rounded-lg hover:bg-[#E7F2EF] transition-all duration-300">
                            Print Details
                        </button>
                    </div>
                </div>

                <!-- Detailed Information -->
                <div class="md:col-span-2">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Basic Information -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-bold text-[#19183B]">Basic Information</h3>

                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-[#708993]">ISBN</label>
                                    <p class="text-[#19183B] font-medium">{{ $book->isbn ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-[#708993]">SKU</label>
                                    <p class="text-[#19183B] font-medium">{{ $book->sku ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-[#708993]">Edition</label>
                                    <p class="text-[#19183B] font-medium">{{ $book->edition ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-[#708993]">Publisher</label>
                                    <p class="text-[#19183B] font-medium">{{ $book->publisher?->name ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Pricing & Stock -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-bold text-[#19183B]">Pricing & Stock</h3>

                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-[#708993]">MRP</label>
                                    <p class="text-[#19183B] font-medium text-lg">₹{{ number_format($book->mrp, 2) }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-[#708993]">Selling Price</label>
                                    <p class="text-[#19183B] font-medium text-lg">₹{{ number_format($book->price, 2) }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-[#708993]">Stock Quantity</label>
                                    <div class="flex items-center gap-2">
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-[#A1C2BD] text-[#19183B]">
                                            {{ $book->quantity ?? 0 }} Units
                                        </span>
                                        <span class="text-sm text-green-600 font-medium">
                                            {{ ($book->quantity ?? 0) > 0 ? 'In Stock' : 'Out of Stock' }}
                                        </span>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-[#708993]">Low Stock Alert</label>
                                    <p class="text-[#19183B] font-medium">5 Units</p>
                                </div>
                            </div>
                        </div>

                        <!-- Categorization -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-bold text-[#19183B]">Categorization</h3>

                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-[#708993]">Category</label>
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-[#E7F2EF] text-[#19183B]">
                                        {{ $book->category?->name ?? 'Uncategorized' }}
                                    </span>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-[#708993]">Subcategory</label>
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-[#E7F2EF] text-[#19183B]">
                                        {{ $book->category?->parent?->name ?? 'N/A' }}
                                    </span>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-[#708993]">Language</label>
                                    <p class="text-[#19183B] font-medium">{{ $book->language ?? 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-[#708993]">Condition</label>
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-[#A1C2BD] text-[#19183B]">
                                        {{ ucfirst($book->condition ?? 'Unknown') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Physical Details -->
                        <div class="space-y-4">
                            <h3 class="text-lg font-bold text-[#19183B]">Physical Details</h3>

                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-[#708993]">Pages</label>
                                    <p class="text-[#19183B] font-medium">{{ $book->total_pages ?? 0 }} Pages</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-[#708993]">Dimensions</label>
                                    <p class="text-[#19183B] font-medium">
                                        {{ $book->height ?? '15' }}cm x {{ $book->width ?? '23' }}cm x 2cm
                                    </p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-[#708993]">Weight</label>
                                    <p class="text-[#19183B] font-medium">{{ $book->weight ?? 0 }} grams</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-[#708993]">Format</label>
                                    <p class="text-[#19183B] font-medium">Paperback</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Description Section -->
                    <div class="mt-6 pt-6 border-t border-[#A1C2BD]">
                        <h3 class="text-lg font-bold text-[#19183B] mb-4">Book Description</h3>
                        <p class="text-[#19183B] leading-relaxed">
                            {{ $book->description ?? 'No description available.' }}
                        </p>
                    </div>

                    <!-- Additional Images -->
                    <div class="mt-6 pt-6 border-t border-[#A1C2BD]">
                        <h3 class="text-lg font-bold text-[#19183B] mb-4">Book Images</h3>
                        <div class="flex gap-4 overflow-x-auto pb-4">
                            @forelse ($book->images as $image)
                                <div
                                    class="w-24 h-32 bg-[#E7F2EF] rounded border border-[#A1C2BD] flex items-center justify-center flex-shrink-0">
                                    <img src="{{ asset($image->image_path) }}" alt="{{ $book->title }}"
                                        class="w-full h-full object-cover rounded">
                                </div>
                            @empty
                                <p class="text-[#708993] text-sm">No additional images available.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
