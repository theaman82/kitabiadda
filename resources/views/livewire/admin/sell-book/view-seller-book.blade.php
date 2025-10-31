<div class="p-6">
    <!-- Header with Back Button -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl text-gray-800">Book Details</h1>
            <p class="text-gray-600">Complete information about the book</p>
        </div>
        <a href="javascript:history.back()"
            class="px-4 py-2 text-sm text-gray-600 bg-white border border-gray-300 rounded hover:bg-gray-50 transition-colors">
            ← Back to Books
        </a>

    </div>

    <!-- Book Details Card -->
    <div class="bg-white border border-gray-300 rounded-lg mb-6">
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
                        <p class="text-gray-800">{{ $book->publisher->name ?? 'N/A' }}</p>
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
                        <label class="text-sm text-gray-600">Total Books Listed</label>
                        <p class="text-gray-800">{{ $sellerBooksCount }} books</p>
                    </div>

                    <div>
                        <label class="text-sm text-gray-600">Listed On</label>
                        <p class="text-gray-800">{{ $book->created_at->format('M d, Y') }}</p>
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
                <a wire:navigate href="{{ route('edit-book', $book->slug) }}"
                    class="px-4 py-2 text-sm text-green-600 bg-green-50 rounded border border-green-200 hover:bg-green-100 transition-colors">
                    Edit Book
                </a>
                <button wire:click="toggleStatus({{ $book->id }})"
                    wire:confirm="Are you sure you want to {{ $book->status === 'active' ? 'deactivate' : 'activate' }} this book?"
                    class="px-2 py-1 text-xs {{ $book->status === 'active' ? 'text-orange-600 bg-orange-50 border-orange-200 hover:bg-orange-100' : 'text-green-600 bg-green-50 border-green-200 hover:bg-green-100' }} rounded border transition-colors">
                    {{ $book->status === 'active' ? 'Deactivate' : 'Activate' }}
                </button>
                <button
                    class="px-4 py-2 text-sm text-red-600 bg-red-50 rounded border border-red-200 hover:bg-red-100 transition-colors">
                    Delete Book
                </button>
            </div>
        </div>
    </div>

    <!-- Seller's Book History Section -->
    <div class="bg-white border border-gray-300 rounded-lg">
        <div class="p-6 border-b border-gray-300">
            <h3 class="text-lg font-medium text-gray-800">Seller's Book History</h3>
            <p class="text-gray-600 text-sm mt-1">Latest books listed by {{ $book->user->name }}</p>
        </div>

        <div class="p-6">
            @if ($sellerBooks->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($sellerBooks as $sellerBook)
                        <div
                            class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow 
                            {{ $sellerBook->id == $book->id ? 'bg-blue-50 border-blue-300' : '' }}">
                            <div class="flex justify-between items-start mb-2">
                                <h4
                                    class="font-medium text-gray-800 {{ $sellerBook->id == $book->id ? 'text-blue-700' : '' }}">
                                    {{ $sellerBook->title }}
                                </h4>
                                @if ($sellerBook->id == $book->id)
                                    <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded">Current</span>
                                @endif
                            </div>

                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Price:</span>
                                    <span class="font-semibold text-green-600">₹{{ $sellerBook->price }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Condition:</span>
                                    <span
                                        class="capitalize {{ $sellerBook->condition == 'new' ? 'text-green-600' : 'text-blue-600' }}">
                                        {{ $sellerBook->condition }}
                                    </span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Stock:</span>
                                    <span class="{{ $sellerBook->quantity > 0 ? 'text-gray-800' : 'text-red-600' }}">
                                        {{ $sellerBook->quantity }}
                                    </span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Listed:</span>
                                    <span class="text-gray-600">{{ $sellerBook->created_at->format('M d, Y') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Status:</span>
                                    <span
                                        class="capitalize {{ $sellerBook->status == 'active' ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $sellerBook->status }}
                                    </span>
                                </div>
                            </div>

                            @if ($sellerBook->id != $book->id)
                                <div class="mt-3 pt-3 border-t border-gray-200">
                                    <a wire:navigate href="{{ route('view-book', $sellerBook->slug) }}"
                                        class="text-sm text-blue-600 hover:text-blue-800 transition-colors">
                                        View Details →
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <p class="text-gray-500">No other books found for this seller.</p>
                </div>
            @endif
        </div>
    </div>
</div>
