<div class="min-h-screen bg-gray-50 py-8 px-4">
    <div class="max-w-7xl mx-auto">

        <!-- Header -->
        <div class="mb-8 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <h1 class="text-3xl font-medium text-gray-900">Authors Management</h1>

            <div class="flex items-center space-x-2">
                <input type="text" wire:model.live="search"
                    placeholder="Search authors..."
                    class="w-64 pl-3 pr-4 py-2 border rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500">

                <select wire:model.live="statusFilter"
                    class="w-40 px-3 py-2 border rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                    <option value="">All Status</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>

                <button wire:click="create"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg">
                    <i class="fa-solid fa-user-plus mr-2"></i>Add Author
                </button>
            </div>
        </div>

        <!-- Author Table -->
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="min-w-full table-auto border-collapse">
                <thead class="bg-gray-100 border-b">
                    <tr class="text-left text-gray-700">
                        <th class="px-6 py-3">#</th>
                        <th class="px-6 py-3">Photo</th>
                        <th class="px-6 py-3">Name</th>
                        <th class="px-6 py-3">Language</th>
                        <th class="px-6 py-3">Genres</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($authors as $index => $author)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-6 py-3 text-gray-700">{{ $index + 1 }}</td>
                            <td class="px-6 py-3">
                                @if ($author->profile_photo)
                                    <img src="{{ $author->profile_photo }}" 
                                        class="w-12 h-12 rounded-full object-cover border">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($author->name) }}&background=random"
                                        class="w-12 h-12 rounded-full border">
                                @endif
                            </td>
                            <td class="px-6 py-3 font-medium text-gray-900">{{ $author->name }}</td>
                            <td class="px-6 py-3 text-gray-700">{{ $author->language ?? '-' }}</td>
                            <td class="px-6 py-3 text-gray-700">
                                @if(is_array($author->genre))
                                    {{ implode(', ', $author->genre) }}
                                @else
                                    {{ $author->genre }}
                                @endif
                            </td>
                           <td class="px-6 py-3">
                                <button 
                                    wire:click="toggleStatus({{ $author->id }})"
                                    class="flex items-center gap-2 px-3 py-1.5 rounded-full text-sm font-semibold transition-all duration-200
                                        {{ $author->status === 'active' 
                                            ? 'bg-green-100 text-green-700 hover:bg-green-200' 
                                            : 'bg-red-100 text-red-700 hover:bg-red-200' }}"
                                    title="Click to toggle status">
                                    <i class="fa-solid {{ $author->status === 'active' ? 'fa-toggle-on text-green-600' : 'fa-toggle-off text-red-600' }} text-lg"></i>
                                    {{ ucfirst($author->status) }}
                                </button>
                            </td>

                           <td class="px-6 py-3">
                                <div class="flex items-center gap-3">

                                    <!-- View Button -->
                                    <button 
                                        wire:click="viewAuthor({{ $author->id }})"
                                        class="flex items-center justify-center w-8 h-8 rounded-full bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-800 transition-all duration-200"
                                        title="View Author"
                                    >
                                        <i class="fa-solid fa-eye text-sm"></i>
                                    </button>

                                    <!-- Delete Button -->
                                    <button 
                                        wire:click="confirmDelete({{ $author->id }})"
                                        class="flex items-center justify-center w-8 h-8 rounded-full bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-800 transition-all duration-200"
                                        title="Delete Author"
                                    >
                                        <i class="fa-solid fa-trash text-sm"></i>
                                    </button>

                                </div>


                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-gray-500">No authors found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Success Message -->
        @if (session()->has('success'))
            <div class="mt-4 bg-green-50 border border-green-200 rounded-lg p-4 text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <!-- Add/Edit/View Author Modal -->
        @if ($showModal)
            <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl p-6 relative">
                    <button wire:click="$set('showModal', false)"
                        class="absolute top-3 right-3 text-gray-500 hover:text-gray-700">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>

                    <h2 class="text-2xl font-semibold mb-4 text-gray-800">
                        @if($viewMode)
                            View Author
                        @elseif($editMode)
                            Edit Author
                        @else
                            Add New Author
                        @endif
                    </h2>

                    <form wire:submit.prevent="{{ $editMode ? 'updateAuthor' : 'saveAuthor' }}" class="space-y-4">
                        <!-- All input fields same, just disabled if viewMode -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Name</label>
                            <input type="text" wire:model="name"
                                class="w-full border rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500"
                                @if($viewMode) disabled @endif>
                            @error('name') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Bio</label>
                            <textarea wire:model="bio"
                                class="w-full border rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500"
                                @if($viewMode) disabled @endif></textarea>
                            @error('bio') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Date of Birth</label>
                                <input type="date" wire:model="dob"
                                    class="w-full border rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500"
                                    @if($viewMode) disabled @endif>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Language</label>
                                <input type="text" wire:model="language"
                                    class="w-full border rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500"
                                    @if($viewMode) disabled @endif>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Genre</label>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($genreOptions as $genreOption)
                                    <label class="flex items-center gap-1 text-sm">
                                        <input type="checkbox" wire:model="genre" value="{{ $genreOption }}"
                                            @if($viewMode) disabled @endif>
                                        {{ $genreOption }}
                                    </label>
                                @endforeach
                            </div>
                            @error('genre') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Education</label>
                                <input type="text" wire:model="education"
                                    class="w-full border rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500"
                                    @if($viewMode) disabled @endif>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Status</label>
                                <select wire:model="status"
                                    class="w-full border rounded-lg px-3 py-2 focus:ring-1 focus:ring-blue-500"
                                    @if($viewMode) disabled @endif>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Profile Photo</label>
                            <input type="file" wire:model="profile_photo"
                                class="w-full border rounded-lg px-3 py-2"
                                @if($viewMode) disabled @endif>

                            @if ($profile_photo)
                                <img src="{{ $profile_photo->temporaryUrl() }}"
                                    class="mt-2 w-20 h-20 rounded-full object-cover border">
                            @elseif($existing_photo)
                                <img src="{{ $existing_photo }}"
                                    class="mt-2 w-20 h-20 rounded-full object-cover border">
                            @endif
                        </div>

                        <div class="flex justify-between mt-6">
                            <button type="button" wire:click="$set('showModal', false)"
                                class="px-4 py-2 rounded-lg bg-gray-200 hover:bg-gray-300">Close</button>

                            <div>
                                @if($viewMode)
                                    <button type="button" wire:click="enableEdit"
                                        class="px-4 py-2 rounded-lg bg-yellow-500 text-white hover:bg-yellow-600">
                                        Edit
                                    </button>
                                @else
                                    <button type="submit"
                                        class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-70"
                                        wire:loading.attr="disabled"
                                        wire:target="profile_photo, saveAuthor, updateAuthor">
                                        <span wire:loading.remove wire:target="profile_photo, saveAuthor, updateAuthor">
                                            {{ $editMode ? 'Update' : 'Save' }}
                                        </span>
                                        <span wire:loading wire:target="profile_photo, saveAuthor, updateAuthor">
                                            <i class="fa-solid fa-spinner fa-spin mr-2"></i> Uploading...
                                        </span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endif

    </div>
</div>
