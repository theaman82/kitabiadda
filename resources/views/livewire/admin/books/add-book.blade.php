<div class="bg-gray-100 rounded p-6">
    <h2 class="text-xl font-semibold mb-4">Add New Book</h2>

    {{-- Progress Bar --}}
    <div class="flex items-center mb-6">
        {{-- Step 1 --}}
        <div class="flex items-center relative">
            <div class="rounded-full h-10 w-10 flex items-center justify-center 
            {{ $currentStep >= 1 ? 'bg-purple-600 text-white' : 'bg-gray-300 text-gray-600' }}">
                1
            </div>
            <div class="absolute top-12 text-sm {{ $currentStep >= 1 ? 'text-purple-600' : 'text-gray-500' }}">
                Basic Info
            </div>
        </div>

        {{-- Line between 1 & 2 --}}
        <div class="flex-auto border-t-2 mx-2 
        {{ $currentStep >= 2 ? 'border-purple-600' : 'border-gray-300' }}"></div>

        {{-- Step 2 --}}
        <div class="flex items-center relative">
            <div class="rounded-full h-10 w-10 flex items-center justify-center 
            {{ $currentStep >= 2 ? 'bg-purple-600 text-white' : 'bg-gray-300 text-gray-600' }}">
                2
            </div>
            <div class="absolute top-12 text-sm {{ $currentStep >= 2 ? 'text-purple-600' : 'text-gray-500' }}">
                Details
            </div>
        </div>

        {{-- Line between 2 & 3 --}}
        <div class="flex-auto border-t-2 mx-2 
        {{ $currentStep >= 3 ? 'border-purple-600' : 'border-gray-300' }}"></div>

        {{-- Step 3 --}}
        <div class="flex items-center relative">
            <div class="rounded-full h-10 w-10 flex items-center justify-center 
            {{ $currentStep == 3 ? 'bg-purple-600 text-white' : 'bg-gray-300 text-gray-600' }}">
                3
            </div>
            <div class="absolute top-12 text-sm {{ $currentStep == 3 ? 'text-purple-600' : 'text-gray-500' }}">
                Final Step
            </div>
        </div>
    </div>

    {{-- Step 1 --}}
    @if ($currentStep == 1)
        <div class="space-y-3">
            <input type="text" wire:model.live="title" placeholder="Title" class="w-full border rounded p-2">
            @error('title') <span class="text-red-500">{{ $message }}</span> @enderror

            <input type="text" wire:model.live="slug" placeholder="Slug" class="w-full border rounded p-2" readonly>
            @error('slug') <span class="text-red-500">{{ $message }}</span> @enderror
            <div class="flex items-center gap-2">
                <input type="text" wire:model="sku" placeholder="SKU" readonly
                    class="flex-1 border rounded p-2 bg-gray-100">
                <button type="button" wire:click="generateSku" class="bg-purple-600 text-white px-3 py-2 rounded">
                    Generate SKU
                </button>
            </div>
            <select wire:model.defer="category_id" class="w-full border rounded p-2">
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id') <span class="text-red-500">{{ $message }}</span> @enderror

            <select wire:model.defer="author_id" class="w-full border rounded p-2">
                <option value="">Select Author</option>
                @foreach($authors as $author)
                    <option value="{{ $author->id }}">{{ $author->name }}</option>
                @endforeach
            </select>
            @error('author_id') <span class="text-red-500">{{ $message }}</span> @enderror

            <input type="text" wire:model="edition" placeholder="edition" class="w-full border rounded p-2">
            @error('edition') <span class="text-red-500">{{ $message }}</span> @enderror
            <input type="text" wire:model="publisher" placeholder="publisher" class="w-full border rounded p-2">
            @error('publisher') <span class="text-red-500">{{ $message }}</span> @enderror
            <button wire:click="nextStep" class="bg-blue-600 text-white px-4 py-2 rounded">Next</button>
        </div>
    @endif

    {{-- Step 2 --}}
    @if ($currentStep == 2)
        <div class="space-y-3">
            <input type="text" wire:model.defer="language" placeholder="Language" class="w-full border rounded p-2">
            @error('language') <span class="text-red-500">{{ $message }}</span> @enderror

            <input type="number" wire:model.defer="total_pages" placeholder="Total Pages" class="w-full border rounded p-2">
            @error('total_pages') <span class="text-red-500">{{ $message }}</span> @enderror

            <input type="text" wire:model.defer="isbn" placeholder="ISBN" class="w-full border rounded p-2">
            @error('isbn') <span class="text-red-500">{{ $message }}</span> @enderror

            <input type="number" wire:model.defer="price" placeholder="Price" class="w-full border rounded p-2">
            @error('price') <span class="text-red-500">{{ $message }}</span> @enderror
            <input type="text" wire:model.defer="mrp" placeholder="mrp" class="w-full border rounded p-2">
            @error('mrp') <span class="text-red-500">{{ $message }}</span> @enderror

            <textarea wire:model="description" placeholder="description"></textarea>
            @error('description')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
            <div class="flex justify-between">
                <button wire:click="previousStep" class="bg-gray-600 text-white px-4 py-2 rounded">Previous</button>
                <button wire:click="nextStep" class="bg-blue-600 text-white px-4 py-2 rounded">Next</button>
            </div>
        </div>
    @endif

    {{-- Step 3 --}}
    @if ($currentStep == 3)
        <div class="space-y-3">
            <input type="text" wire:model.defer="condition" placeholder="Condition (new/old)"
                class="w-full border rounded p-2">
            @error('condition') <span class="text-red-500">{{ $message }}</span> @enderror

            <input type="number" wire:model.defer="quantity" placeholder="Quantity" class="w-full border rounded p-2">
            @error('quantity') <span class="text-red-500">{{ $message }}</span> @enderror
            <div class="flex space-y-5">
                <div>
                    <input type="text" wire:model="height" class="w-full border rounded p-2">
                    @error('height') <span class="text-red-500">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="flex justify-between">
                <button wire:click="previousStep" class="bg-gray-600 text-white px-4 py-2 rounded">Previous</button>
                <button wire:click="submit" class="bg-green-600 text-white px-4 py-2 rounded">Submit</button>
            </div>
        </div>
    @endif

    @if (session()->has('success'))
        <div class="text-green-600 mt-4 font-medium">
            {{ session('success') }}
        </div>
    @endif
</div>