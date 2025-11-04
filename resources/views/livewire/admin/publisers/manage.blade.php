<div class="p-6 bg-gray-50 min-h-screen">
    <div class="mb-6 flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Manage Publishers</h1>

        <!-- Add Publisher Button -->
        <button 
            wire:click="$dispatch('toggleModal')"
            class="px-5 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors flex items-center gap-2"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Add Publisher
        </button>
    </div>

    <!-- Search Bar -->
    <div class="mb-5 flex flex-col sm:flex-row gap-3">
        <div class="flex-1 relative">
            <input 
                type="text" 
                wire:model.live="search" 
                placeholder="Search publishers..."
                class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
            >
            <svg class="absolute left-3 top-3 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
        <button class="px-4 py-2.5 border border-gray-300 rounded-lg hover:bg-gray-50">
            <svg class="h-5 w-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V20a1 1 0 01-1.555.832L9 18.202a1 1 0 01-.445-.832v-3.556a1 1 0 00-.293-.707L2.293 7.293A1 1 0 012 6.586V4z" />
            </svg>
        </button>
    </div>

    <!-- Table -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">S/N</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($publishers as $index => $publisher)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ ($publishers->currentPage() - 1) * $publishers->perPage() + $loop->iteration }}
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                {{ $publisher->name }}
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-medium space-x-3">
                                <button 
                                    wire:click="$dispatch('toggleModal', { id: {{ $publisher->id }} })"
                                    class="text-indigo-600 hover:text-indigo-900 font-medium"
                                >
                                    Edit
                                </button>
                                <button 
                                    wire:click="confirmDelete({{ $publisher->id }})"
                                    class="text-red-600 hover:text-red-800 font-medium"
                                >
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-8 text-gray-500 text-sm">
                                No publishers found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $publishers->links() }}
        </div>
    </div>

    <!-- Livewire Modal Component -->
    <livewire:admin.publisers.create />
</div>