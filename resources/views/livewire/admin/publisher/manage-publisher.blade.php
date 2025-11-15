<div class="min-h-screen bg-gray-50 py-10 px-6" 
     x-data="{ openModal: false, viewMode: 'view' }">

    <div class="max-w-6xl mx-auto bg-white shadow-lg rounded-2xl overflow-hidden">

        <!-- Header -->
        <div class="flex flex-col md:flex-row items-center justify-between bg-gradient-to-r from-gray-600 to-gray-600 text-white p-6">
            <h2 class="text-2xl font-semibold">Manage Publishers</h2>

            <button @click="openModal = true; viewMode = 'add'" 
                class="mt-3 md:mt-0 bg-white text-gray-700 px-5 py-2 rounded-lg font-medium shadow hover:bg-blue-50 transition">
                + Add Publisher
            </button>
        </div>

        <!-- Search -->
        <div class="px-6 mt-4">
            <input type="text" 
                wire:model.live="search"
                placeholder="Search publishers..."
                class="border border-gray-300 px-4 py-2 rounded-lg w-full md:w-1/3 focus:ring-2 focus:ring-blue-300 outline-none">
        </div>

        <!-- Table -->
        <div class="overflow-x-auto p-6">
            <table class="min-w-full border border-gray-200 rounded-lg">
                <thead>
                    <tr class="bg-gray-100 text-gray-700 uppercase text-sm">
                        <th class="px-6 py-3 border-b text-left">ID</th>
                        <th class="px-6 py-3 border-b text-left">Name</th>
                        <th class="px-6 py-3 border-b text-left">Created At</th>
                        <th class="px-6 py-3 border-b text-left">Updated At</th>
                        <th class="px-6 py-3 border-b text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>

                    @forelse($publishers as $publisher)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-3 border-b text-gray-700">{{ $publisher->id }}</td>
                        <td class="px-6 py-3 border-b font-medium text-gray-800">{{ $publisher->name }}</td>
                        <td class="px-6 py-3 border-b text-gray-500">{{ $publisher->created_at->format('Y-m-d') }}</td>
                        <td class="px-6 py-3 border-b text-gray-500">{{ $publisher->updated_at->format('Y-m-d') }}</td>

                        <td class="px-6 py-3 border-b text-center space-x-2">

                            <button wire:click="viewPublisher({{ $publisher->id }})"
                                @click="openModal = true; viewMode = 'view'"
                                class="text-blue-600 hover:text-blue-800 transition font-medium">
                                👁 View
                            </button>

                            <button wire:click="confirmDelete({{ $publisher->id }})"
                                class="text-red-600 hover:text-red-800 transition font-medium">
                                🗑
                            </button>

                        </td>
                    </tr>
                    @empty

                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500">
                            No publishers found.
                        </td>
                    </tr>

                    @endforelse

                </tbody>
            </table>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $publishers->links() }}
            </div>
        </div>
    </div>


    <!-- Modal -->
    <div x-show="openModal" 
         x-transition.opacity 
         class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">

        <div @click.away="openModal = false"
            class="bg-white w-full max-w-md rounded-xl shadow-lg p-6 relative">

            <button @click="openModal = false"
                class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 transition">✕</button>

            <h3 class="text-xl font-semibold text-gray-800 mb-4"
                x-text="
                    viewMode === 'add' ? 'Add Publisher' : 
                    viewMode === 'edit' ? 'Edit Publisher' : 
                    'View Publisher'
                ">
            </h3>

            <form wire:submit.prevent="savePublisher" class="space-y-4">

                <!-- Name input -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Publisher Name</label>
                    <input type="text" 
                        wire:model="name"
                        placeholder="Enter publisher name"
                        :disabled="viewMode === 'view'"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-200 outline-none">
                </div>

                <!-- Footer Buttons -->
                <div class="flex justify-end space-x-3 pt-4">

                    <!-- Edit button in view mode -->
                    <template x-if="viewMode === 'view'">
                        <button type="button"
                            @click="viewMode = 'edit'"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            Edit
                        </button>
                    </template>

                    <!-- Save Button (for add/edit) -->
                    <template x-if="viewMode === 'edit' || viewMode === 'add'">
                        <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                            Save
                        </button>
                    </template>

                    <button type="button"
                        @click="openModal = false"
                        class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                        Close
                    </button>

                </div>

            </form>
        </div>
    </div>

</div>
