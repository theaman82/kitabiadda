<div class="w-full min-h-screen bg-[#E7F2EF] p-6">
    <div class="max-w-7xl mx-auto">
        <!-- Header Section -->
        <div class="w-full flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[#19183B] flex items-center gap-2">
                    <i class="fas fa-books"></i>
                    Manage Books
                </h1>
                <p class="text-[#708993] text-sm mt-1">View and manage all books in your inventory</p>
            </div>

            <a wire:navigate href="{{ route('seller.books.add') }}"
                class="px-5 py-2.5 bg-[#19183B] text-white rounded-lg hover:bg-[#2a2852] transition-all duration-300 flex items-center gap-2 font-medium">
                <i class="fas fa-plus"></i> Add New Book
            </a>
        </div>

        <!-- Search and Filters -->
        <div class="flex flex-col sm:flex-row gap-4 mb-6">
            <div class="relative flex-1">
                <input type="search" placeholder="Search books by title, author, or ISBN..."
                    class="w-full pl-10 pr-4 py-2.5 border border-[#A1C2BD] rounded-lg bg-white focus:outline-none focus:border-[#19183B] focus:ring-2 focus:ring-[#19183B]/20 transition-all duration-300 text-[#19183B]">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-[#708993]"></i>
            </div>

            <div class="flex gap-3">
                <select
                    class="border border-[#A1C2BD] rounded-lg px-3 py-2.5 bg-white text-[#19183B] focus:outline-none focus:border-[#19183B]">
                    <option value="">All Categories</option>
                    <option value="fiction">Fiction</option>
                    <option value="science">Science</option>
                    <option value="history">History</option>
                </select>

                <select
                    class="border border-[#A1C2BD] rounded-lg px-3 py-2.5 bg-white text-[#19183B] focus:outline-none focus:border-[#19183B]">
                    <option value="">All Status</option>
                    <option value="in-stock">In Stock</option>
                    <option value="out-of-stock">Out of Stock</option>
                </select>
            </div>
        </div>

        <!-- Books Table -->
        <div class="bg-white rounded-lg border border-[#A1C2BD] overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="bg-[#19183B] text-white text-sm font-medium">
                        <th class="px-4 py-3 text-left font-medium">S/N</th>
                        <th class="px-4 py-3 text-left font-medium">Book Details</th>
                        <th class="px-4 py-3 text-left font-medium">MRP</th>
                        <th class="px-4 py-3 text-left font-medium">Sell Price</th>
                        <th class="px-4 py-3 text-left font-medium">Category</th>
                        <th class="px-4 py-3 text-left font-medium">Language</th>
                        <th class="px-4 py-3 text-left font-medium">Stock</th>
                        <th class="px-4 py-3 text-left font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E7F2EF]">
                    @forelse ($books as $index=>$book)
                        <tr class="hover:bg-[#E7F2EF] transition-colors duration-200">
                            <td class="px-4 py-4 text-sm text-[#19183B] font-medium">{{ $index + 1 }}</td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-12 bg-[#E7F2EF] rounded flex items-center justify-center">
                                        <img src="{{ asset($book->primaryImage->image_path ?? 'default.jpg') }}"
                                            alt="{{ $book->title }}" class="w-10 h-12 object-cover rounded" />
                                    </div>
                                    <div>
                                        <p class="text-[#19183B] font-medium text-sm">{{ $book->title }}</p>
                                        {{-- <p class="text-[#708993] text-xs">by {{ $book->publisher->name }}</p> --}}
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <span class="text-[#19183B] font-medium">₹{{ $book->mrp }}</span>
                            </td>
                            <td class="px-4 py-4">
                                <span class="text-[#19183B] font-medium">₹{{ $book->price }}</span>
                            </td>
                            <td class="px-4 py-4">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#E7F2EF] text-[#19183B]">
                                    {{ $book->category->name }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <span class="text-[#19183B] text-sm">{{ $book->language }}</span>
                            </td>
                            <td class="px-4 py-4">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#A1C2BD] text-[#19183B]">
                                    <i class="fas fa-box mr-1"></i> {{ $book->quantity }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('seller.books.view', $book->slug ) }}" 
                                        class="text-[#19183B] hover:text-[#708993] transition-colors duration-200 flex items-center gap-1 text-sm">
                                        <i class="fas fa-eye"></i>
                                        <span>View</span>
                                    </a>
                                    <a href="{{ route('seller.books.edit', $book->slug ) }}"
                                        class="text-[#19183B] hover:text-[#708993] transition-colors duration-200 flex items-center gap-1 text-sm">
                                        <i class="fas fa-edit"></i>
                                        <span>Edit</span>
                                    </a>
                                    <a href="{{ route('seller.books.delete', $book->slug ) }}"
                                        class="text-red-500 hover:text-red-700 transition-colors duration-200 flex items-center gap-1 text-sm">
                                        <i class="fas fa-trash"></i>
                                        <span>Delete</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <p class="text-gray-200">empty </p>
                    @endforelse

                </tbody>
            </table>
        </div>
    

        <!-- Pagination -->
        <div class="flex items-center justify-between mt-6 px-4 py-3 bg-white border border-[#A1C2BD] rounded-lg">
            <div class="text-sm text-[#708993]">
                Showing 1 to 3 of 15 results
            </div>
            <div class="flex gap-2">
                <button
                    class="px-3 py-1 border border-[#A1C2BD] rounded text-[#19183B] hover:bg-[#E7F2EF] transition-colors duration-200">
                    Previous
                </button>
                <button class="px-3 py-1 bg-[#19183B] text-white rounded">1</button>
                <button
                    class="px-3 py-1 border border-[#A1C2BD] rounded text-[#19183B] hover:bg-[#E7F2EF] transition-colors duration-200">2</button>
                <button
                    class="px-3 py-1 border border-[#A1C2BD] rounded text-[#19183B] hover:bg-[#E7F2EF] transition-colors duration-200">3</button>
                <button
                    class="px-3 py-1 border border-[#A1C2BD] rounded text-[#19183B] hover:bg-[#E7F2EF] transition-colors duration-200">
                    Next
                </button>
            </div>
        </div>
    </div>
</div>
