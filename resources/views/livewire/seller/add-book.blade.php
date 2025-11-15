<div class="max-w-7xl mx-auto min-h-screen py-4 px-2">
    @section('title')
        Add New Book
    @endsection

    <div class="bg-white rounded-xl border border-[#A1C2BD]">
        <!-- Header -->
        <div class="bg-[#19183B] p-6 text-white">
            <h1 class="text-2xl font-bold flex items-center gap-2">
                <i class="fas fa-book-open"></i>
                Add New Book
            </h1>
            <p class="text-gray-200 mt-1">Fill in the book details step by step</p>
        </div>

        <!-- Progress Steps -->
        <div class="px-6 pt-8">
            <div class="mb-10 relative">
                <div class="h-2 bg-gray-200 absolute top-5 left-0 w-full rounded-full z-0">
                    <div class="h-2 bg-[#19183B] rounded-full transition-all duration-500"
                        style="width: {{ $currentStep == 1 ? '0%' : ($currentStep == 2 ? '50%' : '100%') }};">
                    </div>
                </div>
                <div class="flex justify-between relative z-10">
                    @foreach ([1 => 'Basic Details', 2 => 'Book Details', 3 => 'Finalize'] as $step => $label)
                        <div class="text-center w-1/3">
                            <div
                                class="{{ $currentStep >= $step ? 'bg-[#19183B] text-white' : 'bg-white text-[#708993] border border-[#A1C2BD]' }}
                                            w-10 h-10 rounded-full flex items-center justify-center mx-auto mb-2 transition-all duration-300 font-medium">
                                @if ($currentStep > $step)
                                    <i class="fas fa-check text-sm"></i>
                                @else
                                    <span>{{ $step }}</span>
                                @endif
                            </div>
                            <div
                                class="text-sm font-medium {{ $currentStep >= $step ? 'text-[#19183B]' : 'text-[#708993]' }}">
                                {{ $label }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <form wire:submit.prevent="submit" class="px-6 pb-8">
            <!-- STEP 1 -->
            @if ($currentStep == 1)
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="form-group">
                            <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                <i class="fas fa-heading text-[#19183B] mr-2 text-sm"></i>
                                Title <span class="text-red-500 ml-1">*</span>
                                @if ($isExistingBook)
                                    @if ($hasModifiedFields)
                                        <span class="ml-2 text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">Creating New Book (Modified)</span>
                                    @else
                                        <span class="ml-2 text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Using Existing Book</span>
                                    @endif
                                @endif
                            </label>
                            
                            <div class="relative">
                                <input type="text" wire:model.live="title"
                                    placeholder="Start typing book title..."
                                    class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                                
                                @if ($title)
                                    <button type="button" wire:click="clearTitleSearch"
                                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                @endif
                            </div>

                            <!-- Search Results -->
                            @if ($title && !$isExistingBook)
                                <div class="border border-[#A1C2BD] rounded-lg mt-2 max-h-48 overflow-y-auto">
                                    @if (count($existingBooks) > 0)
                                        @foreach ($existingBooks as $book)
                                            <div class="p-3 hover:bg-[#E7F2EF] cursor-pointer border-b border-[#A1C2BD] last:border-b-0 transition-colors duration-200"
                                                wire:click="selectExistingBook({{ $book->id }})">
                                                <div class="flex justify-between items-center">
                                                    <div>
                                                        <span class="text-[#19183B] font-medium">{{ $book->title }}</span>
                                                        <div class="text-sm text-gray-600">
                                                            {{ $book->authors->pluck('name')->join(', ') }} • 
                                                            {{ $book->category->name }} • 
                                                            @if($book->isbn) ISBN: {{ $book->isbn }} @endif
                                                        </div>
                                                    </div>
                                                    <i class="fas fa-check text-green-600 text-sm"></i>
                                                </div>
                                            </div>
                                        @endforeach
                                    @elseif(strlen($title) > 2)
                                        <div class="text-center p-3 text-gray-500">
                                            <i class="fas fa-search mr-2"></i>No existing books found for "{{ $title }}"
                                            <p class="text-sm mt-1">Continue typing to create a new book</p>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            @error('title')
                                <p class="text-red-500 text-sm mt-2 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                </p>
                            @enderror
                            
                            @if ($title)
                                <div class="mt-2 text-sm text-[#19183B] font-medium">
                                    <i class="fas fa-link mr-1"></i> Generated Slug: {{ $slug }}
                                </div>
                            @endif

                            <!-- Selected Book Info -->
                            @if ($isExistingBook && $selectedExistingBook)
                                <div class="mt-3 p-3 {{ $hasModifiedFields ? 'bg-yellow-50 border-yellow-200' : 'bg-green-50 border-green-200' }} border rounded-lg">
                                    <div class="flex justify-between items-center">
                                        <div class="flex items-center gap-2">
                                            <i class="fas {{ $hasModifiedFields ? 'fa-edit text-yellow-600' : 'fa-check-circle text-green-600' }}"></i>
                                            <div>
                                                @if ($hasModifiedFields)
                                                    <span class="text-[#19183B] font-medium">Creating New Book from:</span>
                                                @else
                                                    <span class="text-[#19183B] font-medium">Using existing book:</span>
                                                @endif
                                                <span class="{{ $hasModifiedFields ? 'text-yellow-700' : 'text-green-700' }} ml-2">{{ $selectedExistingBook->title }}</span>
                                            </div>
                                        </div>
                                        <button type="button" wire:click="clearExistingBook"
                                            class="text-red-500 hover:text-red-700 transition-colors duration-200 w-6 h-6 flex items-center justify-center">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>
                                    <p class="text-sm {{ $hasModifiedFields ? 'text-yellow-600' : 'text-green-600' }} mt-1">
                                        @if ($hasModifiedFields)
                                            You've modified some fields. A new book will be created with your changes.
                                        @else
                                            Basic details auto-filled. You're adding a new variant of this book.
                                        @endif
                                    </p>
                                </div>
                            @endif
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                <i class="fas fa-barcode text-[#19183B] mr-2 text-sm"></i>
                                SKU <span class="text-red-500 ml-1">*</span>
                            </label>
                            <div class="flex gap-3">
                                <input type="text" wire:model.live="sku" readonly
                                    class="flex-1 border border-[#A1C2BD] rounded-lg p-3 bg-[#E7F2EF] text-[#19183B]">
                                <button type="button" wire:click="generateSku" wire:loading.attr="disabled"
                                    wire:target="generateSku"
                                    class="bg-[#19183B] hover:bg-[#2a2852] text-white px-5 py-3 rounded-lg transition-all duration-300 flex items-center gap-2">
                                    <span wire:loading.remove wire:target="generateSku">
                                        <i class="fas fa-sync-alt"></i> Generate
                                    </span>
                                    <span wire:loading wire:target="generateSku">
                                        <i class="fas fa-spinner fa-spin"></i> Generating...
                                    </span>
                                </button>
                            </div>
                            @error('sku')
                                <p class="text-red-500 text-sm mt-2 flex items-center"><i
                                        class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="form-group">
                            <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                <i class="fas fa-tags text-[#19183B] mr-2 text-sm"></i>
                                Category <span class="text-red-500 ml-1">*</span>
                                @if ($isExistingBook && !$hasModifiedFields)
                                    <span class="ml-2 text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Auto-filled</span>
                                @endif
                            </label>
                            <select wire:model.live="category_id"
                                class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="text-red-500 text-sm mt-2 flex items-center"><i
                                        class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                <i class="fas fa-user-edit text-[#19183B] mr-2 text-sm"></i>
                                Authors <span class="text-red-500 ml-1">*</span>
                                @if ($isExistingBook && !$hasModifiedFields)
                                    <span class="ml-2 text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Auto-filled</span>
                                @endif
                            </label>

                            <!-- Search Input -->
                            <div class="relative mb-3">
                                <input type="text" wire:model.live="authorSearch"
                                    wire:keydown.escape="resetAuthorSearch" 
                                    placeholder="Search authors by name..."
                                    class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B] pr-10">
                                
                                @if ($authorSearch)
                                    <button type="button" wire:click="resetAuthorSearch"
                                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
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
                                    <label class="block text-sm font-medium text-[#19183B] mb-2">Selected Authors:</label>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach ($selectedAuthors as $authorId => $authorName)
                                            <div
                                                class="bg-[#19183B] text-white px-3 py-2 rounded-lg flex items-center gap-2 group">
                                                <span>{{ $authorName }}</span>
                                                <button type="button" wire:click="removeAuthor({{ $authorId }})"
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

                            <!-- Validation Errors -->
                            @error('author_ids')
                                <p class="text-red-500 text-sm mt-2 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                </p>
                            @enderror
                            @error('author_ids.*')
                                <p class="text-red-500 text-sm mt-2 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                </p>
                            @enderror

                            <!-- Help Text -->
                            @if (count($selectedAuthors) === 0)
                                <p class="text-sm text-gray-500 mt-1">
                                    <i class="fas fa-info-circle mr-1"></i> Search and select authors above
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="form-group">
                            <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                <i class="fas fa-calendar-alt text-[#19183B] mr-2 text-sm"></i>
                                Edition
                                @if ($isExistingBook && !$hasModifiedFields)
                                    <span class="ml-2 text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Auto-filled</span>
                                @endif
                            </label>
                            <select wire:model.live="edition"
                                class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                                <option value="">Select Year</option>
                                @php $year = date('Y'); @endphp
                                @for ($y = $year; $y >= $year - 40; $y--)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endfor
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                <i class="fas fa-print text-[#19183B] mr-2 text-sm"></i>
                                Publisher
                                @if ($isExistingBook && !$hasModifiedFields)
                                    <span class="ml-2 text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Auto-filled</span>
                                @endif
                            </label>

                            <div class="space-y-2">
                                <!-- Search Input -->
                                <div class="relative">
                                    <input type="text" wire:model.live="publisherSearch"
                                        placeholder="Search or type to create new publisher..."
                                        class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">

                                    @if ($publisherSearch)
                                        <button type="button" wire:click="clearPublisher"
                                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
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
                                            <span class="text-sm font-medium text-[#19183B]">Create New Publisher</span>
                                        </div>

                                        <div class="flex gap-2">
                                            <input type="text" wire:model="newPublisherName"
                                                placeholder="Enter publisher name"
                                                class="flex-1 border border-[#A1C2BD] rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none">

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
                        </div>
                    </div>
                </div>

                <div class="mt-8 text-right">
                    <button type="button" wire:click="nextStep" wire:loading.attr="disabled" wire:target="nextStep"
                        class="bg-[#19183B] hover:bg-[#2a2852] text-white px-8 py-3 rounded-lg transition-all duration-300 flex items-center gap-2 ml-auto">
                        <span wire:loading.remove wire:target="nextStep">Continue <i
                                class="fas fa-arrow-right ml-1"></i></span>
                        <span wire:loading wire:target="nextStep">
                            <i class="fas fa-spinner fa-spin"></i> Loading...
                        </span>
                    </button>
                </div>
            @endif

            <!-- STEP 2 -->
            @if ($currentStep == 2)
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="form-group">
                            <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                <i class="fas fa-language text-[#19183B] mr-2 text-sm"></i>
                                Language <span class="text-red-500 ml-1">*</span>
                                @if ($isExistingBook && !$hasModifiedFields)
                                    <span class="ml-2 text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Auto-filled</span>
                                @endif
                            </label>
                            <select wire:model.live="language"
                                class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                                <option value="">Select Language</option>
                                <option value="English">English</option>
                                <option value="Hindi">Hindi</option>
                                <option value="Marathi">Marathi</option>
                                <option value="Bengali">Bengali</option>
                                <option value="Tamil">Tamil</option>
                            </select>
                            @error('language')
                                <p class="text-red-500 text-sm mt-2 flex items-center"><i
                                        class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                <i class="fas fa-file-alt text-[#19183B] mr-2 text-sm"></i>
                                Total Pages
                                @if ($isExistingBook && !$hasModifiedFields)
                                    <span class="ml-2 text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Auto-filled</span>
                                @endif
                            </label>
                            <input type="number" wire:model.live="total_pages"
                                class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="form-group">
                            <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                <i class="fas fa-fingerprint text-[#19183B] mr-2 text-sm"></i>
                                ISBN
                                @if ($isExistingBook && !$hasModifiedFields)
                                    <span class="ml-2 text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Auto-filled</span>
                                @endif
                            </label>
                            <input type="text" wire:model.live="isbn"
                                class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                <i class="fas fa-tag text-[#19183B] mr-2 text-sm"></i>
                                Price selling (₹) <span class="text-red-500 ml-1">*</span>
                            </label>
                            <input type="number" step="0.01" wire:model.live.defer="price"
                                class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                            @error('price')
                                <p class="text-red-500 text-sm mt-2 flex items-center"><i
                                        class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="form-group">
                            <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                <i class="fas fa-receipt text-[#19183B] mr-2 text-sm"></i>
                                MRP (₹)
                            </label>
                            <input type="number" step="0.01" wire:model.live.defer="mrp"
                                class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                            @error('mrp')
                                <p class="text-red-500 text-sm mt-2 flex items-center"><i
                                        class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                            <i class="fas fa-align-left text-[#19183B] mr-2 text-sm"></i>
                            Description
                            @if ($isExistingBook && !$hasModifiedFields)
                                <span class="ml-2 text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Auto-filled</span>
                            @endif
                        </label>
                        <textarea wire:model.live="description" rows="4"
                            class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]"></textarea>
                    </div>
                </div>

                <div class="mt-8 flex justify-between">
                    <button type="button" wire:click="previousStep" wire:loading.attr="disabled"
                        wire:target="previousStep"
                        class="bg-[#708993] hover:bg-[#5a727a] text-white px-8 py-3 rounded-lg transition-all duration-300 flex items-center gap-2">
                        <i class="fas fa-arrow-left mr-1"></i>
                        <span wire:loading.remove wire:target="previousStep">Previous</span>
                        <span wire:loading wire:target="previousStep">
                            <i class="fas fa-spinner fa-spin"></i> Loading...
                        </span>
                    </button>
                    <button type="button" wire:click="nextStep" wire:loading.attr="disabled" wire:target="nextStep"
                        class="bg-[#19183B] hover:bg-[#2a2852] text-white px-8 py-3 rounded-lg transition-all duration-300 flex items-center gap-2">
                        <span wire:loading.remove wire:target="nextStep">Continue <i
                                class="fas fa-arrow-right ml-1"></i></span>
                        <span wire:loading wire:target="nextStep">
                            <i class="fas fa-spinner fa-spin"></i> Loading...
                        </span>
                    </button>
                </div>
            @endif

            <!-- STEP 3 -->
            @if ($currentStep == 3)
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="form-group">
                            <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                <i class="fas fa-star text-[#19183B] mr-2 text-sm"></i>
                                Condition <span class="text-red-500 ml-1">*</span>
                            </label>
                            <select wire:model.live="condition"
                                class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                                <option value="">Select Condition</option>
                                <option value="new">New</option>
                                <option value="old">Used</option>
                            </select>
                            @error('condition')
                                <p class="text-red-500 text-sm mt-2 flex items-center"><i
                                        class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                <i class="fas fa-boxes text-[#19183B] mr-2 text-sm"></i>
                                Quantity <span class="text-red-500 ml-1">*</span>
                            </label>
                            <input type="number" wire:model.live="quantity"
                                class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                            @error('quantity')
                                <p class="text-red-500 text-sm mt-2 flex items-center"><i
                                        class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="form-group">
                            <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                <i class="fas fa-arrows-alt-v text-[#19183B] mr-2 text-sm"></i>
                                Height (cm)
                                @if ($isExistingBook && !$hasModifiedFields)
                                    <span class="ml-2 text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Auto-filled</span>
                                @endif
                            </label>
                            <input type="text" wire:model.live="height"
                                class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                <i class="fas fa-arrows-alt-h text-[#19183B] mr-2 text-sm"></i>
                                Width (cm)
                                @if ($isExistingBook && !$hasModifiedFields)
                                    <span class="ml-2 text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Auto-filled</span>
                                @endif
                            </label>
                            <input type="text" wire:model.live="width"
                                class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                        </div>

                        <div class="form-group">
                            <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                <i class="fas fa-weight text-[#19183B] mr-2 text-sm"></i>
                                Weight (gm)
                                @if ($isExistingBook && !$hasModifiedFields)
                                    <span class="ml-2 text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Auto-filled</span>
                                @endif
                            </label>
                            <input type="text" wire:model.live="weight"
                                class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="block text-sm font-medium text-[#19183B] mb-3 flex items-center">
                            <i class="fas fa-images text-[#19183B] mr-2"></i>
                            Add Book Images (First image will be primary)
                            @if ($isExistingBook && !$hasModifiedFields)
                                <span class="ml-2 text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">Optional for variants</span>
                            @endif
                        </label>
                        
                        @if (!$isExistingBook || $hasModifiedFields)
                            <div
                                class="border-2 border-dashed border-[#A1C2BD] rounded-lg p-6 text-center transition-all duration-300 hover:border-[#19183B] bg-[#E7F2EF]">
                                <input type="file" accept="image/*" multiple wire:model.live="images" class="hidden"
                                    id="image-upload">
                                <label for="image-upload" class="cursor-pointer block">
                                    <i class="fas fa-cloud-upload-alt text-3xl text-[#19183B] mb-3"></i>
                                    <p class="text-[#19183B] font-medium">Click to upload images</p>
                                    <p class="text-[#708993] text-sm mt-1">PNG, JPG, JPEG up to 5MB each</p>
                                </label>
                            </div>

                            <!-- Image Previews -->
                            <div class="space-y-4">
                                <!-- Image preview area -->
                                <div class="flex flex-wrap gap-4 mt-6">
                                    @if ($uploadingImages)
                                        <div class="flex space-x-4">
                                            <div
                                                class="bg-[#E7F2EF] border-2 border-dashed border-[#A1C2BD] rounded-lg w-28 h-28 flex items-center justify-center animate-pulse">
                                                <i class="fas fa-spinner fa-spin text-[#19183B]"></i>
                                            </div>
                                        </div>
                                    @elseif ($images)
                                        @foreach ($images as $index => $image)
                                            <div class="relative group">
                                                <img src="{{ $image->temporaryUrl() }}"
                                                    class="h-28 w-28 object-cover rounded-lg border border-[#A1C2BD] transition-all duration-300">
                                                @if ($index === 0)
                                                    <span
                                                        class="absolute top-2 left-2 bg-[#19183B] text-white text-xs px-2 py-1 rounded">Primary</span>
                                                @endif
                                                <button type="button" wire:click="removeImage({{ $index }})"
                                                    class="absolute -top-2 -right-2 bg-red-500 text-white w-6 h-6 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        @endforeach
                                    @endif

                                    <!-- Add more button (shows when less than 4 images) -->
                                    @if (count($images) < 4)
                                        <label for="singleImageUpload" class="cursor-pointer">
                                            <div
                                                class="bg-[#E7F2EF] border-2 border-dashed border-[#A1C2BD] rounded-lg w-28 h-28 flex flex-col items-center justify-center text-[#19183B] hover:bg-[#D4E8E3] transition-colors duration-300">
                                                <i class="fas fa-plus text-xl mb-2"></i>
                                                <span class="text-xs text-center">Add Image</span>
                                                <span class="text-xs text-gray-500 mt-1">{{ count($images) }}/4</span>
                                            </div>
                                        </label>
                                    @endif
                                </div>

                                <!-- Hidden file input for single selection -->
                                <input type="file" id="singleImageUpload" wire:model="images" accept="image/*"
                                    class="hidden" {{ count($images) >= 4 ? 'disabled' : '' }}>

                                @error('images')
                                    <span class="text-red-500 text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </span>
                                @enderror

                                <!-- Instruction text -->
                                <p class="text-sm text-gray-500 mt-2">
                                    Select images one by one. Maximum 4 images allowed.
                                </p>
                            </div>
                        @else
                            <div class="border-2 border-dashed border-[#A1C2BD] rounded-lg p-6 text-center bg-[#E7F2EF]">
                                <i class="fas fa-info-circle text-3xl text-blue-600 mb-3"></i>
                                <p class="text-blue-600 font-medium">Adding variant for existing book</p>
                                <p class="text-blue-500 text-sm mt-1">Images are optional when adding variants</p>
                                
                                <!-- Optional image upload for variants -->
                                <div class="mt-4">
                                    <input type="file" accept="image/*" multiple wire:model.live="images" class="hidden" id="variant-image-upload">
                                    <label for="variant-image-upload" class="cursor-pointer inline-flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                        <i class="fas fa-camera"></i>
                                        Add Variant-specific Images
                                    </label>
                                </div>
                            </div>
                            
                            <!-- Image preview for variants -->
                            @if ($images && count($images) > 0)
                                <div class="flex flex-wrap gap-4 mt-4">
                                    @foreach ($images as $index => $image)
                                        <div class="relative group">
                                            <img src="{{ $image->temporaryUrl() }}"
                                                class="h-28 w-28 object-cover rounded-lg border border-[#A1C2BD]">
                                            <button type="button" wire:click="removeImage({{ $index }})"
                                                class="absolute -top-2 -right-2 bg-red-500 text-white w-6 h-6 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        @endif
                    </div>
                </div>

                <div class="mt-8 flex justify-between">
                    <button type="button" wire:click="previousStep"
                        class="bg-gray-600 hover:bg-gray-700 text-white px-8 py-3 rounded-lg transition-all duration-300 flex items-center gap-2">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Previous
                    </button>

                    <button type="button" wire:click="saveAsDraft"
                        class="bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-3 rounded-lg transition-all duration-300 flex items-center gap-2">
                        <span wire:loading.remove wire:target="saveAsDraft">
                            <i class="fas fa-save mr-1"></i> Save as Draft
                        </span>
                        <span wire:loading wire:target="saveAsDraft">
                            <i class="fas fa-spinner fa-spin"></i> Saving...
                        </span>
                    </button>

                    <button type="submit"
                        class="bg-[#19183B] hover:bg-[#2a2852] text-white px-8 py-3 rounded-lg transition-all duration-300 flex items-center gap-2">
                        <span wire:loading.remove>
                            <i class="fas fa-check mr-1"></i> 
                            {{ $isExistingBook && !$hasModifiedFields ? 'Add Variant' : 'Submit Book' }}
                        </span>
                        <span wire:loading>
                            <i class="fas fa-spinner fa-spin"></i> 
                            {{ $isExistingBook && !$hasModifiedFields ? 'Adding Variant...' : 'Submitting...' }}
                        </span>
                    </button>
                </div>
            @endif
        </form>
    </div>
</div>