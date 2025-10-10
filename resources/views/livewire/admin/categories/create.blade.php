<div class="max-w-lg mx-auto">
    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-4 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit="save" class="bg-gray-100 p-6 rounded-lg shadow-md">
        <div class="mb-4">
            <label for="name" class="block text-gray-700 font-semibold mb-2">Category Name</label>
            <input 
                type="text" 
                id="name" 
                wire:model="name" 
                class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Enter category name"
            >
            @error('name')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="description" class="block text-gray-700 font-semibold mb-2">Description</label>
            <textarea 
                id="description" 
                wire:model="description" 
                class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                placeholder="Enter description (optional)"
            ></textarea>
            @error('description')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="parent_id" class="block text-gray-700 font-semibold mb-2">Parent Category (Optional)</label>
            <select 
                id="parent_id" 
                wire:model="parent_id" 
                class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
                <option value="">No Parent</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            @error('parent_id')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <button 
            type="submit" 
            class="w-full bg-blue-500 text-white p-2 rounded hover:bg-blue-600 transition"
        >
            Submit
        </button>
    </form>
</div>