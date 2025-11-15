<div 
    x-data="{ open: @entangle('showModal') }"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
>
    <div 
        class="bg-white rounded-lg shadow-xl w-full max-w-xl p-6 relative"
        @click.away="open = false"
    >
        <!-- Close Button -->
        <button 
            class="absolute top-3 right-3 text-gray-500 hover:text-gray-700"
            @click="open = false"
        >
            <i class="fa-solid fa-xmark"></i>
        </button>

        <!-- Modal Title -->
        <h2 class="text-xl font-semibold mb-4 text-gray-800">
            @if($viewMode)
                View Author
            @elseif($editMode)
                Edit Author
            @else
                Add Author
            @endif
        </h2>

        <!-- FORM -->
        <form wire:submit.prevent="{{ $editMode ? 'updateAuthor' : 'saveAuthor' }}" class="space-y-4">

            <!-- Name -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Name</label>
                <input type="text" wire:model="name" 
                    class="w-full border px-3 py-2 rounded-lg"
                    @disabled($viewMode)
                >
                @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <!-- Bio -->
            <div>
                <label class="block text-sm font-medium">Bio</label>
                <textarea wire:model="bio"
                    class="w-full border px-3 py-2 rounded-lg"
                    @disabled($viewMode)
                ></textarea>
            </div>

            <!-- DOB -->
            <div>
                <label class="block text-sm font-medium">DOB</label>
                <input type="date" wire:model="dob"
                    class="w-full border px-3 py-2 rounded-lg"
                    @disabled($viewMode)
                >
            </div>

            <!-- Genre Multi Select -->
            <div>
                <label class="block text-sm font-medium">Genres</label>
                <select wire:model="genre" multiple class="w-full border px-3 py-2 rounded-lg"
                    @disabled($viewMode)
                >
                    @foreach($genreOptions as $g)
                        <option value="{{ $g }}">{{ $g }}</option>
                    @endforeach
                </select>
                @error('genre') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>

            <!-- Status (only in edit mode) -->
            @if(!$viewMode)
                <div>
                    <label class="block text-sm font-medium">Status</label>
                    <select wire:model="status"
                        class="w-full border px-3 py-2 rounded-lg">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            @endif

            <!-- Photo -->
            <div>
                <label class="block text-sm font-medium">Profile Photo</label>
                <input type="file" wire:model="profile_photo" class="w-full">

                <div class="mt-2">
                    @if ($profile_photo)
                        <img src="{{ $profile_photo->temporaryUrl() }}" class="h-20 w-20 rounded-full">
                    @elseif($existing_photo)
                        <img src="{{ $existing_photo }}" class="h-20 w-20 rounded-full">
                    @endif
                </div>
            </div>

            <!-- FOOTER BUTTONS -->
            <div class="flex justify-end pt-3 gap-3">

                <button 
                    type="button"
                    class="px-4 py-2 bg-gray-200 rounded-lg"
                    @click="open = false"
                >Close</button>

                @if ($viewMode)
                    <button 
                        type="button"
                        wire:click="enableEdit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg"
                    >
                        Edit
                    </button>
                @else
                    <button 
                        type="submit"
                        class="px-4 py-2 bg-green-600 text-white rounded-lg"
                    >
                        {{ $editMode ? 'Update' : 'Save' }}
                    </button>
                @endif
            </div>

        </form>
    </div>
</div>
