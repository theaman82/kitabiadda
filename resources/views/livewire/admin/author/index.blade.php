{{-- resources/views/livewire/admin/author/index.blade.php --}}

<div class="min-h-screen bg-gray-50 py-6 px-4 sm:py-8 sm:px-6">
    <div class="max-w-7xl mx-auto">

        <!-- Success Message -->
        @if (session()->has('success'))
            <div
                class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4 text-green-700 flex items-center gap-2 text-sm sm:text-base">
                <i class="fa-solid fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- Header -->
        <div class="mb-6 sm:mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-2xl sm:text-3xl font-medium text-gray-900">Authors Management</h1>

            <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
                <!-- Search -->
                <input type="text" wire:model.live="search" placeholder="Search authors..."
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
        <div class="bg-white shadow-lg rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead class="bg-gray-100">
                        <tr class="text-left text-gray-700 text-xs sm:text-sm tracking-wide">
                            <th class="px-4 py-3 font-semibold">#</th>
                            <th class="px-4 py-3 font-semibold">Photo</th>
                            <th class="px-4 py-3 font-semibold">Name</th>
                            <th class="px-4 py-3 font-semibold hidden sm:table-cell">Language</th>
                            <th class="px-4 py-3 font-semibold hidden lg:table-cell">Genres</th>
                            <th class="px-4 py-3 font-semibold text-center">Status</th>
                            <th class="px-4 py-3 font-semibold text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($authors as $author)
                            <tr class="hover:bg-gray-50 transition-colors text-xs sm:text-sm border border-gray-100">

                                <!-- # -->
                                <td class="px-4 py-3 text-gray-700 ">
                                    {{ $loop->iteration }}
                                </td>

                                <!-- Photo -->
                                <td class="px-4 py-3">
                                    <img src="{{ $author->profile_photo ?? 'https://ui-avatars.com/api/?name=' . urlencode($author->name) }}"
                                        class="w-10 h-10 sm:w-12 sm:h-12 rounded-full object-cover shadow-sm">
                                </td>

                                <!-- Name -->
                                <td class="px-4 py-3 font-medium text-gray-900 truncate max-w-[130px] sm:max-w-none">
                                    {{ $author->name }}
                                </td>

                                <!-- Language -->
                                <td class="px-4 py-3 text-gray-700 hidden sm:table-cell">
                                    {{ $author->language ?? '-' }}
                                </td>

                                <!-- Genres -->
                                <td class="px-4 py-3 text-gray-700 hidden lg:table-cell">
                                    @php
                                        $genres = is_array($author->genre) ? $author->genre : json_decode($author->genre, true);
                                    @endphp
                                    <span class="truncate block max-w-52">
                                        {{ $genres ? implode(', ', $genres) : '-' }}
                                    </span>
                                </td>

                                <!-- Status -->
                                <td class="px-4 py-3 text-center">
                                    <button wire:click="toggleStatus({{ $author->id }})"
                                        class="inline-flex items-center gap-2 focus:outline-none">

                                        <div class="relative w-11 h-5 rounded-full duration-300
                                             {{ $author->status === 'active' ? 'bg-green-500' : 'bg-gray-300' }}">

                                            <div class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full duration-300
                                                 {{ $author->status === 'active' ? 'translate-x-6' : '' }}">
                                            </div>
                                        </div>

                                    </button>
                                </td>

                                <!-- Action -->
                                <td class="px-4 py-3">
                                    <div class="flex justify-center items-center gap-3">

                                        <button wire:click="viewAuthor({{ $author->id }})"
                                            class="w-8 h-8 rounded-full bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-800 shadow-sm flex items-center justify-center transition"
                                            title="View">
                                            <i class="fa-solid fa-eye text-xs"></i>
                                        </button>

                                        <button wire:click="confirmDelete({{ $author->id }})"
                                            class="w-8 h-8 rounded-full bg-red-50 text-red-600 hover:bg-red-100 hover:text-red-800 shadow-sm flex items-center justify-center transition"
                                            title="Delete">
                                            <i class="fa-solid fa-trash text-xs"></i>
                                        </button>

                                    </div>
                                </td>
                            </tr>

                            <!-- Mobile-only bottom details -->
                            <tr class="sm:hidden bg-gray-50 text-xs">
                                <td colspan="7" class="px-4 py-2 text-gray-600">
                                    <div class="flex justify-between">
                                        <span>Lang: {{ $author->language ?? '-' }}</span>
                                        <span class="truncate max-w-40">
                                            {{ $genres ? implode(', ', $genres) : '-' }}
                                        </span>
                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-gray-500">
                                    <i class="fa-solid fa-inbox text-3xl mb-3 text-gray-400"></i>
                                    <div>No authors found.</div>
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