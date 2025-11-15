<div class="min-h-screen py-8 px-4">
    <div class="max-w-7xl mx-auto">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[#19183B]">
                    {{ $editing ? 'Edit Book' : 'Book Details' }}
                </h1>
                <p class="text-[#708993] text-sm mt-1">
                    {{ $editing ? 'Update book information' : 'Complete information about the selected book' }}
                </p>
            </div>

            <div class="flex gap-3">
                <a wire:navigate href="{{ route('seller.books.list') }}"
                    class="px-4 py-2.5 bg-[#708993] text-white rounded-lg hover:bg-[#5a727a] transition-all duration-300 font-medium flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i>
                    Back to Books
                </a>

                @if (!$editing)
                    <button wire:click="startEditing"
                        class="px-4 py-2.5 bg-[#19183B] text-white rounded-lg hover:bg-[#2a2852] transition-all duration-300 font-medium flex items-center gap-2">
                        <i class="fas fa-edit"></i>
                        Edit Book
                    </button>
                @else
                    <div class="flex gap-2">
                        <button wire:click="save"
                            class="px-4 py-2.5 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-all duration-300 font-medium flex items-center gap-2">
                            <i class="fas fa-save"></i>
                            Save Changes
                        </button>
                        <button wire:click="cancel"
                            class="px-4 py-2.5 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-all duration-300 font-medium flex items-center gap-2">
                            <i class="fas fa-times"></i>
                            Cancel
                        </button>
                    </div>
                @endif
            </div>
        </div>

        {{-- Main Card --}}
        <div class="bg-white rounded-xl border border-[#A1C2BD] overflow-hidden shadow-sm">
            <div class="grid lg:grid-cols-3 gap-8 p-8">

                {{-- LEFT: Cover & Basic Info --}}
                <div class="lg:col-span-1">
                    <div class="bg-[#E7F2EF] rounded-lg p-6 text-center border border-[#A1C2BD]">
                        {{-- Cover Image --}}
                        <div class="w-48 h-64 mx-auto bg-white rounded-lg shadow-md mb-6 overflow-hidden relative">
                            @if ($editing)
                                <input type="file" wire:model="newCover" class="hidden" id="cover-upload">
                                <img src="{{ $coverUrl }}" class="w-full h-full object-cover" alt="Cover preview">
                                <label for="cover-upload"
                                    class="cursor-pointer absolute inset-0 flex flex-col items-center justify-center bg-black/30 hover:bg-black/50 transition-colors">
                                    <i class="fas fa-camera text-white text-2xl mb-2"></i>
                                    <span class="text-white font-medium text-sm">
                                        {{ $newCover ? 'Change Cover' : 'Upload Cover' }}
                                    </span>
                                </label>
                            @else
                                <img src="{{ $book->primaryImage?->image_path ?? asset('images/no-image.png') }}"
                                    class="w-full h-full object-cover" alt="{{ $book->title }}">
                            @endif
                        </div>

                        {{-- Title & Authors --}}
                        @if ($editing)
                            <input type="text" wire:model="title"
                                class="w-full border border-[#A1C2BD] rounded-lg px-4 py-3 mb-4 text-lg font-bold text-center bg-white"
                                placeholder="Book Title">
                            
                            {{-- Authors Search & Selection --}}
                            <div class="space-y-3">
                                <div class="relative">
                                    <input type="text" wire:model.live="authorSearch" 
                                        placeholder="Search authors..."
                                        class="w-full border border-[#A1C2BD] rounded-lg px-4 py-2 text-sm bg-white">
                                    @if($authorSearch)
                                        <button wire:click="$set('authorSearch', '')"
                                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    @endif
                                </div>

                                {{-- Search Results --}}
                                @if($authorSearch && count($searchResults) > 0)
                                    <div class="border border-[#A1C2BD] rounded-lg max-h-32 overflow-y-auto">
                                        @foreach($searchResults as $author)
                                            <div class="p-2 hover:bg-[#A1C2BD] cursor-pointer border-b border-[#A1C2BD] last:border-b-0"
                                                wire:click="addAuthor({{ $author->id }})">
                                                <div class="flex justify-between items-center">
                                                    <span class="text-sm">{{ $author->name }}</span>
                                                    <i class="fas fa-plus text-xs"></i>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                {{-- Selected Authors --}}
                                @if(count($selectedAuthors) > 0)
                                    <div class="flex flex-wrap gap-2">
                                        @foreach($selectedAuthors as $authorId => $authorName)
                                            <div class="bg-[#19183B] text-white px-3 py-1 rounded-full flex items-center gap-2 text-sm">
                                                <span>{{ $authorName }}</span>
                                                <button type="button" wire:click="removeAuthor({{ $authorId }})"
                                                    class="hover:text-red-200">
                                                    <i class="fas fa-times text-xs"></i>
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @else
                            <h2 class="text-xl font-bold text-[#19183B] mb-3">{{ $book->title }}</h2>
                            <div class="space-y-1">
                                @foreach($book->authors as $author)
                                    <p class="text-[#708993] text-sm">by {{ $author->name }}</p>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Quick Stats --}}
                    <div class="mt-6 grid grid-cols-2 gap-4">
                        <div class="bg-[#E7F2EF] rounded-lg p-4 text-center border border-[#A1C2BD]">
                            <div class="text-2xl font-bold text-[#19183B]">
                                {{ $book->variants->sum('quantity') }}
                            </div>
                            <div class="text-[#708993] text-sm">Total Stock</div>
                        </div>
                        <div class="bg-[#E7F2EF] rounded-lg p-4 text-center border border-[#A1C2BD]">
                            <div class="text-2xl font-bold text-[#19183B]">
                                {{ $book->variants->count() }}
                            </div>
                            <div class="text-[#708993] text-sm">Variants</div>
                        </div>
                    </div>
                </div>

                {{-- RIGHT: Details --}}
                <div class="lg:col-span-2">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                        {{-- BASIC INFORMATION --}}
                        <div class="space-y-6">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-info-circle text-[#19183B]"></i>
                                <h3 class="text-lg font-bold text-[#19183B]">Basic Information</h3>
                            </div>
                            
                            <div class="space-y-4">
                                @foreach ([
                                    ['label' => 'ISBN', 'key' => 'isbn', 'icon' => 'barcode'],
                                    ['label' => 'Edition', 'key' => 'edition', 'icon' => 'calendar-alt'],
                                    ['label' => 'Publisher', 'key' => 'publisherName', 'icon' => 'print'],
                                    ['label' => 'Language', 'key' => 'language', 'icon' => 'language']
                                ] as $field)
                                    <div class="flex items-center gap-3">
                                        <i class="fas fa-{{ $field['icon'] }} text-[#708993] w-5"></i>
                                        <div class="flex-1">
                                            <label class="block text-sm font-medium text-[#708993]">{{ $field['label'] }}</label>
                                            @if ($editing)
                                                <input type="text" wire:model="{{ $field['key'] }}"
                                                    class="w-full border border-[#A1C2BD] rounded-lg px-3 py-2 text-sm bg-white">
                                            @else
                                                <p class="text-[#19183B] font-medium text-sm">
                                                    {{ $book->{$field['key']} ?? ($field['key'] === 'publisherName' ? $book->publisher?->name ?? 'N/A' : 'N/A') }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach

                                {{-- Category --}}
                                <div class="flex items-center gap-3">
                                    <i class="fas fa-tags text-[#708993] w-5"></i>
                                    <div class="flex-1">
                                        <label class="block text-sm font-medium text-[#708993]">Category</label>
                                        @if ($editing)
                                            <select wire:model="selectedCategoryId"
                                                class="w-full border border-[#A1C2BD] rounded-lg px-3 py-2 text-sm bg-white">
                                                <option value="">Select Category</option>
                                                @foreach ($categories as $cat)
                                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                                @endforeach
                                            </select>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-[#E7F2EF] text-[#19183B]">
                                                {{ $book->category?->name ?? 'N/A' }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- PHYSICAL DETAILS --}}
                        <div class="space-y-6">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-ruler-combined text-[#19183B]"></i>
                                <h3 class="text-lg font-bold text-[#19183B]">Physical Details</h3>
                            </div>
                            
                            <div class="space-y-4">
                                @foreach ([
                                    ['label' => 'Pages', 'key' => 'total_pages', 'icon' => 'file-alt', 'suffix' => ' Pages'],
                                    ['label' => 'Height', 'key' => 'height', 'icon' => 'arrows-alt-v', 'suffix' => ' cm'],
                                    ['label' => 'Width', 'key' => 'width', 'icon' => 'arrows-alt-h', 'suffix' => ' cm'],
                                    ['label' => 'Weight', 'key' => 'weight', 'icon' => 'weight', 'suffix' => ' g']
                                ] as $field)
                                    <div class="flex items-center gap-3">
                                        <i class="fas fa-{{ $field['icon'] }} text-[#708993] w-5"></i>
                                        <div class="flex-1">
                                            <label class="block text-sm font-medium text-[#708993]">{{ $field['label'] }}</label>
                                            @if ($editing)
                                                <input type="number" wire:model="{{ $field['key'] }}"
                                                    class="w-full border border-[#A1C2BD] rounded-lg px-3 py-2 text-sm bg-white">
                                            @else
                                                <p class="text-[#19183B] font-medium text-sm">
                                                    {{ $book->{$field['key']} ?? '0' }}{{ $field['suffix'] }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- DESCRIPTION --}}
                    <div class="mt-8 pt-8 border-t border-[#A1C2BD]">
                        <div class="flex items-center gap-2 mb-4">
                            <i class="fas fa-align-left text-[#19183B]"></i>
                            <h3 class="text-lg font-bold text-[#19183B]">Book Description</h3>
                        </div>
                        @if ($editing)
                            <textarea wire:model="description" rows="4" 
                                class="w-full border border-[#A1C2BD] rounded-lg p-4 bg-white resize-none"></textarea>
                        @else
                            <p class="text-[#19183B] leading-relaxed bg-[#E7F2EF] p-4 rounded-lg border border-[#A1C2BD]">
                                {{ $book->description ?? 'No description available.' }}
                            </p>
                        @endif
                    </div>

                    {{-- BOOK VARIANTS --}}
                    <div class="mt-8 pt-8 border-t border-[#A1C2BD]">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-layer-group text-[#19183B]"></i>
                                <h3 class="text-lg font-bold text-[#19183B]">Book Variants</h3>
                            </div>
                            @if($editing)
                                <button wire:click="addVariant"
                                    class="px-4 py-2 bg-[#19183B] text-white rounded-lg hover:bg-[#2a2852] transition-all flex items-center gap-2 text-sm">
                                    <i class="fas fa-plus"></i> Add Variant
                                </button>
                            @endif
                        </div>

                        <div class="space-y-3">
                            @forelse($book->variants as $variant)
                                <div class="bg-[#E7F2EF] border border-[#A1C2BD] rounded-lg p-4">
                                    <div class="flex justify-between items-start">
                                        <div class="space-y-2">
                                            <div class="flex items-center gap-3">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                                    {{ $variant->condition === 'new' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                                    {{ ucfirst($variant->condition) }}
                                                </span>
                                                <span class="text-sm text-[#708993]">{{ $variant->sku }}</span>
                                            </div>
                                            <div class="flex items-center gap-4 text-sm">
                                                <span class="font-medium">₹{{ number_format($variant->price, 2) }}</span>
                                                @if($variant->mrp > $variant->price)
                                                    <span class="text-[#708993] line-through">₹{{ number_format($variant->mrp, 2) }}</span>
                                                @endif
                                                <span class="{{ $variant->quantity > 0 ? 'text-green-600' : 'text-red-600' }} font-medium">
                                                    {{ $variant->quantity }} in stock
                                                </span>
                                            </div>
                                        </div>
                                        @if($editing)
                                            <div class="flex gap-2">
                                                <button wire:click="editVariant({{ $variant->id }})"
                                                    class="text-blue-600 hover:text-blue-800">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button wire:click="deleteVariant({{ $variant->id }})" 
                                                    wire:confirm="Are you sure you want to delete this variant?"
                                                    class="text-red-600 hover:text-red-800">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-8 text-[#708993]">
                                    <i class="fas fa-box-open text-3xl mb-2"></i>
                                    <p>No variants added yet.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    {{-- IMAGES GALLERY --}}
                    <div class="mt-8 pt-8 border-t border-[#A1C2BD]">
                        <div class="flex items-center gap-2 mb-4">
                            <i class="fas fa-images text-[#19183B]"></i>
                            <h3 class="text-lg font-bold text-[#19183B]">Book Images</h3>
                        </div>
                        
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                            @forelse ($book->images as $img)
                                <div class="relative bg-[#E7F2EF] rounded-lg border border-[#A1C2BD] overflow-hidden group">
                                    <img src="{{ $img->image_path }}" 
                                         class="w-full h-32 object-cover"
                                         alt="Book image">
                                    @if ($img->is_primary)
                                        <span class="absolute top-2 left-2 bg-[#19183B] text-white text-xs px-2 py-1 rounded">
                                            Primary
                                        </span>
                                    @endif
                                    @if ($editing)
                                        <button wire:click="removeImage({{ $img->id }})"
                                            class="absolute top-2 right-2 bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    @endif
                                </div>
                            @empty
                                <div class="col-span-full text-center py-8 text-[#708993]">
                                    <i class="fas fa-image text-3xl mb-2"></i>
                                    <p>No images uploaded.</p>
                                </div>
                            @endforelse
                        </div>

                        @if ($editing)
                            <div class="mt-4">
                                <input type="file" multiple wire:model="newImages"
                                    class="block w-full text-sm text-gray-600
                                          file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0
                                          file:text-sm file:font-medium file:bg-[#19183B] file:text-white
                                          hover:file:bg-[#2a2852]">
                                <p class="text-xs text-[#708993] mt-2">Select multiple images to upload</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>