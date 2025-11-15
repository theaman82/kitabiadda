<div class="min-h-screen bg-[#E7F2EF] py-8 px-4">
    <div class="max-w-7xl mx-auto">
        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[#19183B]">Edit Book</h1>
                <p class="text-[#708993] text-sm mt-1">Update the information of your existing book</p>
            </div>

            <div class="flex gap-3">
                <a wire:navigate href="{{ route('seller.books.list') }}"
                    class="px-4 py-2.5 bg-[#708993] text-white rounded-lg hover:bg-[#5a727a] transition-all duration-300 font-medium flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i>
                    Back to Books
                </a>
            </div>
        </div>

        <!-- Success Messages -->
        @if (session()->has('success'))
            <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg flex items-center gap-2">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session()->has('variant_success'))
            <div class="mb-6 p-4 bg-blue-100 border border-blue-400 text-blue-700 rounded-lg flex items-center gap-2">
                <i class="fas fa-check-circle"></i>
                {{ session('variant_success') }}
            </div>
        @endif

        @if (session()->has('error'))
            <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg flex items-center gap-2">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        <!-- Edit Book Form Card -->
        <div class="bg-white rounded-xl border border-[#A1C2BD] p-8">
            <form wire:submit.prevent="updateBook" class="space-y-8">
                <!-- Basic Information -->
                <div>
                    <h2 class="text-lg font-bold text-[#19183B] mb-4 flex items-center gap-2">
                        <i class="fas fa-info-circle"></i>
                        Basic Information
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-[#708993] mb-1">Title *</label>
                            <input type="text" wire:model="title"
                                class="w-full px-4 py-2 border border-[#A1C2BD] rounded-lg focus:ring-2 focus:ring-[#19183B] focus:outline-none transition-all duration-300"
                                placeholder="Enter book title">
                            @error('title')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#708993] mb-1">Slug</label>
                            <input type="text" value="{{ $book->slug ?? '' }}"
                                class="w-full px-4 py-2 border border-[#A1C2BD] rounded-lg bg-gray-50 text-gray-500 cursor-not-allowed"
                                readonly disabled>
                            <p class="text-xs text-[#708993] mt-1">Slug cannot be changed</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#708993] mb-1">Authors *</label>
                            <div class="space-y-2">
                                <!-- Search Input -->
                                <div class="relative mb-3">
                                    <input type="text" wire:model.live="authorSearch"
                                        wire:keydown.escape="resetAuthorSearch" placeholder="Search authors by name..."
                                        class="w-full px-4 py-2 border border-[#A1C2BD] rounded-lg focus:ring-2 focus:ring-[#19183B] focus:outline-none transition-all duration-300 pr-10">

                                    @if ($authorSearch)
                                        <button type="button" wire:click="resetAuthorSearch"
                                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    @else
                                        <div class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                                            <i class="fas fa-search"></i>
                                        </div>
                                    @endif
                                </div>

                                <!-- Search Results -->
                                @if ($authorSearch && count($searchResults) > 0)
                                    <div class="border border-[#A1C2BD] rounded-lg mb-3 max-h-48 overflow-y-auto">
                                        @foreach ($searchResults as $author)
                                            <div class="p-3 hover:bg-[#E7F2EF] cursor-pointer border-b border-[#A1C2BD] last:border-b-0 transition-colors duration-200"
                                                wire:click="addAuthor({{ $author->id }})">
                                                <div class="flex justify-between items-center">
                                                    <span class="text-[#19183B] font-medium">{{ $author->name }}</span>
                                                    <i class="fas fa-plus text-[#19183B] text-sm"></i>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @elseif($authorSearch && strlen($authorSearch) > 2)
                                    <div class="text-center p-4 text-gray-500 border border-[#A1C2BD] rounded-lg mb-3">
                                        <i class="fas fa-search mr-2"></i>No authors found for "{{ $authorSearch }}"
                                    </div>
                                @endif

                                <!-- Selected Authors -->
                                @if (count($selectedAuthors) > 0)
                                    <div class="mb-3">
                                        <label class="block text-sm font-medium text-[#19183B] mb-2">Selected
                                            Authors:</label>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach ($selectedAuthors as $authorId => $authorName)
                                                <div
                                                    class="bg-[#19183B] text-white px-3 py-2 rounded-lg flex items-center gap-2 group">
                                                    <span>{{ $authorName }}</span>
                                                    <button type="button"
                                                        wire:click="removeAuthor({{ $authorId }})"
                                                        class="hover:text-red-200 cursor-pointer transition-colors duration-200 w-4 h-4 flex items-center justify-center">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <!-- Help Text -->
                                @if (count($selectedAuthors) === 0)
                                    <p class="text-sm text-gray-500 mt-1">
                                        <i class="fas fa-info-circle mr-1"></i> Search and select authors above
                                    </p>
                                @endif
                            </div>
                            @error('author_ids')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#708993] mb-1">ISBN</label>
                            <input type="text" wire:model="isbn"
                                class="w-full px-4 py-2 border border-[#A1C2BD] rounded-lg focus:ring-2 focus:ring-[#19183B] focus:outline-none transition-all duration-300"
                                placeholder="Enter ISBN number">
                            @error('isbn')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#708993] mb-1">Publisher</label>
                            <div class="space-y-2">
                                <!-- Search Input -->
                                <div class="relative">
                                    <input type="text" wire:model.live="publisherSearch"
                                        placeholder="Search or type to create new publisher..."
                                        class="w-full px-4 py-2 border border-[#A1C2BD] rounded-lg focus:ring-2 focus:ring-[#19183B] focus:outline-none transition-all duration-300">

                                    @if ($publisherSearch)
                                        <button type="button" wire:click="clearPublisher"
                                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    @else
                                        <div class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                                            <i class="fas fa-search"></i>
                                        </div>
                                    @endif
                                </div>

                                <!-- Search Results -->
                                @if ($publisherSearch && count($publisherResults) > 0 && !$showNewPublisher)
                                    <div class="border border-[#A1C2BD] rounded-lg max-h-48 overflow-y-auto">
                                        @foreach ($publisherResults as $publisher)
                                            <div class="p-3 hover:bg-[#E7F2EF] cursor-pointer border-b border-[#A1C2BD] last:border-b-0 transition-colors duration-200"
                                                wire:click="selectPublisher({{ $publisher->id }})">
                                                <div class="flex justify-between items-center">
                                                    <span
                                                        class="text-[#19183B] font-medium">{{ $publisher->name }}</span>
                                                    <i class="fas fa-check text-[#19183B] text-sm"></i>
                                                </div>
                                            </div>
                                        @endforeach

                                        <!-- Create New Publisher Option -->
                                        <div class="p-3 hover:bg-[#E7F2EF] cursor-pointer border-t border-[#A1C2BD] bg-[#F8FDFB]"
                                            wire:click="showCreatePublisher">
                                            <div class="flex justify-between items-center">
                                                <span class="text-[#19183B] font-medium">Create
                                                    "{{ $publisherSearch }}"</span>
                                                <i class="fas fa-plus text-[#19183B] text-sm"></i>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Create New Publisher Form -->
                                @if ($showNewPublisher)
                                    <div class="border border-[#A1C2BD] rounded-lg p-4 bg-[#F8FDFB]">
                                        <div class="flex items-center gap-2 mb-3">
                                            <i class="fas fa-plus-circle text-green-600"></i>
                                            <span class="text-sm font-medium text-[#19183B]">Create New
                                                Publisher</span>
                                        </div>

                                        <div class="flex gap-2">
                                            <input type="text" wire:model="newPublisherName"
                                                placeholder="Enter publisher name"
                                                class="flex-1 border border-[#A1C2BD] rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-[#19183B] focus:outline-none transition-all duration-300">

                                            <button type="button" wire:click="createNewPublisher"
                                                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-all text-sm font-medium">
                                                Create
                                            </button>

                                            <button type="button" wire:click="cancelCreatePublisher"
                                                class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-all text-sm font-medium">
                                                Cancel
                                            </button>
                                        </div>

                                        @error('newPublisherName')
                                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                                        @enderror
                                    </div>
                                @endif

                                <!-- Selected Publisher Display -->
                                @if ($selectedPublisher)
                                    <div class="bg-[#E7F2EF] border border-[#A1C2BD] rounded-lg p-3">
                                        <div class="flex justify-between items-center">
                                            <div class="flex items-center gap-2">
                                                <i class="fas fa-check-circle text-green-600"></i>
                                                <span
                                                    class="text-[#19183B] font-medium">{{ $selectedPublisher->name }}</span>
                                            </div>
                                            <button type="button" wire:click="clearPublisher"
                                                class="text-red-500 hover:text-red-700 transition-colors cursor-pointer duration-200 w-6 h-6 flex items-center justify-center">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            @error('publisher_id')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#708993] mb-1">Edition</label>
                            <select wire:model="edition"
                                class="w-full px-4 py-2 border border-[#A1C2BD] rounded-lg focus:ring-2 focus:ring-[#19183B] focus:outline-none transition-all duration-300">
                                <option value="">Select Year</option>
                                @php $year = date('Y'); @endphp
                                @for ($y = $year; $y >= $year - 40; $y--)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endfor
                            </select>
                            @error('edition')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#708993] mb-1">Language *</label>
                            <select wire:model="language"
                                class="w-full px-4 py-2 border border-[#A1C2BD] rounded-lg focus:ring-2 focus:ring-[#19183B] focus:outline-none transition-all duration-300">
                                <option value="">Select Language</option>
                                <option value="English">English</option>
                                <option value="Hindi">Hindi</option>
                                <option value="Marathi">Marathi</option>
                                <option value="Bengali">Bengali</option>
                                <option value="Tamil">Tamil</option>
                                <option value="Other">Other</option>
                            </select>
                            @error('language')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Physical Details -->
                <div>
                    <h2 class="text-lg font-bold text-[#19183B] mb-4 flex items-center gap-2">
                        <i class="fas fa-ruler-combined"></i>
                        Physical Details
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-[#708993] mb-1">Total Pages</label>
                            <input type="number" wire:model="total_pages"
                                class="w-full px-4 py-2 border border-[#A1C2BD] rounded-lg focus:ring-2 focus:ring-[#19183B] focus:outline-none transition-all duration-300"
                                placeholder="Number of pages">
                            @error('total_pages')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#708993] mb-1">Height (cm)</label>
                            <input type="number" step="0.1" wire:model="height"
                                class="w-full px-4 py-2 border border-[#A1C2BD] rounded-lg focus:ring-2 focus:ring-[#19183B] focus:outline-none transition-all duration-300"
                                placeholder="Height in cm">
                            @error('height')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#708993] mb-1">Width (cm)</label>
                            <input type="number" step="0.1" wire:model="width"
                                class="w-full px-4 py-2 border border-[#A1C2BD] rounded-lg focus:ring-2 focus:ring-[#19183B] focus:outline-none transition-all duration-300"
                                placeholder="Width in cm">
                            @error('width')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#708993] mb-1">Weight (g)</label>
                            <input type="number" wire:model="weight"
                                class="w-full px-4 py-2 border border-[#A1C2BD] rounded-lg focus:ring-2 focus:ring-[#19183B] focus:outline-none transition-all duration-300"
                                placeholder="Weight in grams">
                            @error('weight')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Categorization -->
                <div>
                    <h2 class="text-lg font-bold text-[#19183B] mb-4 flex items-center gap-2">
                        <i class="fas fa-tags"></i>
                        Categorization
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-[#708993] mb-1">Category *</label>
                            <select wire:model="category_id"
                                class="w-full px-4 py-2 border border-[#A1C2BD] rounded-lg focus:ring-2 focus:ring-[#19183B] focus:outline-none transition-all duration-300">
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
                <!-- Book Variants -->
                <div>
                    <h2 class="text-lg font-bold text-[#19183B] mb-4 flex items-center gap-2">
                        <i class="fas fa-layer-group"></i>
                        Book Variants
                    </h2>
                    <!-- Add New Variant -->
                    <div class="bg-[#E7F2EF] border border-[#A1C2BD] rounded-lg p-6 mb-6">
                        <h3 class="text-md font-semibold text-[#19183B] mb-4">Add New Variant</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-[#708993] mb-1">Condition *</label>
                                <select wire:model="newVariant.condition"
                                    class="w-full px-3 py-2 border border-[#A1C2BD] rounded-lg text-sm focus:ring-2 focus:ring-[#19183B] focus:outline-none transition-all duration-300">
                                    <option value="new">New</option>
                                    <option value="old">Used</option>
                                </select>
                                @error('newVariant.condition')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-[#708993] mb-1">Price *</label>
                                <input type="number" step="0.01" wire:model="newVariant.price"
                                    class="w-full px-3 py-2 border border-[#A1C2BD] rounded-lg text-sm focus:ring-2 focus:ring-[#19183B] focus:outline-none transition-all duration-300"
                                    placeholder="Selling price">
                                @error('newVariant.price')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-[#708993] mb-1">MRP</label>
                                <input type="number" step="0.01" wire:model="newVariant.mrp"
                                    class="w-full px-3 py-2 border border-[#A1C2BD] rounded-lg text-sm focus:ring-2 focus:ring-[#19183B] focus:outline-none transition-all duration-300"
                                    placeholder="Maximum retail price">
                                @error('newVariant.mrp')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-[#708993] mb-1">Stock *</label>
                                <input type="number" wire:model="newVariant.quantity"
                                    class="w-full px-3 py-2 border border-[#A1C2BD] rounded-lg text-sm focus:ring-2 focus:ring-[#19183B] focus:outline-none transition-all duration-300"
                                    placeholder="Stock quantity">
                                @error('newVariant.quantity')
                                    <span class="text-red-500 text-xs">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="flex items-end gap-2">
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-[#708993] mb-1">SKU *</label>
                                    <div class="flex gap-2">
                                        <input type="text" wire:model="newVariant.sku"
                                            class="flex-1 px-3 py-2 border border-[#A1C2BD] rounded-lg text-sm focus:ring-2 focus:ring-[#19183B] focus:outline-none transition-all duration-300"
                                            placeholder="Stock keeping unit">
                                        <button type="button" wire:click="generateSku"
                                            class="px-3 py-2 bg-[#19183B] text-white rounded-lg text-sm hover:bg-[#2a2852] transition-all duration-300">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                    </div>
                                    @error('newVariant.sku')
                                        <span class="text-red-500 text-xs">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="flex items-end">
                                <button type="button" wire:click="addVariant" wire:loading.attr="disabled"
                                    class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm font-medium transition-all duration-300 flex items-center justify-center gap-2">
                                    <i class="fas fa-plus"></i>
                                    <span wire:loading.remove wire:target="addVariant">Add Variant</span>
                                    <span wire:loading wire:target="addVariant">
                                        <i class="fas fa-spinner fa-spin"></i> Adding...
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Existing Variants -->
                    <div class="space-y-4">
                        @if (count($variants) > 0)
                            @foreach ($variants as $index => $variant)
                                <div
                                    class="border border-[#A1C2BD] rounded-lg p-4 hover:border-[#19183B] transition-all duration-300">
                                    <div class="flex justify-between items-start mb-4">
                                        <div class="flex items-center gap-3">
                                            <span
                                                class="text-sm text-[#708993] font-mono">{{ $variant['sku'] }}</span>

                                            <!-- Status Toggle Button -->
                                            <button type="button"
                                                wire:click="toggleVariantStatus({{ $variant['id'] }})"
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $variant['status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                <i
                                                    class="fas {{ $variant['status'] === 'active' ? 'fa-check-circle' : 'fa-eye-slash' }} mr-1"></i>
                                                {{ $variant['status'] === 'active' ? 'Active' : 'Inactive' }}
                                            </button>
                                        </div>
                                        <button type="button" wire:click="deleteVariant({{ $variant['id'] }})"
                                            wire:confirm="Are you sure you want to delete this variant?"
                                            class="text-red-600 hover:text-red-800 transition-colors duration-200 flex items-center gap-1 text-sm">
                                            <i class="fas fa-trash"></i>
                                            Delete
                                        </button>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                        <div>
                                            <label
                                                class="block text-sm font-medium text-[#708993] mb-1">Condition</label>
                                            <select wire:model="variants.{{ $index }}.condition"
                                                wire:change="updateVariant({{ $variant['id'] }}, 'condition', $event.target.value)"
                                                class="w-full px-3 py-2 border border-[#A1C2BD] rounded-lg text-sm focus:ring-2 focus:ring-[#19183B] focus:outline-none transition-all duration-300">
                                                <option value="new"
                                                    {{ $variant['condition'] === 'new' ? 'selected' : '' }}>New
                                                </option>
                                                <option value="old"
                                                    {{ $variant['condition'] === 'old' ? 'selected' : '' }}>Used
                                                </option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-[#708993] mb-1">Price
                                                *</label>
                                            <input type="number" step="0.01"
                                                wire:model.live="variants.{{ $index }}.price"
                                                wire:change="updateVariant({{ $variant['id'] }}, 'price', $event.target.value)"
                                                class="w-full px-3 py-2 border border-[#A1C2BD] rounded-lg text-sm focus:ring-2 focus:ring-[#19183B] focus:outline-none transition-all duration-300">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-[#708993] mb-1">MRP</label>
                                            <input type="number" step="0.01"
                                                wire:model.live="variants.{{ $index }}.mrp"
                                                wire:change="updateVariant({{ $variant['id'] }}, 'mrp', $event.target.value)"
                                                class="w-full px-3 py-2 border border-[#A1C2BD] rounded-lg text-sm focus:ring-2 focus:ring-[#19183B] focus:outline-none transition-all duration-300">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-[#708993] mb-1">Stock
                                                *</label>
                                            <input type="number"
                                                wire:model.live="variants.{{ $index }}.quantity"
                                                wire:change="updateVariant({{ $variant['id'] }}, 'quantity', $event.target.value)"
                                                class="w-full px-3 py-2 border border-[#A1C2BD] rounded-lg text-sm focus:ring-2 focus:ring-[#19183B] focus:outline-none transition-all duration-300">
                                        </div>
                                    </div>
                                    <!-- Real-time update feedback -->
                                    <div class="mt-2">
                                        <div class="text-xs text-green-600 flex items-center gap-1" wire:loading
                                            wire:target="updateVariant({{ $variant['id'] }}, 'condition', $event.target.value)">
                                            <i class="fas fa-spinner fa-spin"></i> Updating condition...
                                        </div>
                                        <div class="text-xs text-green-600 flex items-center gap-1" wire:loading
                                            wire:target="updateVariant({{ $variant['id'] }}, 'price', $event.target.value)">
                                            <i class="fas fa-spinner fa-spin"></i> Updating price...
                                        </div>
                                        <div class="text-xs text-green-600 flex items-center gap-1" wire:loading
                                            wire:target="updateVariant({{ $variant['id'] }}, 'mrp', $event.target.value)">
                                            <i class="fas fa-spinner fa-spin"></i> Updating MRP...
                                        </div>
                                        <div class="text-xs text-green-600 flex items-center gap-1" wire:loading
                                            wire:target="updateVariant({{ $variant['id'] }}, 'quantity', $event.target.value)">
                                            <i class="fas fa-spinner fa-spin"></i> Updating quantity...
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-8 text-[#708993]">
                                <i class="fas fa-layer-group text-3xl mb-2"></i>
                                <p>No variants added yet</p>
                                <p class="text-sm">Add your first variant using the form above</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <h2 class="text-lg font-bold text-[#19183B] mb-4 flex items-center gap-2">
                        <i class="fas fa-align-left"></i>
                        Book Description
                    </h2>
                    <textarea wire:model="description" rows="5"
                        class="w-full px-4 py-3 border border-[#A1C2BD] rounded-lg focus:ring-2 focus:ring-[#19183B] focus:outline-none transition-all duration-300"
                        placeholder="Write detailed description about the book..."></textarea>
                    @error('description')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Images -->
                <div>
                    <h2 class="text-lg font-bold text-[#19183B] mb-4 flex items-center gap-2">
                        <i class="fas fa-images"></i>
                        Book Images
                    </h2>

                    <!-- Current Images -->
                    @if ($book->images && count($book->images) > 0)
                        <div class="mb-6">
                            <h3 class="text-md font-semibold text-[#19183B] mb-3">Current Images</h3>
                            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                                @foreach ($book->images as $image)
                                    <div class="relative group">
                                        <img src="{{ $image->image_path }}" alt="Book Image"
                                            class="w-full h-24 object-cover rounded-lg border border-[#A1C2BD]">
                                        @if ($image->is_primary)
                                            <span
                                                class="absolute top-1 left-1 bg-[#19183B] text-white text-xs px-2 py-1 rounded">Primary</span>
                                        @endif
                                        <div
                                            class="absolute inset-0 bg-black bg-opacity-50 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                            <button type="button"
                                                class="text-white hover:text-red-300 transition-colors duration-200">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Upload New Images -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-[#708993] mb-1">Cover Image</label>
                            <input type="file" wire:model="cover_image" accept="image/*"
                                class="block w-full text-sm text-[#708993] border border-[#A1C2BD] rounded-lg cursor-pointer bg-[#E7F2EF] focus:outline-none transition-all duration-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#19183B] file:text-white hover:file:bg-[#2a2852]">
                            <p class="text-xs text-[#708993] mt-1">Upload a new cover image (max: 5MB)</p>
                            @error('cover_image')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror

                            @if ($cover_image)
                                <div class="mt-2">
                                    <p class="text-sm text-[#19183B]">Preview:</p>
                                    <img src="{{ $cover_image->temporaryUrl() }}"
                                        class="h-20 w-20 object-cover rounded border mt-1">
                                </div>
                            @endif
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#708993] mb-1">Additional Images</label>
                            <input type="file" multiple wire:model="additional_images" accept="image/*"
                                class="block w-full text-sm text-[#708993] border border-[#A1C2BD] rounded-lg cursor-pointer bg-[#E7F2EF] focus:outline-none transition-all duration-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#19183B] file:text-white hover:file:bg-[#2a2852]">
                            <p class="text-xs text-[#708993] mt-1">Upload additional images (max: 5MB each)</p>
                            @error('additional_images.*')
                                <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                            @enderror

                            @if ($additional_images)
                                <div class="mt-2">
                                    <p class="text-sm text-[#19183B]">Previews:</p>
                                    <div class="flex flex-wrap gap-2 mt-1">
                                        @foreach ($additional_images as $image)
                                            <img src="{{ $image->temporaryUrl() }}"
                                                class="h-16 w-16 object-cover rounded border">
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end pt-6 border-t border-[#A1C2BD]">
                    <button type="submit" wire:loading.attr="disabled"
                        class="px-8 py-3 bg-[#19183B] text-white rounded-lg hover:bg-[#2a2852] transition-all duration-300 font-semibold flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fas fa-save"></i>
                        <span wire:loading.remove wire:target="updateBook">Update Book</span>
                        <span wire:loading wire:target="updateBook">
                            <i class="fas fa-spinner fa-spin"></i> Updating...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
