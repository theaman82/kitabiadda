<div>
    @if ($showModal)
        <div class="fixed inset-0 bg-gray-800 bg-opacity-60 flex items-center justify-center z-50 px-4">
            <div class="w-full max-w-lg bg-[#E7F2EF] p-6 rounded-lg border border-[#A1C2BD]">
                <!-- Header -->
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-[#A1C2BD]">
                    <h2 class="text-xl font-bold text-[#19183B] flex items-center gap-2">
                        <i class="fas fa-edit"></i>
                        Edit Category
                    </h2>
                    <button 
                        type="button" 
                        wire:click="toggleModal"
                        class="text-[#708993] hover:text-[#19183B] transition-colors"
                    >
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>

                @if (session('success'))
                    <div class="bg-[#A1C2BD] text-[#19183B] p-3 mb-4 rounded-lg flex items-center gap-2">
                        <i class="fas fa-check-circle"></i>
                        {{ session('success') }}
                    </div>
                @endif

                <form wire:submit="edit" class="space-y-4">
                    <!-- Category Name -->
                    <div class="form-group">
                        <label for="name" class="block text-[#19183B] text-sm font-medium mb-2 flex items-center">
                            <i class="fas fa-tag text-[#708993] mr-2"></i>
                            Category Name <span class="text-red-500 ml-1">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="name" 
                            wire:model.live="name"
                            class="w-full p-3 border border-[#708993] rounded-lg text-[#19183B] bg-white focus:outline-none focus:border-[#19183B] focus:ring-2 focus:ring-[#19183B]/20 transition-all duration-300"
                            placeholder="Enter category name"
                        >
                        @error('name')
                            <span class="text-red-500 text-xs mt-2 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="form-group">
                        <label for="description" class="block text-[#19183B] text-sm font-medium mb-2 flex items-center">
                            <i class="fas fa-align-left text-[#708993] mr-2"></i>
                            Description
                        </label>
                        <textarea 
                            id="description" 
                            wire:model="description"
                            class="w-full p-3 border border-[#708993] rounded-lg text-[#19183B] bg-white focus:outline-none focus:border-[#19183B] focus:ring-2 focus:ring-[#19183B]/20 transition-all duration-300 resize-y"
                            rows="4"
                            placeholder="Enter category description (optional)"
                        ></textarea>
                        @error('description')
                            <span class="text-red-500 text-xs mt-2 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <!-- Parent Category -->
                    <div class="form-group">
                        <label for="parent_id" class="block text-[#19183B] text-sm font-medium mb-2 flex items-center">
                            <i class="fas fa-sitemap text-[#708993] mr-2"></i>
                            Parent Category
                        </label>
                        <select 
                            id="parent_id" 
                            wire:model="parent_id"
                            class="w-full p-3 border border-[#708993] rounded-lg text-[#19183B] bg-white focus:outline-none focus:border-[#19183B] focus:ring-2 focus:ring-[#19183B]/20 transition-all duration-300"
                        >
                            <option value="">No Parent (Main Category)</option>
                            @foreach ($categories as $category)
                                @if($category->id)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endif
                            @endforeach
                        </select>
                        @error('parent_id')
                            <span class="text-red-500 text-xs mt-2 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i> {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <!-- Status (if applicable) -->
                    @if(isset($status))
                    <div class="form-group">
                        <label class="block text-[#19183B] text-sm font-medium mb-2 flex items-center">
                            <i class="fas fa-toggle-on text-[#708993] mr-2"></i>
                            Status
                        </label>
                        <div class="flex items-center gap-3">
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" 
                                       wire:model="status"
                                       class="sr-only peer">
                                <div class="w-11 h-6 bg-[#A1C2BD] rounded-full peer peer-focus:outline-none peer-checked:after:translate-x-full peer-checked:bg-[#19183B] after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all transition-colors duration-300"></div>
                            </label>
                            <span class="text-sm font-medium {{ $status ? 'text-[#19183B]' : 'text-[#708993]' }}">
                                {{ $status ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="flex justify-end space-x-3 pt-4 mt-4 border-t border-[#A1C2BD]">
                        <button 
                            type="button" 
                            wire:click="toggleModal"
                            class="px-5 py-2.5 bg-[#708993] text-white rounded-lg hover:bg-[#5a727a] transition-all duration-300 text-sm font-medium flex items-center gap-2"
                        >
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        <button 
                            type="submit"
                            class="px-5 py-2.5 bg-[#19183B] text-white rounded-lg hover:bg-[#2a2852] transition-all duration-300 text-sm font-medium flex items-center gap-2"
                        >
                            <i class="fas fa-save"></i> Update Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>