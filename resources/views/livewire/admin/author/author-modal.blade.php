<div x-data="{ open: @entangle('showModal') }" x-show="open" x-cloak
    x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-60 overflow-y-auto"
    @keydown.escape.window="open = false" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl mx-auto my-8 overflow-hidden transform transition-all"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="scale-95 opacity-0"
        x-transition:enter-end="scale-100 opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="scale-100 opacity-100" x-transition:leave-end="scale-95 opacity-0"
        @click.away="open = false">
        <!-- Header -->
        <div class="bg-gradient-to-r from-gray-600 px-6 py-4 text-white">
            <div class="flex justify-between items-center">
                <h2 id="modal-title" class="text-2xl font-bold">
                    @if($viewMode)
                        View Author
                    @elseif($editMode)
                        Edit Author
                    @else
                        Add New Author
                    @endif
                </h2>
                <button @click="open = false"
                    class="text-white hover:bg-white hover:bg-opacity-20 rounded-full p-2 transition"
                    aria-label="Close modal">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Body -->
        <div class="p-6 max-h-[70vh] overflow-y-auto">
            <form wire:submit.prevent="{{ $editMode ? 'updateAuthor' : 'saveAuthor' }}" class="space-y-6">

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Full Name <span
                            class="text-red-500">*</span></label>
                    <input id="name" type="text" wire:model.defer="name"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-shadow duration-200 disabled:bg-gray-50 disabled:cursor-not-allowed"
                        placeholder="Enter author name" @disabled($viewMode)>
                    @error('name') <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Bio -->
                <div>
                    <label for="bio" class="block text-sm font-semibold text-gray-700 mb-2">Biography</label>
                    <textarea id="bio" wire:model.defer="bio" rows="2"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-shadow duration-200 disabled:bg-gray-50 resize-none"
                        placeholder="Write a short bio..." @disabled($viewMode)></textarea>
                </div>
                 <div>
                    <label for="language" class="block text-sm font-semibold text-gray-700 mb-2">Language <span
                            class="text-red-500">*</span></label>
                    <input id="language" type="text" wire:model.defer="language"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-shadow duration-200 disabled:bg-gray-50 disabled:cursor-not-allowed"
                        placeholder="Enter author language" @disabled($viewMode)>
                    @error('language') <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- DOB -->
                <div>
                    <label for="dob" class="block text-sm font-semibold text-gray-700 mb-2">Date of Birth</label>
                    <input id="dob" type="date" wire:model.defer="dob"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-shadow duration-200 disabled:bg-gray-50"
                        @disabled($viewMode)>
                </div>

                <!-- Genres -->
                <div x-data="{ search: '' }" class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700">
                        Genres <span class="text-red-500">*</span>
                    </label>

                    <!-- Search Box -->
                    <div class="relative">
                        <input type="text" x-model="search" placeholder="Search genre..."
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        <i class="fa-solid fa-magnifying-glass absolute right-3 top-3 text-gray-400"></i>
                    </div>

                    <!-- Custom Checkbox List -->
                    <div class="border border-gray-300 rounded-xl max-h-48 overflow-y-auto p-2 bg-white space-y-1">
                        @foreach($genreOptions as $g)
                            <template x-if="'{{ strtolower($g) }}'.includes(search.toLowerCase())">
                                <label
                                    class="flex items-center gap-2 px-2 py-2 rounded-lg cursor-pointer hover:bg-gray-100">
                                    <input type="checkbox" value="{{ $g }}" wire:model.defer="genre"
                                        class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                    <span class="text-sm text-gray-700">{{ ucfirst($g) }}</span>
                                </label>
                            </template>
                        @endforeach
                    </div>

                    @error('genre')
                        <p class="text-xs text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>



                <!-- Status (Edit Mode Only) -->
                {{-- @if(!$viewMode)
                <div>
                    <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                    <select id="status" wire:model="status"
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-shadow duration-200">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                @endif --}}

                <!-- Profile Photo -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Profile Photo</label>
                    <div class="flex items-center gap-4">
                        <div class="flex-1">
                            <input type="file" wire:model="profile_photo" accept="image/*"
                                class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition"
                                @disabled($viewMode)>
                        </div>
                        <div class="shrink-0">
                            @if ($profile_photo)
                                <img src="{{ $profile_photo->temporaryUrl() }}" alt="Preview"
                                    class="h-16 w-16 rounded-full object-cover ring-4 ring-indigo-100">
                            @elseif($existing_photo)
                                <img src="{{ $existing_photo }}" alt="Current photo"
                                    class="h-16 w-16 rounded-full object-cover ring-4 ring-gray-100">
                            @else
                                <div
                                    class="h-16 w-16 rounded-full bg-gray-200 border-2 border-dashed border-gray-300 flex items-center justify-center">
                                    <i class="fa-solid fa-user text-gray-400"></i>
                                </div>
                            @endif
                        </div>
                    </div>
                    @error('profile_photo') <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Footer Buttons -->
                <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t border-gray-200 mt-6">
                    <button type="button" @click="open = false"
                        class="w-full sm:w-auto px-5 py-2.5 bg-gray-100 text-gray-700 font-medium rounded-xl hover:bg-gray-200 transition">
                        Cancel
                    </button>

                    @if ($viewMode)
                        <button type="button" wire:click="enableEdit"
                            class="w-full sm:w-auto px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-medium rounded-xl hover:from-indigo-700 hover:to-purple-700 transition shadow-md">
                            <i class="fa-solid fa-edit mr-2"></i> Edit Author
                        </button>
                    @else
                        <button type="submit"
                            class="w-full sm:w-auto px-6 py-2.5 bg-gradient-to-r from-green-600 to-emerald-600 text-white font-medium rounded-xl hover:from-green-700 hover:to-emerald-700 transition shadow-md flex items-center justify-center"
                            wire:loading.attr="disabled">
                            <span wire:loading.remove>{{ $editMode ? 'Update Author' : 'Save Author' }}</span>
                            <span wire:loading class="flex items-center">
                                <svg class="animate-spin h-4 w-4 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                                </svg>
                                Saving...
                            </span>
                        </button>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>