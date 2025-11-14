<div class="min-h-screen bg-[#E7F2EF] py-4 px-2">
    <div class="max-w-6xl mx-auto">
        @section('title')
            Add New Book
        @endsection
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
                            style="width: {{ $currentStep == 1 ? '0%' : ($currentStep == 2 ? '50%' : '100%') }};">
                        </div>
                    </div>
                    <div class="flex justify-between relative z-10">
                        @foreach ([1 => 'Basic Details', 2 => 'Book Details', 3 => 'Finalize'] as $step => $label)
                            <div class="text-center w-1/3">
                                <div
                                    class="{{ $currentStep >= $step ? 'bg-[#19183B] text-white' : 'bg-white text-[#708993] border border-[#A1C2BD]' }}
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
                                </label>
                                <input type="text" wire:model.live="title"
                                    class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                                @error('title')
                                    <p class="text-red-500 text-sm mt-2 flex items-center"><i
                                            class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                                @enderror
                                <input type="text" wire:model.live="title"
                                    class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                                @error('title')
                                    <p class="text-red-500 text-sm mt-2 flex items-center"><i
                                            class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                                @enderror
                                <div class="mt-2 text-sm text-[#19183B] font-medium">
                                    <i class="fas fa-link mr-1"></i> Generated Slug: {{ $slug }}
                                </div>
                                @error('slug')
                                    <p class="text-red-500 text-sm mt-2 flex items-center"><i
                                            class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                                @enderror
                                @error('slug')
                                    <p class="text-red-500 text-sm mt-2 flex items-center"><i
                                            class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                    <i class="fas fa-barcode text-[#19183B] mr-2 text-sm"></i>
                                    SKU <span class="text-red-500 ml-1">*</span>
                                    SKU <span class="text-red-500 ml-1">*</span>
                                </label>
                                <div class="flex gap-3">
                                    <input type="text" wire:model.live="sku" readonly
                                        class="flex-1 border border-[#A1C2BD] rounded-lg p-3 bg-[#E7F2EF] text-[#19183B]">
                                    <button type="button" wire:click="generateSku" wire:loading.attr="disabled"
                                        wire:target="generateSku"
                                        class="bg-[#19183B] hover:bg-[#2a2852] text-white px-5 py-3 rounded-lg transition-all duration-300 flex items-center gap-2">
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
                                </label>
                                <select wire:model.live="category_id"
                                    class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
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
                                @error('category_id')
                                    <p class="text-red-500 text-sm mt-2 flex items-center"><i
                                            class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                    <i class="fas fa-user-edit text-[#19183B] mr-2 text-sm"></i>
                                    Author <span class="text-red-500 ml-1">*</span>
                                </label>
                                <select wire:model.live="author_id"
                                    class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                                <select wire:model.live="author_id"
                                    class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                                    <option value="">Select Author</option>
                                    @foreach ($authors as $author)
                                        <option value="{{ $author->id }}">{{ $author->name }}</option>
                                    @endforeach
                                </select>
                                @error('author_id')
                                    <p class="text-red-500 text-sm mt-2 flex items-center"><i
                                            class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                                @enderror
                                @error('author_id')
                                    <p class="text-red-500 text-sm mt-2 flex items-center"><i
                                            class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="form-group">
                                <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                    <i class="fas fa-calendar-alt text-[#19183B] mr-2 text-sm"></i>
                                    Edition
                                </label>
                                <select wire:model.live="edition"
                                    class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                                <select wire:model.live="edition"
                                    class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                                    <option value="">Select Year</option>
                                    @php $year = date('Y'); @endphp
                                    @for ($y = $year; $y >= $year - 40; $y--)
                                        <option value="{{ $y }}">{{ $y }}</option>
                                    @endfor
                                </select>
                                @error('edition')
                                    <p class="text-red-500 text-sm mt-2 flex items-center"><i
                                            class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                                @enderror
                                @error('edition')
                                    <p class="text-red-500 text-sm mt-2 flex items-center"><i
                                            class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                    <i class="fas fa-print text-[#19183B] mr-2 text-sm"></i>
                                    Publisher
                                </label>

                                <!-- Use publisher_name instead of publisher_id -->
                                <input type="text" list="publisherList" wire:model.live="publisher_name"
                                    placeholder="Type or select publisher (e.g., Lucent, Kiran)"
                                    class="w-full border border-[#A1C2BD] rounded-lg p-3
               focus:ring-2 focus:ring-[#19183B]/30
               focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">

                                <!-- Datalist for existing publishers -->
                                <datalist id="publisherList">
                                    @foreach ($publishers as $publisher)
                                        <option value="{{ $publisher->name }}">
                                    @endforeach
                                </datalist>

                                @error('publisher_name')
                                    <p class="text-red-500 text-sm mt-1 flex items-center"><i
                                            class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                                @enderror

                                <!-- Use publisher_name instead of publisher_id -->
                                <input type="text" list="publisherList" wire:model.live="publisher_name"
                                    placeholder="Type or select publisher (e.g., Lucent, Kiran)"
                                    class="w-full border border-[#A1C2BD] rounded-lg p-3
               focus:ring-2 focus:ring-[#19183B]/30
               focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">

                                <!-- Datalist for existing publishers -->
                                <datalist id="publisherList">
                                    @foreach ($publishers as $publisher)
                                        <option value="{{ $publisher->name }}">
                                    @endforeach
                                </datalist>

                                @error('publisher_name')
                                    <p class="text-red-500 text-sm mt-1 flex items-center"><i
                                            class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                                @enderror
                            </div>


                        </div>
                    </div>

                    <div class="mt-8 text-right">
                        <button type="button" wire:click="nextStep" wire:loading.attr="disabled" wire:target="nextStep"
                            class="bg-[#19183B] hover:bg-[#2a2852] text-white px-8 py-3 rounded-lg transition-all duration-300 flex items-center gap-2 ml-auto">
                            <span wire:loading.remove wire:target="nextStep">Continue <i
                                    class="fas fa-arrow-right ml-1"></i></span>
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
                                </label>
                                <select wire:model.live="language"
                                    class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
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
                                @error('language')
                                    <p class="text-red-500 text-sm mt-2 flex items-center"><i
                                            class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                    <i class="fas fa-file-alt text-[#19183B] mr-2 text-sm"></i>
                                    Total Pages
                                </label>
                                <input type="number" wire:model.live="total_pages"
                                    class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                                @error('total_pages')
                                    <p class="text-red-500 text-sm mt-2 flex items-center"><i
                                            class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                                @enderror
                                <input type="number" wire:model.live="total_pages"
                                    class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                                @error('total_pages')
                                    <p class="text-red-500 text-sm mt-2 flex items-center"><i
                                            class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="form-group">
                                <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                    <i class="fas fa-fingerprint text-[#19183B] mr-2 text-sm"></i>
                                    ISBN
                                </label>
                                <input type="text" wire:model.live="isbn"
                                    class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                                @error('isbn')
                                    <p class="text-red-500 text-sm mt-2 flex items-center"><i
                                            class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                                @enderror
                                <input type="text" wire:model.live="isbn"
                                    class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                                @error('isbn')
                                    <p class="text-red-500 text-sm mt-2 flex items-center"><i
                                            class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                    <i class="fas fa-receipt text-[#19183B] mr-2 text-sm"></i>
                                    MRP (₹)
                                    <i class="fas fa-receipt text-[#19183B] mr-2 text-sm"></i>
                                    MRP (₹)
                                </label>
                                <input type="number" step="0.01" wire:model.live="mrp"
                                    class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                                @error('mrp')
                                    <p class="text-red-500 text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </p>
                                @enderror
                                <input type="number" step="0.01" wire:model.live="mrp"
                                    class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                                @error('mrp')
                                    <p class="text-red-500 text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Price Field -->
                            <!-- Price Field -->
                            <div class="form-group">
                                <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                    <i class="fas fa-tag text-[#19183B] mr-2 text-sm"></i>
                                    Price (₹) <span class="text-red-500 ml-1">*</span>
                                    <i class="fas fa-tag text-[#19183B] mr-2 text-sm"></i>
                                    Price (₹) <span class="text-red-500 ml-1">*</span>
                                </label>
                                <input type="number" step="0.01" wire:model.live="price"
                                    class="w-full border @error('price') border-red-500 @else border-[#A1C2BD] @enderror rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                                @error('price')
                                    <p class="text-red-500 text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>
                                <input type="number" step="0.01" wire:model.live="price"
                                    class="w-full border @error('price') border-red-500 @else border-[#A1C2BD] @enderror rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                                @error('price')
                                    <p class="text-red-500 text-sm mt-2 flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                    <i class="fas fa-align-left text-[#19183B] mr-2 text-sm"></i>
                                    Description
                                </label>
                                <textarea wire:model.live="description" rows="4"
                                    class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]"></textarea>
                                @error('description')
                                    <p class="text-red-500 text-sm mt-2 flex items-center"><i
                                            class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                                    <i class="fas fa-align-left text-[#19183B] mr-2 text-sm"></i>
                                    Description
                                </label>
                                <textarea wire:model.live="description" rows="4"
                                    class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]"></textarea>
                                @error('description')
                                    <p class="text-red-500 text-sm mt-2 flex items-center"><i
                                            class="fas fa-exclamation-circle mr-1"></i> {{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-between">
                        <button type="button" wire:click="previousStep" wire:loading.attr="disabled"
                            wire:target="previousStep"
                            class="bg-[#708993] hover:bg-[#5a727a] text-white px-8 py-3 rounded-lg transition-all duration-300 flex items-center gap-2">
                        <button type="button" wire:click="previousStep" wire:loading.attr="disabled"
                            wire:target="previousStep"
                            class="bg-[#708993] hover:bg-[#5a727a] text-white px-8 py-3 rounded-lg transition-all duration-300 flex items-center gap-2">
                            <i class="fas fa-arrow-left mr-1"></i>
                            <span wire:loading.remove wire:target="previousStep">Previous</span>
                            <span wire:loading wire:target="previousStep">
                                <i class="fas fa-spinner fa-spin"></i> Loading...
                            </span>
                        </button>
                        <button type="button" wire:click="nextStep" wire:loading.attr="disabled"
                            wire:target="nextStep"
                            class="bg-[#19183B] hover:bg-[#2a2852] text-white px-8 py-3 rounded-lg transition-all duration-300 flex items-center gap-2">
                            <span wire:loading.remove wire:target="nextStep">Continue <i
                                    class="fas fa-arrow-right ml-1"></i></span>
                        <button type="button" wire:click="nextStep" wire:loading.attr="disabled"
                            wire:target="nextStep"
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
        {{-- CONDITION & QUANTITY --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="form-group">
                <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                    Condition <span class="text-red-500 ml-1">*</span>
                </label>
                <select wire:model.live="condition"
                        class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                    <option value="">Select Condition</option>
                    <option value="new">New</option>
                    <option value="old">Used</option>
                </select>
                @error('condition')
                    <p class="text-red-500 text-sm mt-2 flex items-center">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                    Quantity <span class="text-red-500 ml-1">*</span>
                </label>
                <input type="number" wire:model.live="quantity"
                       class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                @error('quantity')
                    <p class="text-red-500 text-sm mt-2 flex items-center">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- DIMENSIONS (optional) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="form-group">
                <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                    Height (cm)
                </label>
                <input type="text" wire:model.live="height"
                       class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                @error('height')
                    <p class="text-red-500 text-sm mt-2 flex items-center">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                    Width (cm)
                </label>
                <input type="text" wire:model.live="width"
                       class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                @error('width')
                    <p class="text-red-500 text-sm mt-2 flex items-center">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="block text-sm font-medium text-[#19183B] mb-2 flex items-center">
                    Weight (gm)
                </label>
                <input type="text" wire:model.live="weight"
                       class="w-full border border-[#A1C2BD] rounded-lg p-3 focus:ring-2 focus:ring-[#19183B]/30 focus:border-[#19183B] outline-none transition-all duration-300 text-[#19183B]">
                @error('weight')
                    <p class="text-red-500 text-sm mt-2 flex items-center">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- IMAGES --}}
        <div class="form-group">
            <label class="block text-sm font-medium text-[#19183B] mb-3 flex items-center">
                Add Book Images <span class="text-red-500 ml-1">*</span> (First image = primary, max 4)
            </label>
            <div class="border-2 border-dashed border-[#A1C2BD] rounded-lg p-6 text-center transition-all duration-300 hover:border-[#19183B] bg-[#E7F2EF]">
                <input type="file" accept="image/*" multiple wire:model.live="images" class="hidden" id="image-upload">
                <label for="image-upload" class="cursor-pointer block">
                    <p class="text-[#19183B] font-medium">Click to upload images</p>
                    <p class="text-[#708993] text-sm mt-1">PNG, JPG, JPEG, WEBP up to 5MB each</p>
                </label>
            </div>

            <div class="flex flex-wrap gap-4 mt-6">
                @if ($uploadingImages)
                    <div class="bg-[#E7F2EF] border-2 border-dashed border-[#A1C2BD] rounded-lg w-28 h-28 flex items-center justify-center animate-pulse">
                        
                    </div>
                @elseif ($images)
                    @foreach ($images as $index => $image)
                        <div class="relative group">
                            <img src="{{ $image->temporaryUrl() }}"
                                 class="h-28 w-28 object-cover rounded-lg border border-[#A1C2BD]">
                            @if ($index === 0)
                                <span class="absolute top-2 left-2 bg-[#19183B] text-white text-xs px-2 py-1 rounded">Primary</span>
                            @endif
                            <button type="button"
                                    wire:click="$set('images', collect($images)->where('temporaryUrl', '!=', '{{ $image->temporaryUrl() }}')->values()->toArray())"
                                    class="absolute -top-2 -right-2 bg-red-500 text-white w-6 h-6 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                
                            </button>
                        </div>
                    @endforeach
                @endif
            </div>

            @error('images')
                <p class="text-red-500 text-sm mt-2 flex items-center">{{ $message }}</p>
            @enderror
            @error('images.*')
                <p class="text-red-500 text-sm mt-2 flex items-center">{{ $message }}</p>
            @enderror
        </div>

        {{-- DRAFT TOGGLE (new) --}}
        <div class="form-group">
            <label class="flex items-center gap-3 text-[#19183B] text-sm font-medium cursor-pointer">
                <input type="checkbox" wire:model.live="is_draft"
                       class="w-5 h-5 text-[#19183B] rounded focus:ring-[#19183B]/30">
                <span>Save as Draft</span>
            </larıyla
            </label>
            <p class="text-xs text-[#708993] mt-1">
                If checked the book will be saved as a draft and will **not** appear on the storefront until you publish it.
            </p>
        </div>
    </div>

    {{-- ACTION BUTTONS --}}
    <div class="mt-8 flex flex-wrap items-center justify-between gap-3">
        <button type="button" wire:click="previousStep" wire:loading.attr="disabled"
                class="bg-[#708993] hover:bg-[#5a727a] text-white px-8 py-3 rounded-lg flex items-center gap-2">
            <span wire:loading.remove wire:target="previousStep">Previous</span>
            <span wire:loading wire:target="previousStep">Loading...</span>
        </button>

        <div class="flex gap-3">
            {{-- Save as Draft button – uses the same submit() method (is_draft = true) --}}
            <button type="button"
                    wire:click="saveAsDraft"
                    wire:loading.attr="disabled"
                    class="bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-3 rounded-lg flex items-center gap-2">
                <span wire:loading.remove wire:target="saveAsDraft">Save as Draft</span>
                <span wire:loading wire:target="saveAsDraft">Saving...</span>
            </button>

            <button type="submit"
                    wire:loading.attr="disabled"
                    class="bg-[#A1C2BD] hover:bg-[#8fb0ab] text-[#19183B] px-8 py-3 rounded-lg flex items-center gap-2 font-medium">
                <span wire:loading.remove>
                    Submit Book
                </span>
                <span wire:loading>
                    Submitting...
                </span>
            </button>
        </div>
    </div>
@endif
            </form>
        </div>
    </div>
</div>