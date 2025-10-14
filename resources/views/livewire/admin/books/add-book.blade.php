<div class="p-4">
    @section('title')
        Add New Book
    @endsection

    <div class="bg-white rounded-xl px-6 py-4 shadow-md border border-gray-100">
        <h1 class="text-gray-700 text-xl mb-2 font-medium">Add New Book</h1>
        <!-- Progress Steps -->
        <div class="mb-10 relative">
            <!-- Progress Bar -->
            <div class="h-1 bg-gray-200 absolute top-5 left-0 w-full rounded-full z-0">
                <div class="h-1 bg-[#7D6E83] rounded-full transition-all duration-500"
                    style="width: {{ $currentStep == 1 ? '0%' : ($currentStep == 2 ? '50%' : '100%') }};">
                </div>
            </div>

            <!-- Step Circles -->
            <div class="flex justify-between relative z-10">
                @foreach ([1 => 'Basic Details', 2 => 'Intermediate Details', 3 => 'Final Step'] as $step => $label)
                    <div class="text-center w-1/3">
                        <div
                            class="{{ $currentStep >= $step ? 'bg-[#7D6E83] text-white' : 'bg-white text-gray-500 border border-gray-300' }}
                                        w-10 h-10 rounded-full flex items-center justify-center mx-auto mb-2 transition-all duration-300 font-medium">
                            @if ($currentStep > $step)
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            @else
                                <span>{{ $step }}</span>
                            @endif
                        </div>
                        <div class="text-sm font-medium {{ $currentStep >= $step ? 'text-[#a53692]' : 'text-gray-500' }}">
                            {{ $label }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <form wire:submit.prevent="submit">
            <!-- STEP 1 -->
            @if ($currentStep == 1)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Title <span
                                class="text-red-500">*</span></label>
                        <input type="text" wire:model.live="title"
                            class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-[#a53692]/30 outline-none">
                        @error('title') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        <span>Generated slug </span> {{ $slug }}
                    </div>

                    <div class="flex items-center justify-center gap-2">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-gray-700 mb-1">SKU</label>
                            <input type="text" wire:model="sku" readonly class="w-full border rounded-lg p-2.5 bg-gray-100">
                        </div>
                        <button type="button" wire:click="generateSku"
                            class="bg-[#a53692] hover:bg-[#8e2c80] text-white px-4 py-2 rounded-lg self-end transition-all">
                            Generate
                        </button>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Category <span
                                class="text-red-500">*</span></label>
                        <select wire:model.defer="category_id"
                            class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-[#a53692]/30 outline-none">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Author <span
                                class="text-red-500">*</span></label>
                        <select wire:model.defer="author_id"
                            class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-[#a53692]/30 outline-none">
                            <option value="">Select Author</option>
                            @foreach($authors as $author)
                                <option value="{{ $author->id }}">{{ $author->name }}</option>
                            @endforeach
                        </select>
                        @error('author_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Edition</label>
                        <input type="text" wire:model="edition" class="w-full border rounded-lg p-2.5">
                        @error('edition') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Publisher</label>
                        <input type="text" wire:model="publisher" class="w-full border rounded-lg p-2.5">
                        @error('publisher') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-6 text-right">
                    <button wire:click="nextStep"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-all">Next</button>
                </div>
            @endif

            <!-- STEP 2 -->
            @if ($currentStep == 2)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Language <span
                                class="text-red-500">*</span></label>
                        <select wire:model.defer="language"
                            class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-[#a53692]/30 outline-none">
                            <option value="">Select Language</option>
                            <option value="English">English</option>
                            <option value="Hindi">Hindi</option>
                            <option value="Marathi">Marathi</option>
                            <option value="Bengali">Bengali</option>
                            <option value="Tamil">Tamil</option>
                        </select>
                    </div>
                    @error('language') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Total Pages</label>
                        <input type="number" wire:model.defer="total_pages" class="w-full border rounded-lg p-2.5">
                        @error('total_pages') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">ISBN</label>
                        <input type="text" wire:model.defer="isbn" class="w-full border rounded-lg p-2.5">
                        @error('isbn') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Price <span
                                class="text-red-500">*</span></label>
                        <input type="number" wire:model.defer="price" class="w-full border rounded-lg p-2.5">
                        @error('price') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">MRP</label>
                        <input type="number" wire:model.defer="mrp" class="w-full border rounded-lg p-2.5">
                        @error('mrp') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea wire:model.defer="description" rows="3" class="w-full border rounded-lg p-2.5"></textarea>
                        @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-6 flex justify-between">
                    <button wire:click="previousStep"
                        class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg">Previous</button>
                    <button wire:click="nextStep"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">Next</button>
                </div>
            @endif

            <!-- STEP 3 -->
            @if ($currentStep == 3)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Condition <span
                                class="text-red-500">*</span></label>
                        <select wire:model.defer="condition"
                            class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-[#a53692]/30 outline-none">
                            <option value="">Select</option>
                            <option value="new">New</option>
                            <option value="old">Used</option>
                        </select>
                        @error('condition') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Quantity <span
                                class="text-red-500">*</span></label>
                        <input type="number" wire:model.defer="quantity" class="w-full border rounded-lg p-2.5">
                        @error('quantity') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Height (cm)</label>
                        <input type="text" wire:model="height" class="w-full border rounded-lg p-2.5">
                        @error('height') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">width (cm)</label>
                        <input type="text" wire:model="width" class="w-full border rounded-lg p-2.5">
                        @error('width') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">weight (cm)</label>
                        <input type="text" wire:model="weight" class="w-full border rounded-lg p-2.5">
                        @error('weight') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-purple-700 mb-1">Add Images</label>
                    <input type="file" accept="image/*" multiple wire:model="images"
                        class="block w-full text-sm text-purple-700 border border-purple-100 rounded-lg shadow-sm">
                    <div class="flex flex-wrap gap-2 mt-2">
                        @if($images)
                            @foreach($images as $image)
                                <img src="{{ $image->temporaryUrl() }}"
                                    class="h-24 w-24 object-cover rounded border border-pink-200 shadow" alt="Preview">
                            @endforeach
                        @endif
                    </div>
                    @error('images.*')
                        <span class="text-red-500 text-sm mt-1">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mt-6 flex justify-between">
                    <button wire:click="previousStep"
                        class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg">Previous</button>
                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg">Submit</button>
                </div>
            @endif
        </form>

    </div>
</div>