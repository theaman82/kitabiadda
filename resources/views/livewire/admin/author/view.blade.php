<div class="min-h-screen bg-gray-50 py-10 px-4">
    <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-2xl border border-gray-200 overflow-hidden">

        <!-- Header -->
        <div class="bg-blue-600 text-white px-6 py-5 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold">Author Details</h2>
                <p class="text-blue-100 text-sm mt-1">View full details of this author</p>
            </div>
            <a href="{{ route('authors.index') }}"
                class="inline-flex items-center gap-2 bg-white text-blue-600 font-semibold px-4 py-2 rounded-lg shadow hover:bg-blue-50 transition-all duration-200">
                <i class="fa-solid fa-arrow-left"></i>
                Back to List
            </a>
        </div>

        <!-- Author Body -->
        <div class="p-8 space-y-6">

            <!-- Profile -->
            <div class="flex flex-col sm:flex-row items-center gap-6">
                <img src="{{ $author->profile_photo ? asset('storage/' . $author->profile_photo) : 'https://via.placeholder.com/150' }}"
                    alt="{{ $author->name }}" class="w-32 h-32 rounded-full object-cover border border-gray-200">
                <div class="text-center sm:text-left">
                    <h3 class="text-2xl font-bold text-gray-900">{{ $author->name }}</h3>
                    <p class="text-gray-500 mt-1">{{ $author->bio }}</p>
                </div>
            </div>

            <!-- Author Info Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <p class="text-gray-600 font-semibold">Date of Birth</p>
                    <p class="text-gray-800">{{ $author->dob }}</p>
                </div>
                <div>
                    <p class="text-gray-600 font-semibold">Education</p>
                    <p class="text-gray-800">{{ $author->education }}</p>
                </div>
                <div>
                    <p class="text-gray-600 font-semibold">Language</p>
                    <p class="text-gray-800">{{ $author->language }}</p>
                </div>
                <div>
                    <p class="text-gray-600 font-semibold">Status</p>
                    <span
                        class="inline-block px-3 py-1 text-xs font-semibold rounded-full 
                        {{ $author->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ ucfirst($author->status) }}
                    </span>
                </div>
            </div>

            <!-- Genres -->
            <div>
                <p class="text-gray-600 font-semibold mb-2">Genres</p>
                <div class="flex flex-wrap gap-2">
                    @foreach(json_decode($author->genre) as $genre)
                        <span class="px-3 py-1 text-sm font-medium rounded-full bg-blue-100 text-blue-700">
                            {{ $genre }}
                        </span>
                    @endforeach
                </div>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-3">
                <a href="{{ route('authors.edit', $author->id) }}"
                    class="inline-flex items-center gap-2 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold px-4 py-2 rounded-lg transition-all duration-200">
                    <i class="fa-solid fa-pen-to-square"></i>
                    Edit
                </a>
                <button type="button"
                    class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded-lg shadow transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-300"
                    onclick="confirm('Are you sure you want to delete this author?')">
                    <i class="fa-solid fa-trash"></i>
                    Delete
                </button>
            </div>

        </div>
    </div>
</div>