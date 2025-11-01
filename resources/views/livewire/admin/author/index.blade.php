<div class="min-h-screen bg-gray-50 py-8 px-4">
    <div class="max-w-7xl mx-auto">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div>
                    <h1 class="text-3xl font-medium text-gray-900">Authors Management</h1>
                </div>
                <div class="flex items-center space-x-2">
                    <!-- Search -->
                    <div class="flex-1">
                        <div class="relative">
                            <i
                                class="fa-solid fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <input type="text" wire:model.live="search" placeholder="Search authors by name or bio..."
                                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-colors duration-200">
                        </div>
                    </div>

                    <!-- Status Filter -->
                    <div class="sm:w-48">
                        <select wire:model.live="statusFilter"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-colors duration-200">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <a wire:navigate href="{{ route('authors.add') }}"
                        class="inline-flex items-center justify-center gap-3 bg-primary hover:bg-secondary text-white font-semibold px-3 py-2 rounded-lg transition-all duration-200">
                        <i class="fa-solid fa-user-plus text-sm"></i>
                        Add Author
                    </a>
                </div>
            </div>
        </div>

        <!-- Authors Table -->
        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                Author
                            </th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                Genres
                            </th>

                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                Education
                            </th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                Language
                            </th>
                            <th
                                class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                Status
                            </th>
                            <th
                                class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($authors as $author)
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <!-- Author Column -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <div class="flex-shrink-0 h-12 w-12">
                                            <div
                                                class="h-12 w-12 rounded-full bg-gray-100 border border-gray-200 flex items-center justify-center">
                                                <i class="fa-solid fa-user text-gray-400"></i>
                                            </div>
                                        </div>
                                        <div class="text-sm font-medium text-gray-900">{{ $author->name }}</div>

                                    </div>
                                </td>

                                <!-- Genres Column -->
                                <!-- Genres Column -->
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex flex-wrap gap-1 max-w-[200px]">
                                        @php
                                            $genres = is_array($author->genre)
                                                ? $author->genre
                                                : json_decode($author->genre ?? '[]', true);
                                        @endphp

                                        @if (!empty($genres))
                                            @foreach (array_slice($genres, 0, 2) as $genre)
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 border border-blue-200">
                                                    {{ $genre }}
                                                </span>
                                            @endforeach
                                            @if (count($genres) > 2)
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600 border border-gray-200">
                                                    +{{ count($genres) - 2 }}
                                                </span>
                                            @endif
                                        @else
                                            <span class="text-gray-400 text-xs">No genres</span>
                                        @endif
                                    </div>
                                </td>
                                <!-- Education Column -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $author->education ?: '-' }}
                                </td>

                                <!-- Language Column -->
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $author->language ?: '-' }}
                                </td>

                                <!-- Status Column -->
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-3">
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" wire:click="toggleStatus({{ $author->id }})"
                                                class="sr-only peer" {{ $author->status === 'active' ? 'checked' : '' }}
                                                wire:loading.attr="disabled">
                                            <div
                                                class="w-11 h-6 bg-gray-300 rounded-full peer peer-focus:outline-none peer-checked:bg-green-500 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all transition-colors duration-300 peer-checked:after:translate-x-full">
                                            </div>
                                        </label>
                                        <span class="text-sm text-gray-600">
                                            {{ ucfirst($author->status) }}
                                        </span>
                                        <span wire:loading wire:target="toggleStatus({{ $author->id }})"
                                            class="text-gray-500">
                                            ...
                                        </span>
                                    </div>
                                </td>

                                <!-- Actions Column -->
                                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                    <div class="flex items-center justify-center space-x-3">
                                        <!-- View Button -->
                                        <a href="{{ route('authors.view', $author->id) }}"
                                            class="text-blue-600 hover:text-blue-900 transition-colors duration-200"
                                            title="View Author">
                                            <i class="fa-solid fa-eye text-sm"></i>
                                        </a>

                                        <!-- Edit Button -->
                                        <a href="{{ route('authors.edit', $author->id) }}"
                                            class="text-yellow-600 hover:text-yellow-900 transition-colors duration-200"
                                            title="Edit Author">
                                            <i class="fa-solid fa-pen-to-square text-sm"></i>
                                        </a>

                                        <!-- Delete Button -->
                                        <button wire:click="confirmDelete({{ $author->id }})"
                                            class="text-red-600 hover:text-red-800 transition-colors text-sm font-medium flex items-center gap-1">
                                            <i class="fas fa-trash text-xs"></i>
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center text-gray-400">
                                        <i class="fa-solid fa-users text-4xl mb-3"></i>
                                        <p class="text-lg font-medium text-gray-500">No authors found</p>
                                        <p class="text-sm mt-1">
                                            @if ($search || $statusFilter)
                                                Try adjusting your search or filters
                                            @else
                                                Get started by adding your first author
                                            @endif
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Flash Message -->
        @if (session()->has('success'))
            <div class="mt-4 bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex items-center">
                    <i class="fa-solid fa-circle-check text-green-500 mr-3"></i>
                    <span class="text-green-700 font-medium">{{ session('success') }}</span>
                </div>
            </div>
        @endif

    </div>
</div>