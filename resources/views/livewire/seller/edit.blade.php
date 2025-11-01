<div class="min-h-screen bg-[#E7F2EF] py-8 px-4">
    <div class="max-w-6xl mx-auto">
        <!-- Header Section -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-[#19183B]">Edit Book</h1>
                <p class="text-[#708993] text-sm mt-1">Update the information of your existing book</p>
            </div>

            <div class="flex gap-3">
                <a wire:navigate href="{{ route('seller.books.list') }}"
                    class="px-4 py-2.5 bg-[#708993] text-white rounded-lg hover:bg-[#5a727a] transition-all duration-300 font-medium">
                    Back to Books
                </a>
            </div>
        </div>

        <!-- Edit Book Form Card -->
        <div class="bg-white rounded-xl border border-[#A1C2BD] p-8">
            <form wire:submit.prevent="updateBook" class="space-y-8">
                <!-- Basic Information -->
                <div>
                    <h2 class="text-lg font-bold text-[#19183B] mb-4">Basic Information</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-[#708993] mb-1">Title</label>
                            <input type="text" wire:model="title"
                                class="w-full px-4 py-2 border border-[#A1C2BD] rounded-lg focus:ring-2 focus:ring-[#19183B] focus:outline-none"
                                placeholder="Enter book title">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#708993] mb-1">Author</label>
                            <select wire:model="author_id"
                                class="w-full px-4 py-2 border border-[#A1C2BD] rounded-lg focus:ring-2 focus:ring-[#19183B] focus:outline-none">
                                <option value="">Select Author</option>
                                @foreach ($authors as $author)
                                    <option value="{{ $author->id }}">{{ $author->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#708993] mb-1">ISBN</label>
                            <input type="text" wire:model="isbn"
                                class="w-full px-4 py-2 border border-[#A1C2BD] rounded-lg focus:ring-2 focus:ring-[#19183B] focus:outline-none"
                                placeholder="Enter ISBN number">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#708993] mb-1">Publisher</label>
                            <select wire:model="publisher_id"
                                class="w-full px-4 py-2 border border-[#A1C2BD] rounded-lg focus:ring-2 focus:ring-[#19183B] focus:outline-none">
                                <option value="">Select Publisher</option>
                                @foreach ($publishers as $publisher)
                                    <option value="{{ $publisher->id }}">{{ $publisher->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Pricing & Stock -->
                <div>
                    <h2 class="text-lg font-bold text-[#19183B] mb-4">Pricing & Stock</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-[#708993] mb-1">MRP</label>
                            <input type="number" wire:model="mrp"
                                class="w-full px-4 py-2 border border-[#A1C2BD] rounded-lg focus:ring-2 focus:ring-[#19183B] focus:outline-none"
                                placeholder="Enter MRP">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#708993] mb-1">Selling Price</label>
                            <input type="number" wire:model="price"
                                class="w-full px-4 py-2 border border-[#A1C2BD] rounded-lg focus:ring-2 focus:ring-[#19183B] focus:outline-none"
                                placeholder="Enter price">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-[#708993] mb-1">Stock Quantity</label>
                            <input type="number" wire:model="quantity"
                                class="w-full px-4 py-2 border border-[#A1C2BD] rounded-lg focus:ring-2 focus:ring-[#19183B] focus:outline-none"
                                placeholder="Enter stock quantity">
                        </div>
                    </div>
                </div>

                <!-- Categorization -->
                <div>
                    <h2 class="text-lg font-bold text-[#19183B] mb-4">Categorization</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-[#708993] mb-1">Category</label>
                            <select wire:model="category_id"
                                class="w-full px-4 py-2 border border-[#A1C2BD] rounded-lg focus:ring-2 focus:ring-[#19183B] focus:outline-none">
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#708993] mb-1">Language</label>
                            <input type="text" wire:model="language"
                                class="w-full px-4 py-2 border border-[#A1C2BD] rounded-lg focus:ring-2 focus:ring-[#19183B] focus:outline-none"
                                placeholder="e.g., English, Hindi">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-[#708993] mb-1">Condition</label>
                            <select wire:model="condition"
                                class="w-full px-4 py-2 border border-[#A1C2BD] rounded-lg focus:ring-2 focus:ring-[#19183B] focus:outline-none">
                                <option value="New">New</option>
                                <option value="Used">Used</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <h2 class="text-lg font-bold text-[#19183B] mb-4">Book Description</h2>
                    <textarea wire:model="description" rows="5"
                        class="w-full px-4 py-3 border border-[#A1C2BD] rounded-lg focus:ring-2 focus:ring-[#19183B] focus:outline-none"
                        placeholder="Write detailed description about the book..."></textarea>
                </div>

                <!-- Upload Image -->
                <div>
                    <h2 class="text-lg font-bold text-[#19183B] mb-4">Book Cover Image</h2>
                    <input type="file" wire:model="cover_image"
                        class="block w-full text-sm text-[#708993] border border-[#A1C2BD] rounded-lg cursor-pointer bg-[#E7F2EF] focus:outline-none">
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end">
                    <button type="submit"
                        class="px-6 py-3 bg-[#19183B] text-white rounded-lg hover:bg-[#2a2852] transition-all duration-300 font-semibold">
                        Update Book
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
