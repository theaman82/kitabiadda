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

    </div>

    <!-- Filters and Search -->
    <div class="bg-white border border-gray-300 rounded mb-6">
        <div class="p-4 border-b border-gray-300">
            <div class="flex flex-col md:flex-row gap-4">
                <!-- Search -->
              <div class="flex-1">
                    <input type="text" 
                           wire:model.live="search" 
                           placeholder="Search books by title, ISBN, or seller..."
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                </div>

                <!-- Category Filter -->
                <select class="px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    <option value="">All Categories</option>
                    <option value="1">Fiction</option>
                    <option value="2">Non-Fiction</option>
                    <option value="3">Science</option>
                </select>

                <!-- Condition Filter -->
                <select class="px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    <option value="">All Conditions</option>
                    <option value="new">New</option>
                    <option value="old">Old</option>
                </select>

                <!-- Status Filter -->
                <select class="px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>

                  <!-- Condition Filter -->
               <select wire:model.live="userFilter" 
        class="px-3 py-2 border border-gray-300 rounded focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
    <option value="">Filter By Seller</option>
    @foreach ($books->unique('sold_by') as $book)
        @if($book->user)
            <option value="{{ $book->user->id }}">{{ $book->user->name }}</option>
        @endif
    @endforeach
</select>
            </div>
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
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Condition</th>
                        <th class="px-4 py-3 text-left text-sm text-gray-600 border-b border-gray-300">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-300">
                    @forelse ($books as $book)
                        
                    <!-- Sample Book 1 -->
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="text-sm text-gray-800">{{ $book->title }}</div>
                            <div class="text-xs text-gray-500 mt-1">ISBN:{{ $book->isbn }}</div>
                            <div class="text-xs text-gray-500">Edition: {{ $book->edition }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-sm text-gray-800">{{ $book->user->name }}</div>
                            <div class="text-xs text-gray-500">{{ $book->user->email }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-sm text-gray-800">{{ $book->category->name }}</div>
                            <div class="text-xs text-gray-500">{{ $book->category->description }}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-sm text-gray-800">₹{{ $book->price }}</div>
                            <div class="text-xs text-gray-500 line-through">₹{{ $book->mrp }}</div>
                            <div class="text-xs text-gray-500 mt-1">Stock: {{ $book->stock }}</div>
                        </td>
                      
                        <td class="px-4 py-3">
                            <span class="inline-block px-2 py-1 text-xs rounded border bg-green-100 text-green-800 border-green-300 capitalize">
                               {{ $book->condition == 'new' ? 'New' : 'Old' }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2">
                                <button class="px-2 py-1 text-xs text-blue-600 bg-blue-50 rounded border border-blue-200 hover:bg-blue-100 transition-colors">
                                    View
                                </button>
                                <button class="px-2 py-1 text-xs text-green-600 bg-green-50 rounded border border-green-200 hover:bg-green-100 transition-colors">
                                    Edit
                                </button>
                                <button class="px-2 py-1 text-xs text-orange-600 bg-orange-50 rounded border border-orange-200 hover:bg-gray-100 transition-colors">
                                    Deactivate
                                </button>
                                <button class="px-2 py-1 text-xs text-red-600 bg-red-50 rounded border border-red-200 hover:bg-red-100 transition-colors">
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>

                 
                </tbody>
                     @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center">
                                <div class="text-gray-500">
                                    <p class="text-lg text-gray-800">No books found</p>
                                    <p class="text-sm mt-1">No books match your current filters.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse

            </table>
        </div>

        <!-- Pagination (Static) -->
        <div class="px-4 py-3 bg-gray-50 border-t border-gray-300">
          {{ $books->links() }}
        </div>
    </div>

</div>