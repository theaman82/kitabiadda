<section class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-gray-100 py-12 px-6 sm:px-12 lg:px-24">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-10 border-b pb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Create New Author</h1>
            <p class="text-gray-500 mt-1">Fill out the details below to add a new author to the system.</p>
        </div>

        <a href="{{ route('authors.index') }}"
            class="mt-4 sm:mt-0 inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 shadow-md transition-all">
            <i class="fa-solid fa-eye"></i> View All Authors
        </a>
    </div>

    {{-- Success Message --}}
    @if (session()->has('message'))
        <div
            class="mb-8 px-4 py-3 text-green-700 bg-green-100 border border-green-200 rounded-lg text-sm font-medium max-w-3xl mx-auto">
            {{ session('message') }}
        </div>
    @endif

    {{-- Form --}}
    <form wire:submit.prevent="save" enctype="multipart/form-data"
        class="grid md:grid-cols-2 gap-x-10 gap-y-8 max-w-6xl mx-auto bg-white rounded-2xl shadow-lg p-10 border border-gray-100">

        {{-- Name --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Name</label>
            <input type="text" wire:model.live="name" placeholder="Enter author's full name"
                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-100 p-3 text-gray-700 placeholder-gray-400" />
            @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- DOB --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Date of Birth</label>
            <input type="date" wire:model.live="dob"
                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-100 p-3 text-gray-700" />
            @error('dob') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Bio --}}
        <div class="md:col-span-2">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Bio</label>
            <textarea wire:model.live="bio" placeholder="Write a short biography..."
                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-100 p-3 text-gray-700 placeholder-gray-400"
                rows="4"></textarea>
            @error('bio') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Profile Photo --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Profile Photo</label>
            <label
                class="flex flex-col items-center justify-center h-40 w-full border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-gray-100 transition">
                <input type="file" wire:model.live="profile_photo" accept="image/*" class="hidden">
                <i class="fa-solid fa-cloud-arrow-up text-blue-500 text-3xl mb-2"></i>
                <span class="text-gray-700 font-medium">Click to upload</span>
                <span class="text-xs text-gray-500 mt-1">PNG, JPG or WEBP (max 2MB)</span>
            </label>
            @error('profile_photo') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Genre --}}
        <div>
            <!-- Genre Section -->
            <!-- Genre Section -->
            <div class="w-full max-w-md">
                <label class="block text-sm font-semibold text-gray-800 mb-3">Genre</label>

                <div
                    class="relative max-h-56 overflow-y-auto rounded-lg border border-gray-200 bg-gray-50 p-4 shadow-sm scrollbar-thin scrollbar-thumb-blue-400 scrollbar-track-gray-100">
                    <div class="grid grid-cols-2 gap-3">
                        @foreach ($categories as $cat)
                            <label
                                class="flex items-center space-x-3 p-3 rounded-lg border border-gray-200 bg-white shadow-sm hover:border-blue-500 hover:bg-blue-50 transition-all duration-200 cursor-pointer">
                                <input type="checkbox" value="{{ $cat->name }}" wire:model="genre"
                                    class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500 focus:ring-2 focus:ring-offset-2">
                                <span class="text-gray-700 text-sm font-medium">{{ $cat->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
            @if(!empty($genre))
                <div class="flex flex-wrap gap-2 mt-3">
                    @foreach($genre as $selected)
                        <span
                            class="inline-flex items-center px-3 py-1 text-sm bg-blue-100 text-blue-700 rounded-full shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 mr-1 text-blue-500" viewBox="0 0 20 20"
                                fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M16.704 5.29a1 1 0 00-1.414 0L8 12.586 4.707 9.293a1 1 0 10-1.414 1.414l4 4a1 1 0 001.414 0l8-8a1 1 0 000-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                            {{ $selected }}
                        </span>
                    @endforeach
                </div>
            @endif
            @error('genre') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Education --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Education</label>
            <input type="text" wire:model.live="education" placeholder="e.g. Master's in Literature"
                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-100 p-3 text-gray-700 placeholder-gray-400" />
            @error('education') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Language --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Language</label>
            <input type="text" wire:model.live="language" placeholder="e.g. English, Hindi"
                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-100 p-3 text-gray-700 placeholder-gray-400" />
            @error('language') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Status Toggle --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
            <div class="flex items-center gap-3">
                <button type="button" wire:click="$set('status', '{{ $status === 'active' ? 'inactive' : 'active' }}')"
                    class="relative inline-flex items-center h-6 w-12 rounded-full transition-all duration-300 focus:outline-none
                    {{ $status === 'active' ? 'bg-green-500' : 'bg-gray-300' }}">
                    <span class="inline-block h-5 w-5 transform bg-white rounded-full shadow-md transition-transform duration-300
                        {{ $status === 'active' ? 'translate-x-6' : 'translate-x-1' }}"></span>
                </button>
                <span class="text-sm font-semibold {{ $status === 'active' ? 'text-green-600' : 'text-gray-500' }}">
                    {{ ucfirst($status) }}
                </span>
            </div>
            @error('status') <p class="text-red-500 text-sm mt-2">{{ $message }}</p> @enderror
        </div>

        {{-- Submit Button --}}
        <div class="md:col-span-2 pt-6">
            <button type="submit"
                class="w-full py-3 px-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow-md transition-all duration-300">
                <i class="fa-solid fa-user-plus mr-2"></i> Save Author
            </button>
        </div>
    </form>
</section>