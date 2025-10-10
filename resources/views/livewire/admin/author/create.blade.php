<div class="max-w-4xl mx-auto py-10 px-4 sm:px-6 lg:px-8 bg-white shadow-md rounded-xl">

    <h2 class="text-2xl font-bold text-gray-800 mb-6">Create New Author</h2>

    @if (session()->has('message'))
        <div class="mb-4 text-green-600 font-medium">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit.prevent="save" enctype="multipart/form-data" class="space-y-6">

        {{-- Name --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" wire:model="name" placeholder="Author Name"
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        {{-- Bio --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Bio</label>
            <textarea wire:model="bio" placeholder="Short Bio"
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500" rows="4"></textarea>
            @error('bio') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        {{-- Profile Photo --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Profile Photo</label>
            <input type="file" wire:model="profile_photo"
                class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            @error('profile_photo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        {{-- Date of Birth --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Date of Birth</label>
            <input type="date" wire:model="dob"
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
            @error('dob') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        {{-- Genre (Multi-select) --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Genre</label>
            <select wire:model="genre" multiple
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="Fiction">Fiction</option>
                <option value="Non-fiction">Non-fiction</option>
                <option value="Science">Science</option>
                <option value="Biography">Biography</option>
                <option value="Poetry">Poetry</option>
            </select>
            @error('genre') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        {{-- Education --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Education</label>
            <input type="text" wire:model="education" placeholder="Education"
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
            @error('education') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        {{-- Language --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Language</label>
            <input type="text" wire:model="language" placeholder="Language"
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
            @error('language') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        {{-- Status --}}
        <div>
            <label class="block text-sm font-medium text-gray-700">Status</label>
            <select wire:model="status"
                class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2 focus:ring-blue-500 focus:border-blue-500">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
            @error('status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        {{-- Submit Button --}}
        <div class="pt-4">
            <button type="submit"
                class="w-full bg-blue-600 text-white font-semibold py-2 px-4 rounded-md hover:bg-blue-700 transition">
                Save Author
            </button>
        </div>

    </form>
</div>
