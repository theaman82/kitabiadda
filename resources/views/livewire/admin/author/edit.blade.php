<div>
    @if($showEditModal)
    <!-- Modal Background -->
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <!-- Modal Container -->
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl h-[90vh] flex flex-col overflow-hidden">
            
            <!-- Modal Header -->
            <div class="flex justify-between items-center border-b border-gray-200 p-6">
                <h2 class="text-2xl font-bold text-gray-900">Edit Author</h2>
                <button class="text-gray-400 hover:text-gray-600 text-xl" wire:click="$set('showEditModal', false)">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Modal Body (Scrollable) -->
            <div class="flex-1 overflow-y-auto p-6 space-y-5">
                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" wire:model="name"
                        class="mt-2 block w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                </div>

                <!-- Bio -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Bio</label>
                    <textarea wire:model="bio" rows="4"
                        class="mt-2 block w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm"></textarea>
                </div>

                <!-- DOB and Education -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">DOB</label>
                        <input type="date" wire:model="dob"
                            class="mt-2 block w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Education</label>
                        <input type="text" wire:model="education"
                            class="mt-2 block w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                    </div>
                </div>

                <!-- Language and Status -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Language</label>
                        <input type="text" wire:model="language"
                            class="mt-2 block w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <select wire:model="status"
                            class="mt-2 block w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                <!-- Profile Photo -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Profile Photo</label>
                    <input type="file" wire:model="profile_photo" class="mt-2 block w-full">
                    <div class="mt-3 flex items-center gap-4">
                        @if($profile_photo)
                            <img src="{{ $profile_photo->temporaryUrl() }}" class="w-28 h-28 object-cover rounded-full border border-gray-200 shadow-sm">
                        @elseif($author->profile_photo)
                            <img src="{{ asset('storage/'.$author->profile_photo) }}" class="w-28 h-28 object-cover rounded-full border border-gray-200 shadow-sm">
                        @endif
                    </div>
                </div>
            </div>

            <!-- Modal Footer (Pinned) -->
            <div class="flex justify-end gap-4 border-t border-gray-200 p-6 bg-gray-50">
                <button class="px-5 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition"
                    wire:click="$set('showEditModal', false)">
                    Cancel
                </button>
                <button class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition"
                    wire:click="updateAuthor">
                    Save Changes
                </button>
            </div>
        </div>
    </div>
    @endif
</div>
