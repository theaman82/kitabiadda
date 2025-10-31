<div>
    <div class="min-h-screen  py-8 px-4">
    <div class="max-w-6xl mx-auto">
        
      

        <!-- Main Card -->
        <div class="bg-white rounded border border-gray-100 overflow-hidden">
            
            <!-- Profile Header with Gradient -->
            <div class="bg-blue-500 px-8 py-6 text-white">
                <div class="flex flex-col lg:flex-row items-center gap-6">
                    <!-- Profile Photo -->
                    <div class="relative">
                        <img src="{{ $author->profile_photo ? asset('storage/' . $author->profile_photo) : 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=150&q=80' }}"
                            alt="{{ $author->name }}" 
                            class="w-28 h-28 rounded-full object-cover border-4 border-white/20 shadow-lg">
                        <!-- Status Indicator -->
                        <div class="absolute bottom-2 right-2 w-6 h-6 rounded-full border-2 border-white 
                            {{ $author->status === 'active' ? 'bg-green-500' : 'bg-red-500' }}">
                        </div>
                    </div>
                    
                    <!-- Name and Basic Info -->
                    <div class="flex-1 text-center lg:text-left">
                        <h2 class="text-3xl font-bold mb-2">{{ $author->name }}</h2>
                        <p class="text-blue-100 text-lg mb-3">{{ $author->education ?: 'Professional Author' }}</p>
                        
                        <!-- Quick Stats -->
                        <div class="flex flex-wrap justify-center lg:justify-start gap-6 text-sm">
                            @if($author->dob)
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-cake-candles text-blue-200"></i>
                                <span>{{ \Carbon\Carbon::parse($author->dob)->age }} years old</span>
                            </div>
                            @endif
                            @if($author->language)
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-language text-blue-200"></i>
                                <span>{{ $author->language }}</span>
                            </div>
                            @endif
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-circle text-blue-200"></i>
                                <span class="capitalize">{{ $author->status }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Section -->
            <div class="p-8">
                <!-- Biography Section -->
                <div class="mb-8">
                    <h3 class="text-xl font-semibold text-gray-900 mb-4 flex items-center gap-3">
                        <i class="fa-solid fa-book-open text-blue-600"></i>
                        Biography
                    </h3>
                    <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                        <p class="text-gray-700 leading-relaxed text-lg">{{ $author->bio }}</p>
                    </div>
                </div>

                <!-- Details Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <!-- Personal Information -->
                    <div class="space-y-4">
                        <h4 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                            <i class="fa-solid fa-user text-blue-600"></i>
                            Personal Information
                        </h4>
                        
                        <div class="space-y-3">
                            @if($author->dob)
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-gray-600 font-medium">Date of Birth</span>
                                <span class="text-gray-900 font-semibold">{{ \Carbon\Carbon::parse($author->dob)->format('M d, Y') }}</span>
                            </div>
                            @endif
                            
                            @if($author->language)
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-gray-600 font-medium">Language</span>
                                <span class="text-gray-900 font-semibold">{{ $author->language }}</span>
                            </div>
                            @endif
                            
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-gray-600 font-medium">Status</span>
                                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-sm font-semibold 
                                    {{ $author->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    <i class="fa-solid fa-circle text-[10px]"></i>
                                    {{ ucfirst($author->status) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Education & Genres -->
                    <div class="space-y-4">
                        <h4 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                            <i class="fa-solid fa-graduation-cap text-blue-600"></i>
                            Professional Details
                        </h4>
                        
                        <div class="space-y-3">
                            @if($author->education)
                            <div class="py-2 border-b border-gray-100">
                                <span class="text-gray-600 font-medium block mb-1">Education</span>
                                <span class="text-gray-900 font-semibold">{{ $author->education }}</span>
                            </div>
                            @endif
                            
                            <div class="py-2">
                                <span class="text-gray-600 font-medium block mb-3">Genres</span>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($author->genre as $genre)
                                        <span class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-full text-sm font-medium shadow-sm">
                                            <i class="fa-solid fa-bookmark text-xs"></i>
                                            {{ $genre }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 justify-end pt-6 border-t border-gray-200">
                    <a wire:navigate href="{{ route('authors.index') }}" 
                       class="inline-flex items-center justify-center gap-3 px-6 py-3 border border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-50 transition-all duration-200 shadow-sm">
                        <i class="fa-solid fa-arrow-left"></i>
                        Back to Authors
                    </a>
                    
                    <a wire:navigate href="{{ route('authors.edit', $author->id) }}"
                       class="inline-flex items-center justify-center gap-3 px-6 py-3 bg-gradient-to-r from-yellow-500 to-yellow-600 text-white font-semibold rounded-xl hover:shadow-lg transition-all duration-200 shadow-md">
                        <i class="fa-solid fa-pen-to-square"></i>
                        Edit Author
                    </a>
                    
                    <button type="button"
                            onclick="confirmDelete()"
                            class="inline-flex items-center justify-center gap-3 px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white font-semibold rounded-xl hover:shadow-lg transition-all duration-200 shadow-md">
                        <i class="fa-solid fa-trash"></i>
                        Delete Author
                    </button>
                </div>
            </div>
        </div>

        <!-- Additional Info Card -->
        <div class="mt-6 bg-white rounded border border-gray-100 p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
                <div class="p-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fa-solid fa-calendar-day text-blue-600 text-xl"></i>
                    </div>
                    <p class="text-gray-600 text-sm">Member Since</p>
                    <p class="text-gray-900 font-semibold">{{ $author->created_at->format('M Y') }}</p>
                </div>
                
                <div class="p-4">
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fa-solid fa-pen-nib text-green-600 text-xl"></i>
                    </div>
                    <p class="text-gray-600 text-sm">Genres Covered</p>
                    <p class="text-gray-900 font-semibold">{{ count($author->genre) }}</p>
                </div>
                
                <div class="p-4">
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="fa-solid fa-clock text-purple-600 text-xl"></i>
                    </div>
                    <p class="text-gray-600 text-sm">Last Updated</p>
                    <p class="text-gray-900 font-semibold">{{ $author->updated_at->diffForHumans() }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete() {
    if (confirm('Are you sure you want to delete this author? This action cannot be undone.')) {
        // Add your delete logic here
        // You can use Livewire or make an AJAX request
        console.log('Delete author: {{ $author->id }}');
    }
}
</script>

<style>
.gradient-border {
    background: linear-gradient(white, white) padding-box,
                linear-gradient(45deg, #3B82F6, #8B5CF6) border-box;
    border: 2px solid transparent;
}
</style>
</div>