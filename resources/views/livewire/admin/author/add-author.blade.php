<section class="min-h-screen bg-gray-50 py-8 px-4">
    <div class="max-w-4xl mx-auto">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">
                        {{ $isEditing ? 'Edit Author' : 'Create New Author' }}
                    </h1>
                    <p class="text-gray-600 mt-2">
                        {{ $isEditing ? 'Update author information below.' : 'Fill out the details to add a new author.' }}
                    </p>
                </div>

                <a wire:navigate href="{{ route('authors.index') }}"
                    class="inline-flex items-center gap-3 px-5 py-2.5 bg-white text-gray-700 rounded-lg font-semibold border border-gray-300 hover:bg-gray-50 transition-all duration-200">
                    <i class="fa-solid fa-arrow-left text-sm"></i>
                    Back to Authors
                </a>
            </div>
        </div>

        <!-- Success Message -->
        @if (session()->has('success'))
            <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex items-center">
                    <i class="fa-solid fa-circle-check text-green-500 mr-3"></i>
                    <span class="text-green-700 font-medium">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <!-- Form -->
        <form wire:submit="save" enctype="multipart/form-data"
            class="bg-white border border-gray-200 rounded-xl p-6 md:p-8 space-y-8">

            <!-- Basic Information Section -->
            <div class="grid md:grid-cols-2 gap-6 md:gap-8">
                <!-- Name -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-800 mb-2">Full Name *</label>
                    <input type="text" wire:model.blur="name" placeholder="Enter author's full name"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-colors duration-200
                                  {{ $errors->has('name') ? 'border-red-500' : '' }}" />
                    @error('name')
                        <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                            <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Bio -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-800 mb-2">Biography *</label>
                    <textarea wire:model.blur="bio" rows="4" placeholder="Write a short biography about the author..."
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-colors duration-200
                                     {{ $errors->has('bio') ? 'border-red-500' : '' }}"></textarea>
                    <div class="flex justify-between items-center mt-1">
                        <p class="text-red-500 text-sm">
                            @error('bio')
                                {{ $message }}
                            @enderror
                        </p>
                        <p class="text-xs text-gray-500">{{ strlen($bio) }}/1000 characters</p>
                    </div>
                </div>

                <!-- Date of Birth -->
                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-2">Date of Birth</label>
                    <input type="date" wire:model.blur="dob"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-colors duration-200" />
                    @error('dob')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Language -->
                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-2">Primary Language</label>
                    <input type="text" wire:model.blur="language" placeholder="e.g., English, Spanish, French"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-colors duration-200" />
                    @error('language')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Profile Photo Section -->
            <div class="border-t border-gray-100 pt-8">
                <label class="block text-sm font-semibold text-gray-800 mb-4">Profile Photo</label>

                <div class="flex flex-col md:flex-row gap-8 items-start">
                    <!-- Current Photo Preview -->
                    @if ($existing_photo || $profile_photo)
                        <div class="flex flex-col items-center gap-3">
                            <div class="relative">
                                <img src="{{ $profile_photo ? $profile_photo->temporaryUrl() : asset('storage/' . $existing_photo) }}"
                                    alt="Profile preview"
                                    class="w-32 h-32 rounded-full object-cover border-2 border-gray-200">
                                @if ($existing_photo || $profile_photo)
                                    <button type="button" wire:click="removePhoto"
                                        class="absolute -top-2 -right-2 w-8 h-8 bg-red-500 text-white rounded-full flex items-center justify-center text-sm hover:bg-red-600 transition-colors duration-200">
                                        <i class="fa-solid fa-times"></i>
                                    </button>
                                @endif
                            </div>
                            <span class="text-sm text-gray-500">Current Photo</span>
                        </div>
                    @endif

                    <!-- Upload Area -->
                    <div class="flex-1">
                        <label
                            class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-gray-300 rounded-xl cursor-pointer bg-gray-50 hover:bg-gray-100 transition-colors duration-200
                                    {{ $errors->has('profile_photo') ? 'border-red-300' : '' }}">
                            <input type="file" wire:model="profile_photo" accept="image/*" class="hidden">
                            <div class="text-center p-4">
                                <i class="fa-solid fa-cloud-arrow-up text-blue-500 text-3xl mb-3"></i>
                                <p class="text-gray-700 font-medium mb-1">Click to upload photo</p>
                                <p class="text-xs text-gray-500">PNG, JPG, WEBP (Max 2MB)</p>
                            </div>
                        </label>
                        @error('profile_photo')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror

                        @if ($profile_photo)
                            <div class="mt-3 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                <p class="text-sm text-blue-700 flex items-center gap-2">
                                    <i class="fa-solid fa-info-circle"></i>
                                    New photo selected: {{ $profile_photo->getClientOriginalName() }}
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Genres Section -->
            <div class="border-t border-gray-100 pt-8">
                <label class="block text-sm font-semibold text-gray-800 mb-4">Genres *</label>
                <p class="text-sm text-gray-600 mb-4">Select all genres that apply to this author</p>

                @if (count($genreOptions) > 0)
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
                        @foreach ($genreOptions as $option)
                            <button type="button" wire:click="toggleGenre('{{ $option }}')"
                                class="p-3 text-sm font-medium rounded-lg border transition-all duration-200 text-center
                               {{ in_array($option, $genre)
                                   ? 'bg-blue-50 text-blue-700 border-blue-300'
                                   : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50' }}">
                                {{ $option }}
                            </button>
                        @endforeach
                    </div>

                    <!-- Selected Genres Display -->
                    @if (count($genre) > 0)
                        <div class="mt-4">
                            <p class="text-sm font-medium text-gray-700 mb-2">Selected Genres:</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($genre as $selected)
                                    <span
                                        class="inline-flex items-center gap-2 px-3 py-1.5 bg-blue-100 text-blue-700 text-sm font-medium rounded-full border border-blue-200">
                                        <i class="fa-solid fa-check text-xs"></i>
                                        {{ $selected }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @else
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <i class="fa-solid fa-exclamation-triangle text-yellow-500 mr-3"></i>
                            <div>
                                <p class="text-yellow-700 font-medium">No genres available</p>
                                <p class="text-yellow-600 text-sm mt-1">Please add some categories first from the
                                    categories section.</p>
                            </div>
                        </div>
                    </div>
                @endif

                @error('genre')
                    <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Education & Status Section -->
            <div class="grid md:grid-cols-2 gap-6 md:gap-8 border-t border-gray-100 pt-8">
                <!-- Education -->
                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-2">Education</label>
                    <input type="text" wire:model.blur="education"
                        placeholder="e.g., Master's in Literature, PhD in Physics"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-colors duration-200" />
                    @error('education')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-sm font-semibold text-gray-800 mb-3">Status</label>
                    <div class="flex items-center gap-4">
                        <button type="button"
                            wire:click="$set('status', '{{ $status === 'active' ? 'inactive' : 'active' }}')"
                            class="relative inline-flex items-center h-7 w-14 rounded-full transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2
                                       {{ $status === 'active' ? 'bg-green-500' : 'bg-gray-300' }}">
                            <span
                                class="inline-block h-5 w-5 transform bg-white rounded-full shadow-lg transition-transform duration-300
                                        {{ $status === 'active' ? 'translate-x-8' : 'translate-x-1' }}"></span>
                        </button>
                        <div>
                            <span
                                class="text-sm font-semibold block {{ $status === 'active' ? 'text-green-600' : 'text-gray-500' }}">
                                {{ ucfirst($status) }}
                            </span>
                            <span class="text-xs text-gray-500">
                                {{ $status === 'active' ? 'Author is visible' : 'Author is hidden' }}
                            </span>
                        </div>
                    </div>
                    @error('status')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <div class="border-t border-gray-100 pt-8">
                <button type="submit" wire:loading.attr="disabled"
                    class="w-full py-4 px-6 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg border border-blue-700 transition-all duration-200
                               disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-3">
                    <i class="fa-solid {{ $isEditing ? 'fa-pen-to-square' : 'fa-user-plus' }}"></i>
                    <span wire:loading.remove>{{ $isEditing ? 'Update Author' : 'Create Author' }}</span>
                    <span wire:loading>
                        <i class="fa-solid fa-spinner fa-spin"></i>
                        {{ $isEditing ? 'Updating...' : 'Creating...' }}
                    </span>
                </button>
            </div>
        </form>
    </div>
</section>
