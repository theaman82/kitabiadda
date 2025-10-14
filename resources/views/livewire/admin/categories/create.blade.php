<div >
    @if ($showModal)
        <div class="fixed inset-0 bg-gray-800 bg-opacity-60 flex items-center justify-center z-50 px-4">
            <div class="w-full max-w-lg bg-[#E7F2EF] p-6 rounded-lg">
                @if (session('success'))
                    <div class="bg-[#A1C2BD] text-[#19183B] p-4 mb-4 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <form wire:submit="save" class="space-y-4">
                    <div>
                        <label for="name" class="block text-[#19183B] text-sm mb-1">Category Name</label>
                        <input 
                            type="text" 
                            id="name" 
                            wire:model.live="name"
                            class="w-full p-2 border border-[#708993] rounded text-[#19183B] bg-white focus:outline-none focus:border-[#19183B] transition-colors"
                            placeholder="Enter category name"
                        >
                        @error('name')
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-[#19183B] text-sm mb-1">Description</label>
                        <textarea 
                            id="description" 
                            wire:model="description"
                            class="w-full p-2 border border-[#708993] rounded text-[#19183B] bg-white focus:outline-none focus:border-[#19183B] transition-colors resize-y"
                            rows="4"
                            placeholder="Enter description"
                        ></textarea>
                        @error('description')
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="parent_id" class="block text-[#19183B] text-sm mb-1">Parent Category</label>
                        <select 
                            id="parent_id" 
                            wire:model="parent_id"
                            class="w-full p-2 border border-[#708993] rounded text-[#19183B] bg-white focus:outline-none focus:border-[#19183B] transition-colors"
                        >
                            <option value="">No Parent</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('parent_id')
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex justify-end space-x-3 mt-6">
                        <button 
                            type="button" 
                            wire:click="toggleModal"
                            class="px-4 py-2 bg-[#708993] text-white rounded hover:bg-[#19183B] transition-colors text-sm flex items-center"
                        >
                            <i class="fas fa-times-circle mr-2"></i> Cancel
                        </button>
                        <button 
                            type="submit" 
                            class="px-4 py-2 bg-[#19183B] text-white rounded hover:bg-[#708993] transition-colors text-sm flex items-center"
                        >
                            <i class="fas fa-save mr-2"></i> Save Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>