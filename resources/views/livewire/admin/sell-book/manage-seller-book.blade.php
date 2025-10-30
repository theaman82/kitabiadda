<div class="p-6">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl text-gray-800">Manage Seller Books</h1>
        <p class="text-gray-600">View and manage all books listed by sellers</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-sm text-gray-600">Total Books</p>
            <p class="text-2xl text-gray-800 mt-1">{{ $totalbooks }}</p>
        </div>
        
        <!-- Add more stats if needed -->
        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-sm text-gray-600">Active Books</p>
            <p class="text-2xl text-green-600 mt-1">{{ $activeBooks }}</p>
        </div>
        
        <div class="bg-white border border-gray-300 rounded p-4">
            <p class="text-sm text-gray-600">Inactive Books</p>
            <p class="text-2xl text-red-600 mt-1">{{ $inactiveBooks }}</p>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="bg-white border border-gray-300 rounded mb-6">
        <div class="p-4 border-b border-gray-300">
            <div class="flex flex-col md:flex-row gap-4 items-end">
                <!-- Search -->
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                    <input type="text" 
                           wire:model.live="search" 
                           placeholder="Search books by title, ISBN, or seller..."
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                </div>

                <!-- Category Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select wire:model.live="categoryFilter" 
                            class="px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Condition Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Condition</label>
                    <select wire:model.live="conditionFilter" 
                            class="px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <option value="">All Conditions</option>
                        <option value="new">New</option>
                        <option value="old">Old</option>
                    </select>
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select wire:model.live="statusFilter" 
                            class="px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <!-- Seller Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Seller</label>
                    <select wire:model.live="userFilter" 
                            class="px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <option value="">All Sellers</option>
                        @foreach($sellers as $seller)
                            <option value="{{ $seller->id }}">{{ $seller->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Reset Filters Button -->
                <div>
                    <button type="button" 
                            wire:click="resetFilters"
                            class="px-4 py-2 text-sm text-gray-600 bg-white border border-gray-300 rounded hover:bg-gray-50 transition-colors">
                        Reset
                    </button>
                </div>
            </div>

            <!-- Active Filters Display -->
            @if($search || $userFilter || $categoryFilter || $conditionFilter || $statusFilter)
            <div class="mt-4 flex flex-wrap gap-2">
                <!-- ... (keep the active filters display same as before) ... -->
            </div>
            @endif
        </div>

        <!-- Books Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Book Details</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Seller</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Category</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Price & Stock</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Status</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Condition</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-300">
                    @forelse ($books as $book)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="text-sm text-gray-800 font-medium">{{ $book->title }}</div>
                            <div class="text-xs text-gray-500 mt-1">ISBN: {{ $book->isbn ?? 'N/A' }}</div>
                            <div class="text-xs text-gray-500">Edition: {{ $book->edition ?? 'N/A' }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-sm text-gray-800">{{ $book->user->name ?? 'N/A' }}</div>
                            <div class="text-xs text-gray-500">{{ $book->user->email ?? 'N/A' }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-sm text-gray-800">{{ $book->category->name ?? 'N/A' }}</div>
                            <div class="text-xs text-gray-500">{{ Str::limit($book->category->description ?? 'No description', 30) }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-sm text-gray-800 font-semibold">₹{{ number_format($book->price, 2) }}</div>
                            @if($book->mrp)
                            <div class="text-xs text-gray-500 line-through">₹{{ number_format($book->mrp, 2) }}</div>
                            @endif
                            <div class="text-xs text-gray-500 mt-1">Stock: {{ $book->quantity }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-block px-2 py-1 text-xs rounded border 
                                {{ $book->status == 'active' ? 'bg-green-100 text-green-800 border-green-300' : 'bg-red-100 text-red-800 border-red-300' }} capitalize">
                                {{ $book->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-block px-2 py-1 text-xs rounded border 
                                {{ $book->condition == 'new' ? 'bg-green-100 text-green-800 border-green-300' : 'bg-blue-100 text-blue-800 border-blue-300' }} capitalize">
                                {{ $book->condition }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2">
                                <a wire:navigate href="{{ route('view-seller-book', $book->slug) }}" 
                                   class="px-2 py-1 text-xs text-blue-600 bg-blue-50 rounded border border-blue-200 hover:bg-blue-100 transition-colors">
                                    View
                                </a>
                                <a wire:navigate href="{{ route('edit-seller-book', $book->slug) }}" 
                                   class="px-2 py-1 text-xs text-green-600 bg-green-50 rounded border border-green-200 hover:bg-green-100 transition-colors">
                                    Edit
                                </a>
                                
                                <!-- Deactivate/Activate Button -->
                                <button wire:click="toggleStatus({{ $book->id }})" 
                                        wire:confirm="Are you sure you want to {{ $book->status === 'active' ? 'deactivate' : 'activate' }} this book?"
                                        class="px-2 py-1 text-xs {{ $book->status === 'active' ? 'text-orange-600 bg-orange-50 border-orange-200 hover:bg-orange-100' : 'text-green-600 bg-green-50 border-green-200 hover:bg-green-100' }} rounded border transition-colors">
                                    {{ $book->status === 'active' ? 'Deactivate' : 'Activate' }}
                                </button>
                                
                                <!-- Delete Button -->
                                <button wire:click="deleteBook({{ $book->id }})"
                                        wire:confirm="Are you sure you want to delete this book? This action cannot be undone."
                                        class="px-2 py-1 text-xs text-red-600 bg-red-50 rounded border border-red-200 hover:bg-red-100 transition-colors">
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center">
                            <div class="text-gray-500">
                                <p class="text-lg text-gray-800">No books found</p>
                                <p class="text-sm mt-1">
                                    @if($search || $userFilter || $categoryFilter || $conditionFilter || $statusFilter)
                                    No books match your current filters. 
                                    <button wire:click="resetFilters" class="text-blue-600 hover:text-blue-800 underline">
                                        Clear filters
                                    </button>
                                    @else
                                    No books have been listed yet.
                                    @endif
                                </p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-4 py-3 bg-gray-50 border-t border-gray-300">
            {{ $books->links() }}
        </div>
    </div>
</div>