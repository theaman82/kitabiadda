<div class="w-full min-h-screen bg-[#E7F2EF] p-6">
    <div class="max-w-7xl mx-auto">
        <!-- Header Section -->
        <div class="w-full flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[#19183B] flex items-center gap-2">
                    <i class="fas fa-books"></i>
                    Manage Books
                </h1>
                <p class="text-[#708993] text-sm mt-1">View and manage all your books</p>
            </div>

            <a wire:navigate href="{{ route('seller.books.add') }}"
                class="px-5 py-2.5 bg-[#19183B] text-white rounded-lg hover:bg-[#2a2852] transition-all duration-300 flex items-center gap-2 font-medium">
                <i class="fas fa-plus"></i> Add New Book
            </a>
        </div>

        <!-- Flash Message -->
        @if (session()->has('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-md text-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Search and Filters -->
        <div class="flex flex-col sm:flex-row gap-4 mb-6">
            <div class="relative flex-1">
                <input type="search" wire:model.live.debounce.500ms="search"
                    placeholder="Search books by title, author, or ISBN..."
                    class="w-full pl-10 pr-4 py-2.5 border border-[#A1C2BD] rounded-lg bg-white focus:outline-none focus:border-[#19183B] focus:ring-2 focus:ring-[#19183B]/20 transition-all duration-300 text-[#19183B]">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-[#708993]"></i>
            </div>

            <div class="flex flex-wrap gap-3">
                <select wire:model.live="category_id"
                    class="border border-[#A1C2BD] rounded-lg px-3 py-2.5 bg-white text-[#19183B] focus:outline-none focus:border-[#19183B]">
                    <option value="">All Categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>

                <select wire:model.live="status"
                    class="border border-[#A1C2BD] rounded-lg px-3 py-2.5 bg-white text-[#19183B] focus:outline-none focus:border-[#19183B]">
                    <option value="">All Status</option>
                    <option value="in-stock">In Stock</option>
                    <option value="out-of-stock">Out of Stock</option>
                </select>

                <select wire:model.live="perPage"
                    class="border border-[#A1C2BD] rounded-lg px-3 py-2.5 bg-white text-[#19183B] focus:outline-none focus:border-[#19183B]">
                    <option>10</option>
                    <option>25</option>
                    <option>50</option>
                    <option>100</option>
                </select>

                <label class="flex items-center gap-2 text-[#19183B] text-sm">
                    <input type="checkbox" wire:model.live="showDrafts" class="rounded text-[#19183B]">
                    Show Drafts
                </label>

                <button wire:click="clearFilters"
                    class="px-3 py-2.5 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-all">
                    Clear
                </button>
            </div>
        </div>

        <!-- Books Table -->
        <div class="bg-white rounded-lg border border-[#A1C2BD] overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="bg-[#19183B] text-white text-sm font-medium">
                        <th class="px-4 py-3 text-left">S/N</th>
                        <th class="px-4 py-3 text-left">Book Details</th>
                        <th class="px-4 py-3 text-left">MRP</th>
                        <th class="px-4 py-3 text-left">Sell Price</th>
                        <th class="px-4 py-3 text-left">Category</th>
                        <th class="px-4 py-3 text-left">Language</th>
                        <th class="px-4 py-3 text-left">Stock</th>
                        <th class="px-4 py-3 text-left">Draft</th>
                        <th class="px-4 py-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E7F2EF]">
                    @forelse ($books as $index => $book)
                        <tr class="hover:bg-[#E7F2EF] transition-colors duration-200">
                            <td class="px-4 py-4 text-sm text-[#19183B] font-medium">
                                {{ $books->firstItem() + $index }}
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-12 bg-[#E7F2EF] rounded flex items-center justify-center overflow-hidden">
                                        @if ($book->primaryImage)
                                            <img src="{{ asset($book->primaryImage->image_path) }}"
                                                alt="{{ $book->title }}" class="w-full h-full object-cover">
                                        @else
                                            <i class="fas fa-book text-[#708993]"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-[#19183B] font-medium text-sm">{{ $book->title }}</p>
                                        @if ($book->publisher)
                                            <p class="text-[#708993] text-xs">by {{ $book->publisher->name }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <span class="text-[#19183B] font-medium">₹{{ number_format($book->mrp, 2) }}</span>
                            </td>
                            <td class="px-4 py-4">
                                <span class="text-[#19183B] font-medium">₹{{ number_format($book->price, 2) }}</span>
                            </td>
                            <td class="px-4 py-4">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#E7F2EF] text-[#19183B]">
                                    {{ $book->category?->name ?? '—' }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <span class="text-[#19183B] text-sm">{{ $book->language ?? '—' }}</span>
                            </td>
                            <td class="px-4 py-4">
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    {{ $book->quantity > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    <i class="fas fa-box mr-1"></i> {{ $book->quantity }}
                                </span>
                            </td>
                            <!-- Draft Toggle -->
                            <td class="px-4 py-4 text-center">
                                <button wire:click="toggleDraft({{ $book->id }})"
                                    class="text-[#19183B] hover:text-[#708993] flex items-center gap-1">
                                    <i class="fas {{ $book->is_draft ? 'fa-eye-slash' : 'fa-eye' }}"></i>
                                    {{ $book->is_draft ? 'Draft' : 'Published' }}
                                </button>

                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3 text-sm">
                                    <a href="{{ route('seller.books.view', $book->slug) }}"
                                        class="text-[#19183B] hover:text-[#708993] flex items-center gap-1">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                    <button wire:click="delete({{ $book->id }})"
                                        wire:confirm="Are you sure you want to delete this book?"
                                        class="text-red-500 hover:text-red-700 flex items-center gap-1">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-8 text-center text-[#708993]">
                                No books found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $books->onEachSide(1)->links() }}
        </div>
    </div>
</div>
