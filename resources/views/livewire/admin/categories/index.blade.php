<div class="max-w-6xl mx-auto px-4 py-6">
    <!-- Success Message -->
    @if (session('success'))
        <div class="bg-[#A1C2BD] text-[#19183B] p-4 mb-6 rounded-lg border border-[#A1C2BD] flex items-center gap-2">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-[#19183B] flex items-center gap-2">
                <i class="fas fa-folder-tree"></i>
                Categories Management
            </h1>
            <p class="text-[#708993] text-sm mt-1">Manage and organize your product categories</p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
            <!-- Search Form -->
            <form class="w-full sm:w-64 relative">
                <input type="search"
                    class="w-full pl-10 pr-4 py-2.5 border border-[#d0d9dc] rounded-lg bg-white focus:outline-none focus:border-[#19183B] focus:ring-2 focus:ring-[#19183B]/20 transition-all duration-300 text-sm text-[#19183B]"
                    placeholder="Search categories..." 
                    wire:model.live="search">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-[#708993]"></i>
            </form>

            <!-- Create Button -->
            <button wire:click="$dispatch('toggleModal')"
                class="px-5 py-2.5 bg-[#19183B] text-white rounded-lg hover:bg-[#2a2852] transition-all duration-300 text-sm font-medium flex items-center gap-2">
                <i class="fas fa-plus"></i> Create New Category
            </button>
            <livewire:admin.categories.create />
        </div>
    </div>

    <!-- Categories Table -->
    <div class="mt-6 overflow-x-auto bg-white rounded-lg border border-gray-200">
        <table class="w-full">
            <thead>
                <tr class="bg-[#E7F2EF] text-[#19183B] text-sm font-medium">
                    <th class="px-4 py-3 text-left border-b border-[#A1C2BD]">CATEGORY DETAILS</th>
                    <th class="px-4 py-3 text-left border-b border-[#A1C2BD]">PARENT</th>
                    <th class="px-4 py-3 text-left border-b border-[#A1C2BD]">STATUS</th>
                    <th class="px-4 py-3 text-left border-b border-[#A1C2BD]">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $cat)
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors duration-200">
                        <!-- Category Name -->
                        <td class="px-4 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-[#E7F2EF] rounded-lg flex items-center justify-center">
                                    <i class="fas fa-folder text-[#708993] text-sm"></i>
                                </div>
                                <div>
                                    <span class="font-medium text-[#19183B] text-sm">{{ $cat->name }}</span>
                                    @if($cat->description)
                                        <p class="text-[#708993] text-xs mt-1 line-clamp-1">{{ $cat->description }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <!-- Parent Category -->
                        <td class="px-4 py-4 text-sm text-[#19183B]">
                            @if($cat->parent)
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-level-up-alt text-[#708993] text-xs transform rotate-90"></i>
                                    <span>{{ $cat->parent->name }}</span>
                                </div>
                            @else
                                <span class="text-[#708993] text-sm">Root Category</span>
                            @endif
                        </td>

                        <!-- Status -->
                        <td class="px-4 py-4">
                            <div class="flex items-center gap-3">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" 
                                           wire:click="toggleStatus('{{ $cat->id }}')"
                                           class="sr-only peer" 
                                           {{ $cat->status ? 'checked' : '' }}
                                           wire:loading.attr="disabled">
                                    <div class="w-11 h-6 bg-[#A1C2BD] rounded-full peer peer-focus:outline-none peer-checked:after:translate-x-full peer-checked:bg-[#19183B] after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all transition-colors duration-300"></div>
                                </label>
                                <span class="text-sm font-medium {{ $cat->status ? 'text-[#19183B]' : 'text-[#708993]' }}">
                                    {{ $cat->status ? 'Active' : 'Inactive' }}
                                </span>
                                <span wire:loading wire:target="toggleStatus('{{ $cat->id }}')" class="text-[#708993]">
                                    <i class="fas fa-spinner fa-spin text-xs"></i>
                                </span>
                            </div>
                        </td>

                        <!-- Actions -->
                        <td class="px-4 py-4">
                            <div class="flex items-center gap-3">
                                <!-- Edit Button -->
                                <button 
                                    wire:click="$dispatch('editCategory', { slug: '{{ $cat->slug }}' })"
                                    class="text-[#708993] hover:text-[#19183B] transition-colors duration-200 flex items-center gap-1 text-sm font-medium"
                                    title="Edit Category">
                                    <i class="fas fa-edit text-sm"></i>
                                    <span>Edit</span>
                                </button>

                                <!-- Delete Button -->
                                <button 
                                    wire:click="delete({{ $cat->id }})"
                                    wire:confirm="Are you sure you want to delete this category?"
                                    class="text-red-500 hover:text-red-700 transition-colors duration-200 flex items-center gap-1 text-sm font-medium"
                                    title="Delete Category">
                                    <i class="fas fa-trash text-sm"></i>
                                    <span>Delete</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center">
                            <div class="flex flex-col items-center justify-center text-[#708993]">
                                <i class="fas fa-folder-open text-3xl mb-3"></i>
                                <p class="text-sm font-medium">No categories found</p>
                                <p class="text-xs mt-1">Create your first category to get started</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        <!-- Include Update Modal Component -->
        <livewire:admin.categories.update />
    </div>

    <!-- Pagination -->
    @if($categories->hasPages())
        <div class="mt-6 px-4 py-3 bg-white border border-gray-200 rounded-lg">
            {{ $categories->links() }}
        </div>
    @endif
</div>