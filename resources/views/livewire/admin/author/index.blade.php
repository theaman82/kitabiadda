<div class="min-h-screen bg-gray-50 py-10 px-6">
    <!-- Header -->
    <div
        class="max-w-7xl mx-auto mb-8 px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <!-- Title & Description -->
        <div class="text-center sm:text-left">
            <h1 class="text-3xl font-bold text-gray-800">Authors</h1>
            <p class="text-gray-500 mt-1">List of all registered authors with quick actions.</p>
        </div>

        <!-- Search Input -->
        <div class="flex-1 sm:max-w-xs relative">
            <input type="search" placeholder="Search authors..." wire:model.live="search"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

        </div>

        <!-- Add Author Button -->
        <a href="{{ route('authors.create') }}"
            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg shadow transition-all duration-200">
            <i class="fa-solid fa-user-plus"></i>
            Add New Author
        </a>
    </div>


    <!-- Authors Table -->
    <div class="max-w-7xl mx-auto bg-white shadow-md rounded-xl border border-gray-200 overflow-hidden">
        <div class="min-h-screen bg-gray-50 py-10 px-6">
            {{-- <div class="max-w-7xl mx-auto mb-6 flex flex-col sm:flex-row items-center justify-between">
                <h1 class="text-3xl font-bold text-gray-800">Authors</h1>
                <a href="#"
                    class="mt-4 sm:mt-0 inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg shadow transition-all duration-200">
                    <i class="fa-solid fa-user-plus"></i> Add New Author
                </a>
            </div> --}}

            <div class="overflow-x-auto bg-white shadow-md rounded-lg border border-gray-200">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100 text-gray-700 text-sm font-semibold uppercase">
                        <tr>
                            <th class="px-6 py-3 text-left">Author</th>
                            <th class="px-6 py-3 text-left">Genres</th>
                            <th class="px-6 py-3 text-left">DOB</th>
                            <th class="px-6 py-3 text-left">Education</th>
                            <th class="px-6 py-3 text-left">Language</th>
                            <th class="px-6 py-3 text-center">Status</th>
                            <th class="px-6 py-3 text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 text-gray-700 text-sm">
                        @foreach ($list as $author)
                            <tr class="hover:bg-gray-50 transition">
                                <!-- Author -->
                                <td class="px-6 py-4 flex items-center gap-4">
                                    <img src="{{ $author->profile_photo ? asset('storage/' . $author->profile_photo) : 'https://via.placeholder.com/50' }}"
                                        alt="{{ $author->name }}"
                                        class="w-12 h-12 rounded-full object-cover border border-gray-200">
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $author->name }}</p>
                                        <p class="text-gray-500 text-xs">{{ Str::limit($author->bio, 30) }}</p>
                                    </div>
                                </td>

                                <!-- Genres -->
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap items-center gap-1">
                                        @if($author->genre)
                                            @php
                                                $genres = json_decode($author->genre, true);
                                            @endphp

                                            @if(count($genres) > 0)
                                                <div class="flex items-center gap-1">
                                                    <span class="px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded-full">
                                                        {{ $genres[0] }}
                                                    </span>

                                                    @if(count($genres) > 1)
                                                        <span class="px-2 py-1 text-xs bg-gray-200 text-gray-700 rounded-full">
                                                            +{{ count($genres) - 1 }}
                                                        </span>
                                                    @endif
                                                </div>
                                            @endif

                                        @endif
                                    </div>
                                </td>


                                <!-- DOB -->
                                <td class="px-6 py-4 text-sm">
                                    {{ $author->dob ? \Carbon\Carbon::parse($author->dob)->format('d M, Y') : '-' }}
                                </td>

                                <!-- Education -->
                                <td class="px-6 py-4 text-sm">{{ $author->education ?? '-' }}</td>

                                <!-- Language -->
                                <td class="px-6 py-4 text-sm">{{ $author->language ?? '-' }}</td>

                                <!-- Status -->
                                <td class="px-6 py-4 text-center">
                                    @if($author->status === 'active')
                                        <span
                                            class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">Active</span>
                                    @else
                                        <span
                                            class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">Inactive</span>
                                    @endif
                                </td>

                                <!-- Actions -->
                                <td class="px-6 py-4 text-center space-x-2">
                                    <!-- View -->
                                    <a wire:navigate href="{{ route('authors.view', $author->id) }}"
                                        class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 text-sm font-medium">
                                        <i class="fa-solid fa-eye"></i> View
                                    </a>

                                    <!-- Edit -->
                                    <a wire:navigate href="{{ route('authors.edit', $author->id) }}"
                                        class="inline-flex items-center gap-1 text-yellow-600 hover:text-yellow-800 text-sm font-medium">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </a>

                                    <!-- Delete -->
                                    <button wire:click="confirmDelete({{ $author->id }})"
                                        class="inline-flex items-center gap-1 text-red-600 hover:text-red-800 text-sm font-medium">
                                        <i class="fa-solid fa-trash"></i> Delete
                                    </button>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
    <div class="max-w-7xl mx-auto mt-8">
        {{ $list->links() }}
    </div>
    {{-- <!-- Pagination -->
    <div class="max-w-7xl mx-auto mt-8 flex justify-between items-center">
        <p class="text-sm text-gray-500">Showing 1 to 2 of 10 authors</p>
        <nav class="flex items-center space-x-2">
            <button class="px-3 py-1 bg-gray-200 rounded-md text-gray-600 hover:bg-gray-300">Prev</button>
            <button class="px-3 py-1 bg-blue-600 text-white rounded-md">1</button>
            <button class="px-3 py-1 bg-gray-200 rounded-md text-gray-600 hover:bg-gray-300">2</button>
            <button class="px-3 py-1 bg-gray-200 rounded-md text-gray-600 hover:bg-gray-300">Next</button>
        </nav>
    </div> --}}
</div>

@script
<script>
    Livewire.on('confirm', (id) => {
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                // Dispatch delete event with scalar id
                Livewire.dispatch('delete', id);
            }
        });
    });

    Livewire.on('authorDeleted', () => {
        Swal.fire({
            title: "Deleted!",
            text: "Your author has been deleted.",
            icon: "success",
            timer: 1500,
            showConfirmButton: false
        });
    });

    Livewire.on('deleteFailed', () => {
        Swal.fire({
            title: "Error!",
            text: "Failed to delete the author.",
            icon: "error",
            timer: 1500,
            showConfirmButton: false
        });
    });
</script>
@endscript