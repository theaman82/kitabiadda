<div class="max-w-6xl mx-auto mt-5  px-4">
    @if (session('success'))
        <div class="bg-[#A1C2BD]  text-white p-3 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <h1 class="text-lg text-[#19183B]">Categories Management</h1>

        <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
            <form class="w-full sm:w-auto relative">
                <input type="search"
                    class="w-full sm:w-64 pl-9 pr-3 py-2 border border-[#d0d9dc] rounded-lg  bg-white focus:outline-none  transition-colors text-sm"
                    placeholder="Search Categories..." wire:model.live="search">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-[#708993]"></i>
            </form>
            <button wire:click="$dispatch('toggleModal')"
                class="px-4 py-2 bg-[#19183B] text-white rounded-lg hover:bg-[#708993] transition-colors text-sm flex items-center">
                <i class="fas fa-plus mr-2"></i> Create New Category
            </button>
            <livewire:admin.categories.create />
        </div>
    </div>

    <div class="mt-6 overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="w-full flex flex-col sm:table-row text-xs bg-[#E7F2EF] text-[#19183B]">
                    <th class="px-3 py-3 text-left sm:w-1/3">CATEGORY DETAILS</th>
                    <th class="px-3 py-3 text-left sm:w-1/4">PARENT</th>
                    <th class="px-3 py-3 text-left sm:w-1/4">STATUS</th>
                    <th class="px-3 py-3 text-left sm:w-1/6">ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $cat)
                    <tr class="w-full border flex flex-col sm:table-row text-[#19183B]">
                        <td class="p-3 sm:w-1/3">{{ $cat->name }}</td>
                        <td class="p-3 sm:w-1/4">{{ $cat->parent?->name ?? 'Root Category' }}</td>
                        <td class="p-3 sm:w-1/4">
                            <div class="flex items-center">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" wire:click="toggleStatus('{{ $cat->id }}')"
                                        class="sr-only peer" {{ $cat->status ? 'checked' : '' }}
                                        wire:loading.attr="disabled">
                                    <div
                                        class="w-9 h-5 bg-[#A1C2BD] rounded-full peer 
                                               peer-focus:outline-none 
                                               peer-checked:after:translate-x-full 
                                               rtl:peer-checked:after:-translate-x-full 
                                               after:content-[''] 
                                               after:absolute 
                                               after:top-[2px] 
                                               after:start-[2px] 
                                               after:bg-white 
                                               after:rounded-full 
                                               after:h-4 
                                               after:w-4 
                                               after:transition-all 
                                               peer-checked:bg-[#19183B] transition-colors">
                                    </div>
                                </label>
                                <span class="ml-2 text-sm {{ $cat->status ? 'text-[#19183B]' : 'text-[#708993]' }}">
                                    {{ $cat->status ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                        </td>
                        <td class="p-3 sm:w-1/6 flex items-center space-x-3">

                            <a href="#"
                                wire:click.prevent="$dispatch('editCategory', { slug: '{{ $cat->slug }}' })"
                                class="text-[#708993] hover:text-[#19183B] transition-colors text-sm flex items-center">
                                <i class="fas fa-edit mr-1"></i> Edit
                            </a>
                            <button wire:click="delete({{ $cat->id }})"
                                class="text-red-500 hover:text-red-700 transition-colors text-sm flex items-center">
                                <i class="fas fa-trash mr-1"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-3 text-center text-[#708993] text-sm">No categories found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <!-- Include Update Modal Component -->
        <livewire:admin.categories.update />
    </div>

    <div class="mt-4">
        {{ $categories->links() }}
    </div>
</div>
