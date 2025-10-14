<div>
    @if($showEditModal)
    <!-- Edit Author Modal -->
    <div class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 overflow-y-auto transition-opacity duration-300"
         x-data="{ open: true }" x-show="open" x-cloak>
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-3xl mx-4 p-8 max-h-[85vh] overflow-y-auto transform transition-all duration-300">
            <!-- Header -->
            <div class="flex justify-between items-center border-b border-gray-200 pb-4 mb-6">
                <h2 class="text-3xl font-bold text-gray-900 tracking-tight">Edit Author</h2>
                <button class="text-gray-500 hover:text-gray-700 hover:bg-gray-100 p-2 rounded-full transition-all duration-200"
                        wire:click="$set('showEditModal', false)" x-on:click="open = false">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <!-- Body -->
            <div class="space-y-6">
                <!-- Name -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Name</label>
                    <input type="text" wire:model="name"
                           class="block w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm bg-gray-50 text-gray-900 placeholder-gray-400 transition-all duration-200"
                           placeholder="Enter author name">
                    @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Bio -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Bio</label>
                    <textarea wire:model="bio" rows="4"
                              class="block w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm bg-gray-50 text-gray-900 placeholder-gray-400 transition-all duration-200"
                              placeholder="Enter author bio"></textarea>
                    @error('bio') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Genres -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Genres</label>
                    <div class="relative max-h-64 overflow-y-auto rounded-xl border border-gray-200 bg-gray-50 p-4 shadow-sm scrollbar-custom">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @if($categories->isNotEmpty())
                                @foreach ($categories as $cat)
                                    <label class="flex items-center space-x-3 p-3 rounded-lg border border-gray-200 bg-white shadow-sm hover:border-blue-500 hover:bg-blue-50 transition-all duration-200 cursor-pointer">
                                        <input type="checkbox" value="{{ $cat->name }}" wire:model="genre"
                                               class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500 focus:ring-2 focus:ring-offset-2">
                                        <span class="text-gray-700 text-sm font-medium">{{ $cat->name }}</span>
                                    </label>
                                @endforeach
                            @else
                                <p class="text-gray-500 text-sm">No genres available.</p>
                            @endif
                        </div>
                    </div>
                    @error('genre') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- DOB and Education -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Date of Birth</label>
                        <input type="date" wire:model="dob"
                               class="block w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm bg-gray-50 text-gray-900 transition-all duration-200">
                        @error('dob') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Education</label>
                        <input type="text" wire:model="education"
                               class="block w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm bg-gray-50 text-gray-900 placeholder-gray-400 transition-all duration-200"
                               placeholder="Enter education details">
                        @error('education') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Language and Status -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Language</label>
                        <input type="text" wire:model="language"
                               class="block w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm bg-gray-50 text-gray-900 placeholder-gray-400 transition-all duration-200"
                               placeholder="Enter language">
                        @error('language') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                        <select wire:model="status"
                                class="block w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm bg-gray-50 text-gray-900 transition-all duration-200">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                        @error('status') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Profile Photo -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Profile Photo</label>
                    <input type="file" wire:model="profile_photo"
                           class="block w-full text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-blue-50 file:text-blue-700 file:font-medium file:hover:bg-blue-100 transition-all duration-200">
                    <div class="mt-4 flex items-center gap-4">
                        @if($profile_photo)
                            <img src="{{ $profile_photo->temporaryUrl() }}"
                                 class="w-28 h-28 object-cover rounded-full border border-gray-200 shadow-md">
                        @elseif($author->profile_photo)
                            <img src="{{ asset('storage/' . $author->profile_photo) }}"
                                 class="w-28 h-28 object-cover rounded-full border border-gray-200 shadow-md">
                        @else
                            <div class="w-28 h-28 rounded-full bg-gray-100 border border-gray-200 flex items-center justify-center text-gray-400 text-sm font-medium">
                                No Image
                            </div>
                        @endif
                    </div>
                    @error('profile_photo') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Footer -->
            <div class="flex justify-end gap-4 border-t border-gray-200 pt-6 mt-6 bg-gray-50 rounded-b-3xl px-8 py-6">
                <button class="px-6 py-2.5 bg-gray-200 text-gray-700 rounded-xl font-medium hover:bg-gray-300 hover:shadow-md transition-all duration-200"
                        wire:click="cancel">
                    Cancel
                </button>
                <button class="px-6 py-2.5 bg-blue-600 text-white rounded-xl font-medium hover:bg-blue-700 hover:shadow-md transition-all duration-200"
                        wire:click="updateAuthor">
                    Save Changes
                </button>
            </div>
        </div>
    </div>
    @endif
</div>  