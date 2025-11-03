<div class="min-h-screen bg-[#E7F2EF] py-8 px-4">
    <div class="max-w-6xl mx-auto">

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
                    class="px-4 py-2.5 bg-[#708993] text-white rounded-lg hover:bg-[#5a727a] transition-all duration-300 font-medium">
                    Back to Books
                </a>

                @if (!$editing)
                    <button wire:click="startEditing"
                        class="px-4 py-2.5 bg-[#19183B] text-white rounded-lg hover:bg-[#2a2852] transition-all duration-300 font-medium">
                        Edit Book
                    </button>
                @else
                    <div class="flex gap-2">
                        <button wire:click="save"
                            class="px-4 py-2.5 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-all duration-300 font-medium">
                            Save
                        </button>
                        <button wire:click="cancel"
                            class="px-4 py-2.5 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-all duration-300 font-medium">
                            Cancel
                        </button>
                    </div>
                @endif
            </div>
        </div>

        {{-- Main Card --}}
        <div class="bg-white rounded-xl border border-[#A1C2BD] overflow-hidden shadow-sm">
            <div class="grid md:grid-cols-3 gap-6 p-6">

                {{-- LEFT: Cover --}}
                {{-- LEFT: Cover --}}
                <div class="md:col-span-1">
                    <div class="bg-[#E7F2EF] rounded-lg p-4 text-center border border-[#A1C2BD]">
                        <div
                            class="w-48 h-64 mx-auto bg-[#A1C2BD] rounded flex items-center justify-center mb-4 overflow-hidden relative">
                            @if ($editing)
                                {{-- hidden file input --}}
                                <input type="file" wire:model="newCover" class="hidden" id="cover-upload">

                                {{-- Image (behind) --}}
                                <img src="{{ $coverUrl }}" class="absolute inset-0 w-full h-full object-cover z-0"
                                    alt="Cover preview">

                                {{-- Clickable overlay (on top) --}}
                                <label for="cover-upload"
                                    class="cursor-pointer absolute inset-0 z-10 flex flex-col items-center justify-center bg-black/30 hover:bg-black/50 transition-colors">
                                    <span class="text-white font-medium">
                                        {{ $newCover ? 'Change' : 'Upload Cover' }}
                                    </span>
                                </label>
                            @else
                                <img src="{{ asset($book->primaryImage?->image_path ?? 'images/no-image.png') }}"
                                    class="w-full h-full object-cover" alt="{{ $book->title }}">
                            @endif
                        </div>

                        @if ($editing)
                            <input type="text" wire:model.debounce.500ms="title"
                                class="mt-2 w-full border border-[#A1C2BD] rounded px-2 py-1" placeholder="Title">
                            <input type="text" wire:model.debounce.500ms="authorName"
                                class="mt-2 w-full border border-[#A1C2BD] rounded px-2 py-1" placeholder="Author">
                        @else
                            <h2 class="text-xl font-bold text-[#19183B] mb-2">{{ $book->title }}</h2>
                            <p class="text-[#708993] text-sm mb-4">by {{ $book->author?->name ?? 'Unknown' }}</p>
                        @endif
                    </div>
                </div>

                {{-- RIGHT: Details --}}
                <div class="md:col-span-2">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        {{-- BASIC INFO --}}
                        <div class="space-y-4">
                            <h3 class="text-lg font-bold text-[#19183B]">Basic Information</h3>
                            <div class="space-y-3">
                                @foreach ([['label' => 'ISBN', 'key' => 'isbn'], ['label' => 'SKU', 'key' => 'sku'], ['label' => 'Edition', 'key' => 'edition'], ['label' => 'Publisher', 'key' => 'publisherName']] as $f)
                                    <div>
                                        <label
                                            class="block text-sm font-medium text-[#708993]">{{ $f['label'] }}</label>
                                        @if ($editing)
                                            <input type="text" wire:model.debounce.500ms="{{ $f['key'] }}"
                                                class="w-full border border-[#A1C2BD] rounded px-2 py-1">
                                        @else
                                            <p class="text-[#19183B] font-medium">
                                                {{ $book->{$f['key']} ?? ($f['key'] === 'publisherName' ? $book->publisher?->name ?? 'N/A' : 'N/A') }}
                                            </p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- PRICING & STOCK --}}
                        <div class="space-y-4">
                            <h3 class="text-lg font-bold text-[#19183B]">Pricing & Stock</h3>
                            <div class="space-y-3">
                                @foreach ([['label' => 'MRP', 'key' => 'mrp', 'money' => true], ['label' => 'Selling Price', 'key' => 'price', 'money' => true], ['label' => 'Stock Quantity', 'key' => 'quantity'], ['label' => 'Low Stock Alert', 'key' => 'lowStockAlert']] as $f)
                                    <div>
                                        <label
                                            class="block text-sm font-medium text-[#708993]">{{ $f['label'] }}</label>
                                        @if ($editing)
                                            <input type="number" step="{{ $f['money'] ?? false ? '0.01' : '1' }}"
                                                wire:model.debounce.500ms="{{ $f['key'] }}"
                                                class="w-full border border-[#A1C2BD] rounded px-2 py-1">
                                        @else
                                            <p class="text-[#19183B] font-medium text-lg">
                                                @if ($f['money'] ?? false)
                                                    ₹{{ number_format($book->{$f['key']} ?? 0, 2) }}
                                                @else
                                                    {{ $book->{$f['key']} ?? ($f['key'] === 'lowStockAlert' ? 5 : 0) }}
                                                    {{ $f['key'] === 'quantity' ? ' Units' : '' }}
                                                @endif
                                            </p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- CATEGORIZATION --}}
                        <div class="space-y-4">
                            <h3 class="text-lg font-bold text-[#19183B]">Categorization</h3>
                            <div class="space-y-3">

                                {{-- Category (dropdown) --}}
                                <div>
                                    <label class="block text-sm font-medium text-[#708993]">Category</label>
                                    @if ($editing)
                                        <select wire:model.debounce.500ms="selectedCategoryId"
                                            class="w-full border border-[#A1C2BD] rounded px-2 py-1">
                                            <option value="">-- Select Category --</option>
                                            @foreach ($categories as $cat)
                                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                            @endforeach
                                        </select>
                                    @else
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-[#E7F2EF] text-[#19183B]">
                                            {{ $book->category?->name ?? 'N/A' }}
                                        </span>
                                    @endif
                                </div>

                                {{-- Language & Condition --}}
                                @foreach ([['label' => 'Language', 'key' => 'language'], ['label' => 'Condition', 'key' => 'condition']] as $f)
                                    <div>
                                        <label
                                            class="block text-sm font-medium text-[#708993]">{{ $f['label'] }}</label>
                                        @if ($editing)
                                            <input type="text" wire:model.debounce.500ms="{{ $f['key'] }}"
                                                class="w-full border border-[#A1C2BD] rounded px-2 py-1">
                                        @else
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-[#A1C2BD] text-[#19183B]">
                                                {{ $book->{$f['key']} ?? 'N/A' }}
                                            </span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- PHYSICAL DETAILS --}}
                        <div class="space-y-4">
                            <h3 class="text-lg font-bold text-[#19183B]">Physical Details</h3>
                            <div class="space-y-3">
                                @foreach ([['label' => 'Pages', 'key' => 'total_pages'], ['label' => 'Height (cm)', 'key' => 'height', 'dec' => true], ['label' => 'Width (cm)', 'key' => 'width', 'dec' => true], ['label' => 'Weight (g)', 'key' => 'weight'], ['label' => 'Format', 'key' => 'format']] as $f)
                                    <div>
                                        <label
                                            class="block text-sm font-medium text-[#708993]">{{ $f['label'] }}</label>
                                        @if ($editing)
                                            <input type="number" step="{{ $f['dec'] ?? false ? '0.1' : '1' }}"
                                                wire:model.debounce.500ms="{{ $f['key'] }}"
                                                class="w-full border border-[#A1C2BD] rounded px-2 py-1">
                                        @else
                                            <p class="text-[#19183B] font-medium">
                                                {{ $book->{$f['key']} ?? ($f['key'] === 'format' ? 'Paperback' : 0) }}
                                                {{ in_array($f['key'], ['height', 'width']) ? ' cm' : '' }}
                                                {{ $f['key'] === 'weight' ? ' g' : '' }}
                                                {{ $f['key'] === 'total_pages' ? ' Pages' : '' }}
                                            </p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- DESCRIPTION --}}
                    <div class="mt-6 pt-6 border-t border-[#A1C2BD]">
                        <h3 class="text-lg font-bold text-[#19183B] mb-4">Book Description</h3>
                        @if ($editing)
                            <textarea wire:model.debounce.500ms="description" rows="5" class="w-full border border-[#A1C2BD] rounded p-2"></textarea>
                        @else
                            <p class="text-[#19183B] leading-relaxed">
                                {{ $book->description ?? 'No description available.' }}
                            </p>
                        @endif
                    </div>

                    {{-- IMAGES --}}
                    <div class="mt-6 pt-6 border-t border-[#A1C2BD]">
                        <h3 class="text-lg font-bold text-[#19183B] mb-4">Book Images</h3>
                        <div class="flex gap-4 overflow-x-auto pb-4">
                            @forelse ($book->images as $img)
                                <div
                                    class="relative w-24 h-32 bg-[#E7F2EF] rounded border border-[#A1C2BD] flex-shrink-0">
                                    <img src="{{ asset($img->image_path) }}"
                                        class="w-full h-full object-cover rounded">
                                    @if ($editing)
                                        <button wire:click="removeImage({{ $img->id }})"
                                            class="absolute top-1 right-1 bg-red-600 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs">
                                            ×
                                        </button>
                                    @endif
                                </div>
                            @empty
                                <p class="text-[#708993] text-sm">No additional images.</p>
                            @endforelse
                        </div>

                        @if ($editing)
                            <div class="mt-3">
                                <input type="file" multiple wire:model="newImages"
                                    class="block w-full text-sm text-gray-600
                                              file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0
                                              file:text-sm file:font-medium file:bg-[#19183B] file:text-white
                                              hover:file:bg-[#2a2852]">
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
