<div>
    <!-- Modal -->
    @if($showModal)
    <div class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div class="fixed inset-0 transition-opacity backdrop-blur-sm bg-opacity-50" wire:click="toggleModal"></div>

            <!-- Modal panel -->
            <div class="relative inline-block w-full max-w-md px-4 pt-5 pb-4 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
                <!-- Header -->
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-medium text-[#19183B]">
                        {{ $categoryId ? 'Edit Category' : 'Create New Category' }}
                    </h3>
                    <button wire:click="toggleModal" class="text-[#708993] hover:text-[#19183B] transition-colors duration-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <!-- Form -->
                <form wire:submit.prevent="save">
                    <div class="space-y-4">
                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-[#19183B] mb-1">
                                Category Name *
                            </label>
                            <input type="text" 
                                   id="name"
                                   wire:model="name"
                                   class="w-full px-3 py-2 border border-[#d0d9dc] rounded-lg focus:outline-none focus:border-[#19183B] focus:ring-2 focus:ring-[#19183B]/20 transition-all duration-300 text-sm @error('name') border-red-500 @enderror"
                                       placeholder="Enter category name">
                            @error('name')
                                <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-[#19183B] mb-1">
                                Description
                            </label>
                            <textarea id="description"
                                      wire:model="description"
                                      rows="3"
                                      class="w-full px-3 py-2 border border-[#d0d9dc] rounded-lg focus:outline-none focus:border-[#19183B] focus:ring-2 focus:ring-[#19183B]/20 transition-all duration-300 text-sm"
                                      placeholder="Enter category description (optional)"></textarea>
                        </div>

                        <!-- Parent Category -->
                        <div>
                            <label for="parent_id" class="block text-sm font-medium text-[#19183B] mb-1">
                                Parent Category
                            </label>
                            <select id="parent_id"
                                    wire:model="parent_id"
                                    class="w-full px-3 py-2 border border-[#d0d9dc] rounded-lg focus:outline-none focus:border-[#19183B] focus:ring-2 focus:ring-[#19183B]/20 transition-all duration-300 text-sm">
                                <option value="">Select Parent Category (Optional)</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Status -->
                        <div class="flex items-center justify-between">
                            <label class="text-sm font-medium text-[#19183B]">
                                Status
                            </label>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" 
                                       wire:model="status"
                                       class="sr-only peer">
                                <div class="w-11 h-6 bg-[#A1C2BD] rounded-full peer peer-focus:outline-none peer-checked:after:translate-x-full peer-checked:bg-green-500 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all transition-colors duration-300"></div>
                            </label>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="flex gap-3 mt-6">
                        <button type="button"
                                wire:click="toggleModal"
                                class="flex-1 px-4 py-2 text-sm font-medium text-[#708993] bg-white border border-[#d0d9dc] rounded-lg hover:bg-gray-50 transition-all duration-300">
                            Cancel
                        </button>
                        <button type="submit"
                                class="flex-1 px-4 py-2 text-sm font-medium text-white bg-primary border border-transparent rounded-lg hover:bg-secondary transition-all duration-300">
                            {{ $categoryId ? 'Update Category' : 'Create Category' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>