<div class="min-h-screen bg-gray-50 py-10 px-6"
     x-data="{ openModal: false, viewMode: 'view' }">

    <div class="max-w-7xl mx-auto bg-white shadow-md rounded-xl">

        <!-- Header -->
        <div class="flex flex-col md:flex-row items-center justify-between px-6 py-5 border-b border-gray-100 bg-white">
            <h2 class="text-2xl font-semibold text-gray-800">Manage Publishers</h2>

            <div class="flex items-center gap-3 mt-4 md:mt-0">

                <!-- Search Box -->
                <div class="relative">
                    <i class="fa fa-search absolute left-3 top-3 text-gray-400 text-sm"></i>
                    <input type="text"
                        wire:model.live="search"
                        placeholder="Search publishers..."
                        class="ps-10 pe-4 py-2.5 rounded-lg w-72 text-sm bg-white shadow-sm focus:ring-2 focus:ring-blue-300 outline-none border border-gray-200">
                </div>

                <!-- Add Button -->
                <button @click="openModal = true; viewMode = 'add'"
                    class="bg-black text-white px-4 py-2.5 rounded-lg shadow hover:bg-gray-800 transition text-sm flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Add Publisher
                </button>
            </div>
        </div>

        <!-- Table Area -->
        <div class="overflow-x-auto px-6 py-6">
            <table class="min-w-full table-auto">
                <thead>
                    <tr class="bg-gray-50 text-gray-700 text-sm uppercase">
                        <th class="px-6 py-3 text-left">ID</th>
                        <th class="px-6 py-3 text-left">Publisher</th>
                        <th class="px-6 py-3 text-left">Created</th>
                        <th class="px-6 py-3 text-left">Updated</th>
                        <th class="px-6 py-3 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($publishers as $publisher)
                        <tr class="hover:bg-gray-50 transition text-sm border-b border-gray-100">
                            <td class="px-6 py-4 text-gray-700">{{ $publisher->id }}</td>

                            <td class="px-6 py-4">
                                <p class="font-semibold text-gray-800">{{ $publisher->name }}</p>
                            </td>

                            <td class="px-6 py-4 text-gray-600">{{ $publisher->created_at->format('Y-m-d') }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $publisher->updated_at->format('Y-m-d') }}</td>

                            <td class="py-4 text-center flex gap-4 justify-center">
                                <button wire:click="viewPublisher({{ $publisher->id }})"
                                    @click="openModal = true; viewMode = 'view'"
                                    class="text-blue-600 hover:text-blue-800 font-medium flex items-center gap-1">
                                    <i class="fa-solid fa-pen"></i> Edit
                                </button>

                                <button wire:click="confirmDelete({{ $publisher->id }})"
                                    class="text-red-600 hover:text-red-800 font-medium flex items-center gap-1">
                                    <i class="fa-solid fa-trash"></i> Delete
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
         class="fixed inset-0 bg-black/40 flex items-center justify-center z-50">

        <div @click.away="openModal = false"
            class="bg-white w-full max-w-md rounded-xl shadow-xl p-6 relative">

            <button @click="openModal = false"
                class="absolute top-3 right-3 text-gray-400 hover:text-gray-600">✕</button>

            <h3 class="text-xl font-semibold text-gray-800 mb-4"
                x-text="
                    viewMode === 'add' ? 'Add Publisher' :
                    viewMode === 'edit' ? 'Edit Publisher' :
                    'View Publisher'
                ">
            </h3>

            <form wire:submit.prevent="savePublisher" class="space-y-4">

                <!-- Input Box -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Publisher Name</label>
                    <input type="text"
                        wire:model="name"
                        placeholder="Enter publisher name"
                        :disabled="viewMode === 'view'"
                        class="w-full rounded-lg px-4 py-3 shadow-sm border border-gray-200 focus:ring-2 focus:ring-blue-200 outline-none bg-white">
                </div>

                <!-- Footer Buttons -->
                <div class="flex justify-end space-x-3 pt-4">

                    <template x-if="viewMode === 'view'">
                        <button type="button"
                            @click="viewMode = 'edit'"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Edit
                        </button>
                    </template>

                    <template x-if="viewMode === 'edit' || viewMode === 'add'">
                        <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                            Save
                        </button>
                    </template>

                    <button type="button"
                        @click="openModal = false"
                        class="px-4 py-2 bg-gray-100 rounded-lg hover:bg-gray-200">
                        Close
                    </button>

                </div>

            </form>
        </div>
    </div>

</div>
