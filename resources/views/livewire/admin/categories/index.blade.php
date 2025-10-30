<div class="max-w-6xl mx-auto px-4 py-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-2xl text-gray-800">Categories Management</h1>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
            <!-- Search Form -->
            <div class="w-full sm:w-64">
                <input type="search"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all duration-300 text-sm text-gray-800"
                    placeholder="Search categories..." 
                    wire:model.live="search">
            </div>

            <!-- Create Button -->
            <button wire:click="$dispatch('toggleModal')"
                class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-all duration-300 text-sm">
                Create New Category
            </button>
            <livewire:admin.categories.create />
        </div>
    </div>

    <!-- Categories Table -->
    <div class="mt-6 overflow-x-auto bg-white rounded-lg border border-gray-200">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 text-gray-700 text-sm">
                    <th class="px-4 py-3 text-left border-b border-gray-300">Category Details</th>
                    <th class="px-4 py-3 text-left border-b border-gray-300">Parent</th>
                    <th class="px-4 py-3 text-left border-b border-gray-300">Status</th>
                    <th class="px-4 py-3 text-left border-b border-gray-300">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $cat)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors duration-200">
                        <!-- Category Name -->
                        <td class="px-4 py-4">
                            <div>
                                <span class="text-gray-800 text-sm">{{ $cat->name }}</span>
                                @if($cat->description)
                                    <p class="text-gray-600 text-xs mt-1">{{ Str::limit($cat->description, 50) }}</p>
                                @endif
                            </div>
                        </td>

                        <!-- Parent Category -->
                        <td class="px-4 py-4 text-sm text-gray-800">
                          {{ $cat->parent->name ?? 'Root Category' }}
                        </td>

                        <!-- Status -->
                        <td class="px-4 py-4">
                            <div class="flex items-center gap-3">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" 
                                           wire:click="toggleStatus({{ $cat->id }})"
                                           class="sr-only peer" 
                                           {{ $cat->status ? 'checked' : '' }}
                                           wire:loading.attr="disabled">
                                    <div class="w-11 h-6 bg-gray-300 rounded-full peer peer-focus:outline-none peer-checked:bg-green-500 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all transition-colors duration-300 peer-checked:after:translate-x-full"></div>
                                </label>
                                <span class="text-sm text-gray-600">
                                    {{ $cat->status ? 'Active' : 'Inactive' }}
                                </span>
                                <span wire:loading wire:target="toggleStatus({{ $cat->id }})" class="text-gray-500">
                                    ...
                                </span>
                            </div>
                        </td>

                        <!-- Actions -->
                        <td class="px-4 py-4">
                            <div class="flex items-center gap-3">
                                <!-- Edit Button -->
                                <button wire:click="$dispatch('toggleModal', { id: {{ $cat->id }} })"
                                    class="text-blue-600 hover:text-blue-800 transition-colors duration-200 text-sm"
                                    title="Edit Category">
                                    Edit
                                </button>

                                <!-- Delete Button -->
                                <button 
                                    wire:click="delete({{ $cat->id }})"
                                    wire:confirm="Are you sure you want to delete this category?"
                                    class="text-red-600 hover:text-red-800 transition-colors duration-200 text-sm"
                                    title="Delete Category">
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center">
                            <div class="text-gray-500">
                                <p class="text-sm">No categories found</p>
                                <p class="text-xs mt-1">Create your first category to get started</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($categories->hasPages())
        <div class="mt-6 px-4 py-3 bg-white border border-gray-200 rounded-lg">
            {{ $categories->links() }}
        </div>
    @endif
</div>