<div class="mx-auto px-4 py-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Manage Categories</h1>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
            <!-- Search -->
            <div class="relative w-full sm:w-64">
                <input type="search"
                    class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg bg-white focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-colors text-sm"
                    placeholder="Search categories..." 
                    wire:model.live="search">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-search text-gray-400 text-sm"></i>
                </div>
            </div>

            <!-- Create Button -->
            <button wire:click="$dispatch('toggleModal')"
                class="px-5 py-2.5 bg-primary text-white rounded-lg hover:bg-primary transition-colors font-medium text-sm flex items-center gap-2">
                <i class="fas fa-plus text-sm"></i>
                New Category
            </button>
            <livewire:admin.categories.create />
        </div>
    </div>

    <!-- Categories Table -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 text-gray-700 text-sm border-b border-gray-200">
                    <th class="px-6 py-4 text-left font-medium">Category</th>
                    <th class="px-6 py-4 text-left font-medium">Parent</th>
                    <th class="px-6 py-4 text-left font-medium">Status</th>
                    <th class="px-6 py-4 text-left font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($categories as $cat)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <!-- Category Details -->
                        <td class="px-6 py-4">
                            <div>
                                <span class="text-gray-900 font-medium text-sm">{{ $cat->name }}</span>
                                @if($cat->description)
                                    <p class="text-gray-600 text-xs mt-1 line-clamp-1">{{ $cat->description }}</p>
                                @endif
                            </div>
                        </td>

                        <!-- Parent Category -->
                        <td class="px-6 py-4">
                            <span class="text-gray-600 text-sm">
                                {{ $cat->parent->name ?? '—' }}
                            </span>
                        </td>

                        <!-- Status -->
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" 
                                           wire:click="toggleStatus({{ $cat->id }})"
                                           class="sr-only peer" 
                                           {{ $cat->status ? 'checked' : '' }}
                                           wire:loading.attr="disabled">
                                    <div class="w-11 h-6 bg-gray-300 rounded-full peer peer-focus:outline-none peer-checked:bg-green-500 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all transition-colors duration-300 peer-checked:after:translate-x-full"></div>
                                </label>
                                <span class="text-sm font-medium {{ $cat->status ? 'text-green-600' : 'text-gray-600' }}">
                                    {{ $cat->status ? 'Active' : 'Inactive' }}
                                </span>
                                <span wire:loading wire:target="toggleStatus({{ $cat->id }})" class="text-blue-500">
                                    <i class="fas fa-spinner fa-spin text-xs"></i>
                                </span>
                            </div>
                        </td>

                        <!-- Actions -->
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <!-- Edit Button -->
                                <button wire:click="$dispatch('toggleModal', { id: {{ $cat->id }} })"
                                    class="text-blue-600 hover:text-blue-800 transition-colors text-sm font-medium flex items-center gap-1">
                                    <i class="fas fa-edit text-xs"></i>
                                    Edit
                                </button>

                                <!-- Delete Button -->
                                <button 
                                    wire:click="confirmDelete({{ $cat->id }})"
                                    class="text-red-600 hover:text-red-800 transition-colors text-sm font-medium flex items-center gap-1">
                                    <i class="fas fa-trash text-xs"></i>
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center">
                            <div class="text-gray-500">
                                <i class="fas fa-folder-open text-3xl mb-3 text-gray-300"></i>
                                <p class="text-sm font-medium">No categories found</p>
                                <p class="text-xs mt-1">Get started by creating your first category</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($categories->hasPages())
        <div class="mt-6 px-6 py-4 bg-white border border-gray-200 rounded-lg">
            {{ $categories->links() }}
        </div>
    @endif
</div>