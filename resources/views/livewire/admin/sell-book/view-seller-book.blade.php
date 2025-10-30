<div class="p-6">
    <!-- Header with Back Button -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl text-gray-800">Book Details</h1>
            <p class="text-gray-600">Complete information about the book</p>
        </div>
        <a wire:navigate href="{{ route('manage-seller-books') }}"
            class="px-4 py-2 text-sm text-gray-600 bg-white border border-gray-300 rounded hover:bg-gray-50 transition-colors">
            ← Back to Books
            </a>
    </div>

    <!-- Book Details Card -->
    <div class="bg-white border border-gray-300 rounded-lg">
        <!-- Header Section -->
        <div class="p-6 border-b border-gray-300">
            <div class="flex flex-col md:flex-row md:items-start md:justify-between">
                <div class="flex-1">
                    <h2 class="text-xl font-semibold text-gray-800">{{ $book->title }}</h2>
                    <p class="text-gray-600 mt-1">{{ $book->description }}</p>
                </div>
                <div class="mt-4 md:mt-0">
                    <span
                        class="inline-block px-3 py-1 text-sm rounded-full border 
                        {{ $book->condition == 'new' ? 'bg-green-100 text-green-800 border-green-300' : 'bg-blue-100 text-blue-800 border-blue-300' }}">
                        {{ ucfirst($book->condition) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Details Grid -->
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Basic Information -->
                <div class="space-y-4">
                    <h3 class="text-lg font-medium text-gray-800 border-b pb-2">Basic Information</h3>

                    <div>
                        <label class="text-sm text-gray-600">Title</label>
                        <p class="text-gray-800">{{ $book->title }}</p>
                    </div>

                    <div>
                        <label class="text-sm text-gray-600">ISBN</label>
                        <p class="text-gray-800">{{ $book->isbn ?? 'N/A' }}</p>
                    </div>

                    <div>
                        <label class="text-sm text-gray-600">SKU</label>
                        <p class="text-gray-800">{{ $book->sku ?? 'N/A' }}</p>
                    </div>

                    <div>
                        <label class="text-sm text-gray-600">Edition</label>
                        <p class="text-gray-800">{{ $book->edition ?? 'N/A' }}</p>
                    </div>
                </div>

                <!-- Pricing & Stock -->
                <div class="space-y-4">
                    <h3 class="text-lg font-medium text-gray-800 border-b pb-2">Pricing & Stock</h3>

                    <div>
                        <label class="text-sm text-gray-600">Selling Price</label>
                        <p class="text-xl font-semibold text-green-600">₹{{ $book->price }}</p>
                    </div>

                    <div>
                        <label class="text-sm text-gray-600">MRP</label>
                        <p class="text-lg text-gray-500 line-through">₹{{ $book->mrp ?? 'N/A' }}</p>
                    </div>

                    <div>
                        <label class="text-sm text-gray-600">Stock Quantity</label>
                        <p class="text-gray-800">{{ $book->quantity }}</p>
                    </div>

                    <div>
                        <label class="text-sm text-gray-600">Condition</label>
                        <p class="text-gray-800 capitalize">{{ $book->condition }}</p>
                    </div>
                </div>

                <!-- Publication Details -->
                <div class="space-y-4">
                    <h3 class="text-lg font-medium text-gray-800 border-b pb-2">Publication Details</h3>

                    <div>
                        <label class="text-sm text-gray-600">Author</label>
                        <p class="text-gray-800">{{ $book->author->name ?? 'N/A' }}</p>
                    </div>

                    <div>
                        <label class="text-sm text-gray-600">Publisher</label>
                        <p class="text-gray-800">{{ $book->publisher ?? 'N/A' }}</p>
                    </div>

                    <div>
                        <label class="text-sm text-gray-600">Category</label>
                        <p class="text-gray-800">{{ $book->category->name ?? 'N/A' }}</p>
                    </div>

                    <div>
                        <label class="text-sm text-gray-600">Language</label>
                        <p class="text-gray-800">{{ $book->language ?? 'N/A' }}</p>
                    </div>
                </div>

                <!-- Physical Attributes -->
                <div class="space-y-4">
                    <h3 class="text-lg font-medium text-gray-800 border-b pb-2">Physical Attributes</h3>

                    <div>
                        <label class="text-sm text-gray-600">Total Pages</label>
                        <p class="text-gray-800">{{ $book->total_pages ?? 'N/A' }}</p>
                    </div>

                    <div class="grid grid-cols-3 gap-2">
                        <div>
                            <label class="text-sm text-gray-600">Height</label>
                            <p class="text-gray-800">{{ $book->height ? $book->height . ' cm' : 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="text-sm text-gray-600">Width</label>
                            <p class="text-gray-800">{{ $book->width ? $book->width . ' cm' : 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="text-sm text-gray-600">Weight</label>
                            <p class="text-gray-800">{{ $book->weight ? $book->weight . ' g' : 'N/A' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Seller Information -->
                <div class="space-y-4">
                    <h3 class="text-lg font-medium text-gray-800 border-b pb-2">Seller Information</h3>

                    <div>
                        <label class="text-sm text-gray-600">Seller Name</label>
                        <p class="text-gray-800">{{ $book->user->name ?? 'N/A' }}</p>
                    </div>

                    <div>
                        <label class="text-sm text-gray-600">Email</label>
                        <p class="text-gray-800">{{ $book->user->email ?? 'N/A' }}</p>
                    </div>

                    <div>
                        <label class="text-sm text-gray-600">Listed On</label>
                        <p class="text-gray-800">{{ $book->created_at->format('M d, Y') }}</p>
                    </div>

                    <div>
                        <label class="text-sm text-gray-600">Last Updated</label>
                        <p class="text-gray-800">{{ $book->updated_at->format('M d, Y') }}</p>
                    </div>
                </div>
            </div>

            <!-- Description Section -->
            @if ($book->description)
                <div class="mt-6 pt-6 border-t border-gray-300">
                    <h3 class="text-lg font-medium text-gray-800 mb-3">Description</h3>
                    <p class="text-gray-700 leading-relaxed">{{ $book->description }}</p>
                </div>
            @endif
        </div>

        <!-- Action Buttons -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-300 flex justify-between items-center">
            <div class="text-sm text-gray-600">
                Book ID: {{ $book->id }}
            </div>
            <div class="flex gap-2">
                <a href=""
                    class="px-4 py-2 text-sm text-green-600 bg-green-50 rounded border border-green-200 hover:bg-green-100 transition-colors">
                    Edit Book
                </a>
                <button
                    class="px-4 py-2 text-sm text-orange-600 bg-orange-50 rounded border border-orange-200 hover:bg-orange-100 transition-colors">
                    {{ $book->status == 'active' ? 'Deactivate' : 'Activate' }}
                </button>
                <button
                    class="px-4 py-2 text-sm text-red-600 bg-red-50 rounded border border-red-200 hover:bg-red-100 transition-colors">
                    Delete Book
                </button>
            </div>
        </div>
    </div>
</div>
