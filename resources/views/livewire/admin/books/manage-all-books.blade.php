<div class="p-6">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Manage All Books</h1>
        <p class="text-gray-600">Comprehensive management of all books in the system</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white border border-gray-300 rounded-lg p-4 shadow-sm">
            <p class="text-sm text-gray-600">Total Books</p>
            <p class="text-2xl font-semibold text-gray-800 mt-1">{{ $totalbooks }}</p>
        </div>
        
        <div class="bg-white border border-gray-300 rounded-lg p-4 shadow-sm">
            <p class="text-sm text-gray-600">Active Books</p>
            <p class="text-2xl font-semibold text-green-600 mt-1"></p>
        </div>
        
        <div class="bg-white border border-gray-300 rounded-lg p-4 shadow-sm">
            <p class="text-sm text-gray-600">Inactive Books</p>
            <p class="text-2xl font-semibold text-red-600 mt-1"></p>
        </div>
        
        <div class="bg-white border border-gray-300 rounded-lg p-4 shadow-sm">
            <p class="text-sm text-gray-600">Total Sellers</p>
            <p class="text-2xl font-semibold text-blue-600 mt-1">{{ $sellers->count() }}</p>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="bg-white border border-gray-300 rounded-lg mb-6 shadow-sm">
        <div class="p-4 border-b border-gray-300">
            <div class="flex flex-col md:flex-row gap-4 items-end">
                <!-- Search -->
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Search Books</label>
                    <input type="text" 
                           wire:model.live="search" 
                           placeholder="Search by title, ISBN, author, publisher..."
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-colors">
                </div>

                <!-- Category Filter -->
                <div class="w-full md:w-48">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                    <select wire:model.live="categoryFilter" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Author Filter -->
                <div class="w-full md:w-48">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Author</label>
                    <select wire:model.live="authorFilter" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <option value="">All Authors</option>
                        @foreach($authors as $author)
                            <option value="{{ $author->id }}">{{ $author->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Second Row Filters -->
            <div class="flex flex-col md:flex-row gap-4 items-end mt-4">
                <!-- Condition Filter -->
                <div class="w-full md:w-48">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Condition</label>
                    <select wire:model.live="conditionFilter" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <option value="">All Conditions</option>
                        <option value="new">New</option>
                        <option value="old">Old</option>
                    </select>
                </div>

                <!-- Status Filter -->
                <div class="w-full md:w-48">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select wire:model.live="statusFilter" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <!-- Seller Filter -->
                <div class="w-full md:w-48">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Seller</label>
                    <select wire:model.live="sellerFilter" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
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
                            class="px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors font-medium">
                        Reset All
                    </button>
                </div>
            </div>

            <!-- Active Filters Display -->
            @if($search || $categoryFilter || $authorFilter || $conditionFilter || $statusFilter || $sellerFilter || $priceRange)
            <div class="mt-4 flex flex-wrap gap-2">
                @if($search)
                <span class="inline-flex items-center px-3 py-1 text-xs bg-blue-100 text-blue-800 rounded-full border border-blue-200">
                    Search: "{{ $search }}"
                    <button wire:click="clearFilter('search')" class="ml-2 text-blue-600 hover:text-blue-800 text-sm">
                        ×
                    </button>
                </span>
                @endif
                @if($categoryFilter)
                <span class="inline-flex items-center px-3 py-1 text-xs bg-purple-100 text-purple-800 rounded-full border border-purple-200">
                    Category: {{ $categories->find($categoryFilter)->name ?? 'Unknown' }}
                    <button wire:click="clearFilter('categoryFilter')" class="ml-2 text-purple-600 hover:text-purple-800 text-sm">
                        ×
                    </button>
                </span>
                @endif
                @if($authorFilter)
                <span class="inline-flex items-center px-3 py-1 text-xs bg-indigo-100 text-indigo-800 rounded-full border border-indigo-200">
                    Author: {{ $authors->find($authorFilter)->name ?? 'Unknown' }}
                    <button wire:click="clearFilter('authorFilter')" class="ml-2 text-indigo-600 hover:text-indigo-800 text-sm">
                        ×
                    </button>
                </span>
                @endif
                @if($conditionFilter)
                <span class="inline-flex items-center px-3 py-1 text-xs bg-orange-100 text-orange-800 rounded-full border border-orange-200">
                    Condition: {{ ucfirst($conditionFilter) }}
                    <button wire:click="clearFilter('conditionFilter')" class="ml-2 text-orange-600 hover:text-orange-800 text-sm">
                        ×
                    </button>
                </span>
                @endif
                @if($statusFilter)
                <span class="inline-flex items-center px-3 py-1 text-xs bg-green-100 text-green-800 rounded-full border border-green-200">
                    Status: {{ ucfirst($statusFilter) }}
                    <button wire:click="clearFilter('statusFilter')" class="ml-2 text-green-600 hover:text-green-800 text-sm">
                        ×
                    </button>
                </span>
                @endif
                @if($sellerFilter)
                <span class="inline-flex items-center px-3 py-1 text-xs bg-teal-100 text-teal-800 rounded-full border border-teal-200">
                    Seller: {{ $sellers->find($sellerFilter)->name ?? 'Unknown' }}
                    <button wire:click="clearFilter('sellerFilter')" class="ml-2 text-teal-600 hover:text-teal-800 text-sm">
                        ×
                    </button>
                </span>
                @endif
                @if($priceRange)
                <span class="inline-flex items-center px-3 py-1 text-xs bg-red-100 text-red-800 rounded-full border border-red-200">
                    Price: {{ str_replace(['0-500', '500-1000', '1000-2000', '2000+'], ['₹0-500', '₹500-1000', '₹1000-2000', '₹2000+'], $priceRange) }}
                    <button wire:click="clearFilter('priceRange')" class="ml-2 text-red-600 hover:text-red-800 text-sm">
                        ×
                    </button>
                </span>
                @endif
            </div>
            @endif
        </div>

        <!-- Books Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 border-b border-gray-300">Book Details</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 border-b border-gray-300">Author & Category</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 border-b border-gray-300">Seller</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 border-b border-gray-300">Price & Stock</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 border-b border-gray-300">Status</th>
                        <th class="px-4 py-3 text-left text-sm font-medium text-gray-700 border-b border-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-300">
                    @forelse ($books as $book)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3">
                            <div class="text-sm font-semibold text-gray-800">{{ $book->title }}</div>
                            <div class="text-xs text-gray-500 mt-1">ISBN: {{ $book->isbn ?? 'N/A' }}</div>
                            <div class="text-xs text-gray-500">Edition: {{ $book->edition ?? 'N/A' }}</div>
                            <div class="text-xs text-gray-500 mt-1">
                                <span class="inline-block px-2 py-1 text-xs rounded border 
                                    {{ $book->condition == 'new' ? 'bg-green-100 text-green-800 border-green-300' : 'bg-blue-100 text-blue-800 border-blue-300' }} capitalize">
                                    {{ $book->condition }}
                                </span>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-sm text-gray-800 font-medium">{{ $book->author->name ?? 'N/A' }}</div>
                            <div class="text-sm text-gray-600">{{ $book->category->name ?? 'N/A' }}</div>
                            <div class="text-xs text-gray-500 mt-1">{{ $book->publisher->name ?? 'N/A' }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-sm text-gray-800 font-medium">{{ $book->user->name ?? 'N/A' }}</div>
                            <div class="text-xs text-gray-500">{{ $book->user->email ?? 'N/A' }}</div>
                            <div class="text-xs text-gray-500 mt-1">
                                {{ $book->created_at->format('M d, Y') }}
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-lg font-bold text-green-600">₹{{ number_format($book->price, 2) }}</div>
                            @if($book->mrp && $book->mrp > $book->price)
                            <div class="text-xs text-gray-500 line-through">₹{{ number_format($book->mrp, 2) }}</div>
                            @endif
                            <div class="text-sm text-gray-700 mt-1">Stock: {{ $book->quantity }}</div>
                            @if($book->quantity < 10)
                            <div class="text-xs text-red-600 font-medium mt-1">Low Stock</div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-block px-3 py-1 text-xs rounded-full border 
                                {{ $book->status == 'active' ? 'bg-green-100 text-green-800 border-green-300' : 'bg-red-100 text-red-800 border-red-300' }} font-medium">
                                {{ ucfirst($book->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex flex-col gap-2">
                                <div class="flex gap-1">
                                    {{-- <a wire:navigate href="{{ route('view-book', $book->slug) }}" 
                                       class="flex-1 px-2 py-1 text-xs text-blue-600 bg-blue-50 rounded border border-blue-200 hover:bg-blue-100 transition-colors text-center">
                                        View
                                    </a> --}}
                                    <a wire:navigate href="{{ route('edit-book', $book->slug) }}" 
                                       class="flex-1 px-2 py-1 text-xs text-green-600 bg-green-50 rounded border border-green-200 hover:bg-green-100 transition-colors text-center">
                                        Edit
                                    </a>
                                </div>
                                <div class="flex gap-1">
                                    <button wire:click="toggleStatus({{ $book->id }})" 
                                            wire:confirm="Are you sure you want to {{ $book->status === 'active' ? 'deactivate' : 'activate' }} this book?"
                                            class="flex-1 px-2 py-1 text-xs {{ $book->status === 'active' ? 'text-orange-600 bg-orange-50 border-orange-200 hover:bg-orange-100' : 'text-green-600 bg-green-50 border-green-200 hover:bg-green-100' }} rounded border transition-colors text-center">
                                        {{ $book->status === 'active' ? 'Deactivate' : 'Activate' }}
                                    </button>
                                    <button wire:click="deleteBook({{ $book->id }})"
                                            wire:confirm="Are you sure you want to delete this book? This action cannot be undone."
                                            class="flex-1 px-2 py-1 text-xs text-red-600 bg-red-50 rounded border border-red-200 hover:bg-red-100 transition-colors text-center">
                                        Delete
                                    </button>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center">
                            <div class="text-gray-500">
                                <svg class="w-16 h-16 mx-auto text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"></path>
                                </svg>
                                <p class="text-lg text-gray-800 mt-2">No books found</p>
                                <p class="text-sm mt-1">
                                    @if($search || $categoryFilter || $authorFilter || $conditionFilter || $statusFilter || $sellerFilter || $priceRange)
                                    No books match your current filters. 
                                    <button wire:click="resetFilters" class="text-blue-600 hover:text-blue-800 underline font-medium">
                                        Clear all filters
                                    </button>
                                    @else
                                    No books have been added to the system yet.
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