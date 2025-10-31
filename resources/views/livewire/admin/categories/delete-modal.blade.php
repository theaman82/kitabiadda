<div>
    @if($show)
        <!-- Background overlay -->
        <div class="fixed inset-0 bg-black bg-opacity-50 z-40" wire:click="closeModal"></div>
        
        <!-- Modal -->
        <div class="fixed inset-0 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4">
                <!-- Modal header -->
                <div class="flex items-center justify-between p-4 border-b">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Confirm Deletion
                    </h3>
                    <button wire:click="closeModal" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Modal body -->
                <div class="p-4">
                    <p class="text-gray-600">
                        Are you sure you want to delete <strong>"{{ $itemName }}"</strong>? This action cannot be undone.
                    </p>
                </div>

                <!-- Modal footer -->
                <div class="flex justify-end space-x-3 p-4 border-t">
                    <button 
                        wire:click="closeModal"
                        class="px-4 py-2 text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50"
                    >
                        Cancel
                    </button>
                    <button 
                        wire:click="delete"
                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700"
                    >
                        Delete
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>