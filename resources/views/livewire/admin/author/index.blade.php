    {{-- resources/views/livewire/admin/author/index.blade.php --}}

    <div class="min-h-screen bg-gray-50 py-6 px-4 sm:py-8 sm:px-6">
        <div class="max-w-7xl mx-auto">

            <!-- Success Message -->
            @if (session()->has('success'))
                <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4 text-green-700 flex items-center gap-2 text-sm sm:text-base">
                    <i class="fa-solid fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Header -->
            <div class="mb-6 sm:mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <h1 class="text-2xl sm:text-3xl font-medium text-gray-900">Authors Management</h1>

                <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                    <!-- Search -->
                    <input type="text" wire:model.live="search"
                        placeholder="Search authors..."
                        class="w-full sm:w-64 pl-3 pr-4 py-2 text-sm border rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition">

                    <!-- Status Filter -->
                    <select wire:model.live="statusFilter"
                        class="w-full sm:w-40 px-3 py-2 text-sm border rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>

                    <!-- Add Button -->
                    <button wire:click="create"
                        class="w-full sm:w-auto bg-gray-600 hover:bg-gray-700 text-white font-semibold px-4 py-2 rounded-lg text-sm flex items-center justify-center gap-2 transition">
                        <i class="fa-solid fa-user-plus"></i>
                        <span class="hidden sm:inline">Add Author</span>
                        <span class="sm:hidden">Add</span>
                    </button>
                </div>
            </div>

            <!-- Author Table - Responsive Wrapper -->
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full table-auto border-collapse">
                        <thead class="bg-gray-100 border-b">
                            <tr class="text-left text-gray-700 text-xs sm:text-sm">
                                <th class="px-3 sm:px-6 py-3">#</th>
                                <th class="px-3 sm:px-6 py-3">Photo</th>
                                <th class="px-3 sm:px-6 py-3">Name</th>
                                <th class="px-3 sm:px-6 py-3 hidden sm:table-cell">Language</th>
                                <th class="px-3 sm:px-6 py-3 hidden lg:table-cell">Genres</th>
                                <th class="px-3 sm:px-6 py-3">Status</th>
                                <th class="px-3 sm:px-6 py-3">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($authors as $index => $author)
                                <tr class="border-b border-gray-200 hover:bg-gray-50 transition-colors text-xs sm:text-sm">
                                    <!-- # -->
                                    <td class="px-3 sm:px-6 py-3 text-gray-700">{{ $loop->iteration }}</td>

                                    <!-- Photo -->
                                    <td class="px-3 sm:px-6 py-3">
                                        @if ($author->profile_photo)
                                            <img src="{{ $author->profile_photo }}" 
                                                class="w-10 h-10 sm:w-12 sm:h-12 rounded-full object-cover border">
                                        @else
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($author->name) }}&background=random"
                                                class="w-10 h-10 sm:w-12 sm:h-12 rounded-full border">
                                        @endif
                                    </td>

                                    <!-- Name -->
                                    <td class="px-3 sm:px-6 py-3 font-medium text-gray-900 max-w-32 sm:max-w-none truncate">
                                        {{ $author->name }}
                                    </td>

                                    <!-- Language (Hidden on mobile) -->
                                    <td class="px-3 sm:px-6 py-3 text-gray-700 hidden sm:table-cell">
                                        {{ $author->language ?? '-' }}
                                    </td>

                                    <!-- Genres (Hidden on <lg) -->
                                    <td class="px-3 sm:px-6 py-3 text-gray-700 hidden lg:table-cell">
                                        @php
                                            $genres = is_array($author->genre) ? $author->genre : json_decode($author->genre, true);
                                        @endphp
                                        <span class="truncate block max-w-40">
                                            {{ is_array($genres) ? implode(', ', $genres) : $genres }}
                                        </span>
                                    </td>

                                    <!-- Status -->
                                    <td class="px-3 sm:px-6 py-3 text-center">
                                        <button 
                                            wire:click="toggleStatus({{ $author->id }})"
                                            class="flex items-center gap-1 sm:gap-2 focus:outline-none mx-auto"
                                            title="Toggle status">
                                            <div class="relative w-9 h-4 sm:w-10 sm:h-5 rounded-full transition-colors duration-300
                                                {{ $author->status === 'active' ? 'bg-green-500' : 'bg-gray-300' }}">
                                                <div class="absolute top-0.5 left-0.5 w-3 h-3 sm:w-4 sm:h-4 bg-white rounded-full transition-transform duration-300
                                                    {{ $author->status === 'active' ? 'translate-x-4 sm:translate-x-5' : '' }}">
                                                </div>
                                            </div>
                                            <span class="text-xs sm:text-sm {{ $author->status === 'active' ? 'text-green-600' : 'text-gray-500' }} font-medium">
                                                {{ ucfirst($author->status) }}
                                            </span>
                                        </button>
                                    </td>

                                    <!-- Action -->
                                    <td class="px-3 sm:px-6 py-3">
                                        <div class="flex items-center gap-2">
                                            <button 
                                                wire:click="viewAuthor({{ $author->id }})"
                                                class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-800 transition flex items-center justify-center"
                                                title="View">
                                                <i class="fa-solid fa-eye text-xs"></i>
                                            </button>

                                            <button 
                                                wire:click="confirmDelete({{ $author->id }})"
                                                class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-800 transition flex items-center justify-center"
                                                title="Delete">
                                                <i class="fa-solid fa-trash text-xs"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Mobile-only: Extra Info Row -->
                                <tr class="sm:hidden border-b border-gray-200 bg-gray-50 text-xs">
                                    <td colspan="7" class="px-3 py-2">
                                        <div class="flex justify-between text-gray-600">
                                            <span>Lang: {{ $author->language ?? '-' }}</span>
                                            <span class="truncate max-w-40">
                                                {{ is_array($genres ?? []) ? implode(', ', $genres) : ($genres ?? '-') }}
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                                        <i class="fa-solid fa-inbox text-2xl mb-2 block"></i>
                                        No authors found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Include Modal -->
            @include('livewire.admin.author.author-modal')

        </div>
    </div>