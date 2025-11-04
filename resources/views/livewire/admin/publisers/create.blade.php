<div>
    @if ($showModal)
        <!-- Backdrop + Modal -->
        <div 
            class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900 bg-opacity-50 p-4"
            wire:click.away="closeModal"
            x-data
            x-transition.opacity.duration.300ms
        >
            <!-- Modal Card -->
            <div 
                class="w-full max-w-md bg-white rounded-lg shadow-xl p-6"
                @click.stop
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
            >
                <h2 class="text-xl font-semibold text-gray-900 mb-5">
                    {{ $publisherId ? 'Edit Publisher' : 'Create New Publisher' }}
                </h2>

                <form wire:submit.prevent="save">
                    <div class="mb-5">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Publisher Name <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="name"
                            wire:model.live="name"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all @error('name') border-red-500 @enderror"
                            placeholder="Enter publisher name"
                            autocomplete="off"
                        >
                        @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3 mt-6">
                        <button 
                            type="button"
                            wire:click="closeModal"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-md hover:bg-gray-200 transition-colors"
                        >
                            Cancel
                        </button>
                        <button 
                            type="submit"
                            class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700 transition-colors"
                        >
                            {{ $publisherId ? 'Update Publisher' : 'Create Publisher' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
