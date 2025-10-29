<div class="p-6">
    <!-- Header with Back Button -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl text-gray-800">Edit Book</h1>
            <p class="text-gray-600">Update book information and details</p>
        </div>
        <a href=""
            class="px-4 py-2 text-sm text-gray-600 bg-white border border-gray-300 rounded hover:bg-gray-50 transition-colors">
            ← Back to Book Details
        </a>
    </div>

    <!-- Flash Messages -->
    @if (session()->has('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-300 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-6 p-4 bg-red-100 border border-red-300 text-red-700 rounded">
            {{ session('error') }}
        </div>
    @endif

    <form wire:submit="updateBook" class="space-y-6">
        <!-- Main Card -->
        <div class="bg-white border border-gray-300 rounded-lg">
            <!-- Card Header -->
            <div class="p-6 border-b border-gray-300">
                <h2 class="text-lg font-semibold text-gray-800">Book Information</h2>
                <p class="text-sm text-gray-600 mt-1">Update the basic details of the book</p>
            </div>

            <!-- Form Fields -->
            <div class="p-6 space-y-6">
                <!-- Basic Information Section -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Title -->
                    <div class="col-span-2">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Book Title *</label>
                        <input type="text" id="title" wire:model="title"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500 @error('title') border-red-300 @enderror"
                            placeholder="Enter book title">
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Slug -->
                    <div class="col-span-2">
                        <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">Slug *</label>
                        <input type="text" id="slug" wire:model="slug"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500 @error('slug') border-red-300 @enderror"
                            placeholder="book-title-slug">
                        @error('slug')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Category and Author -->
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Category *</label>
                        <select id="category_id" wire:model="category_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500 @error('category_id') border-red-300 @enderror">
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="author_id" class="block text-sm font-medium text-gray-700 mb-1">Author *</label>
                        <select id="author_id" wire:model="author_id"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500 @error('author_id') border-red-300 @enderror">
                            <option value="">Select Author</option>
                            @foreach ($authors as $author)
                                <option value="{{ $author->id }}">{{ $author->name }}</option>
                            @endforeach
                        </select>
                        @error('author_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Seller and Condition -->
                    <div>
                        <label for="sold_by" class="block text-sm font-medium text-gray-700 mb-1">Seller *</label>
                        <select id="sold_by" wire:model="sold_by"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500 @error('sold_by') border-red-300 @enderror">
                            <option value="">Select Seller</option>
                            @foreach ($sellers as $seller)
                                <option value="{{ $seller->id }}">{{ $seller->name }} ({{ $seller->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('sold_by')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="condition" class="block text-sm font-medium text-gray-700 mb-1">Condition *</label>
                        <select id="condition" wire:model="condition"
                            class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500 @error('condition') border-red-300 @enderror">
                            <option value="">Select Condition</option>
                            <option value="new">New</option>
                            <option value="old">Old</option>
                        </select>
                        @error('condition')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Publication Details Section -->
                <div class="border-t pt-6">
                    <h3 class="text-lg font-medium text-gray-800 mb-4">Publication Details</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <!-- Edition -->
                        <div>
                            <label for="edition" class="block text-sm font-medium text-gray-700 mb-1">Edition</label>
                            <input type="text" id="edition" wire:model="edition"
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                                placeholder="e.g., First Edition">
                        </div>

                        <!-- Publisher -->
                        <div>
                            <label for="publisher"
                                class="block text-sm font-medium text-gray-700 mb-1">Publisher</label>
                            <input type="text" id="publisher" wire:model="publisher"
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                                placeholder="Publisher name">
                        </div>

                        <!-- Language -->
                        <div>
                            <label for="language" class="block text-sm font-medium text-gray-700 mb-1">Language</label>
                            <input type="text" id="language" wire:model="language"
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                                placeholder="e.g., English">
                        </div>

                        <!-- Total Pages -->
                        <div>
                            <label for="total_pages" class="block text-sm font-medium text-gray-700 mb-1">Total
                                Pages</label>
                            <input type="number" id="total_pages" wire:model="total_pages"
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                                placeholder="0" min="1">
                        </div>
                    </div>
                </div>

                <!-- Pricing & Inventory Section -->
                <div class="border-t pt-6">
                    <h3 class="text-lg font-medium text-gray-800 mb-4">Pricing & Inventory</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <!-- MRP -->
                        <div>
                            <label for="mrp" class="block text-sm font-medium text-gray-700 mb-1">MRP (₹)</label>
                            <input type="number" id="mrp" wire:model="mrp" step="0.01"
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                                placeholder="0.00" min="0">
                        </div>

                        <!-- Selling Price -->
                        <div>
                            <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Selling Price
                                (₹) *</label>
                            <input type="number" id="price" wire:model="price" step="0.01"
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500 @error('price') border-red-300 @enderror"
                                placeholder="0.00" min="0" required>
                            @error('price')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Quantity -->
                        <div>
                            <label for="quantity" class="block text-sm font-medium text-gray-700 mb-1">Quantity
                                *</label>
                            <input type="number" id="quantity" wire:model="quantity"
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500 @error('quantity') border-red-300 @enderror"
                                placeholder="0" min="0" required>
                            @error('quantity')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- ISBN -->
                        <div>
                            <label for="isbn" class="block text-sm font-medium text-gray-700 mb-1">ISBN</label>
                            <input type="text" id="isbn" wire:model="isbn"
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                                placeholder="ISBN number">
                        </div>
                    </div>
                </div>

                <!-- Physical Attributes Section -->
                <div class="border-t pt-6">
                    <h3 class="text-lg font-medium text-gray-800 mb-4">Physical Attributes</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <!-- Height -->
                        <div>
                            <label for="height" class="block text-sm font-medium text-gray-700 mb-1">Height
                                (cm)</label>
                            <input type="number" id="height" wire:model="height" step="0.1"
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                                placeholder="0.0" min="0">
                        </div>

                        <!-- Width -->
                        <div>
                            <label for="width" class="block text-sm font-medium text-gray-700 mb-1">Width
                                (cm)</label>
                            <input type="number" id="width" wire:model="width" step="0.1"
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                                placeholder="0.0" min="0">
                        </div>

                        <!-- Weight -->
                        <div>
                            <label for="weight" class="block text-sm font-medium text-gray-700 mb-1">Weight
                                (g)</label>
                            <input type="number" id="weight" wire:model="weight" step="0.1"
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                                placeholder="0.0" min="0">
                        </div>

                        <!-- SKU -->
                        <div>
                            <label for="sku" class="block text-sm font-medium text-gray-700 mb-1">SKU</label>
                            <input type="text" id="sku" wire:model="sku"
                                class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                                placeholder="Stock keeping unit">
                        </div>
                    </div>
                </div>

                <!-- Description Section -->
                <div class="border-t pt-6">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea id="description" wire:model="description" rows="4"
                        class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                        placeholder="Enter book description..."></textarea>
                </div>
            </div>
            <!-- Delete Button -->


            <!-- Action Buttons -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-300 flex justify-between items-center">
                     <a wire:navigate href="{{ route('manage-seller-books') }}"
                        class="px-4 py-2 text-sm text-gray-600 bg-white border border-gray-300 rounded hover:bg-gray-50 transition-colors">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-4 py-2 text-sm text-white bg-blue-600 rounded border border-blue-600 hover:bg-blue-700 transition-colors">
                        Update Book
                    </button>
            </div>
        </div>
    </form>


</div>
