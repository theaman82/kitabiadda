<?php

namespace App\Livewire\Admin\SellBook;

use App\Models\Book;
use App\Models\Category;
use App\Models\Author;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;

#[Layout('components.layouts.admin')]
class EditSellerBook extends Component
{
    use WithFileUploads;

    public $book;
    
    // Form fields
    public $title;
    public $slug;
    public $category_id;
    public $author_id;
    public $sold_by;
    public $edition;
    public $publisher;
    public $language;
    public $total_pages;
    public $isbn;
    public $description;
    public $mrp;
    public $price;
    public $condition;
    public $sku;
    public $quantity;
    public $height;
    public $width;
    public $weight;
    
    // Additional properties
    public $categories;
    public $authors;
    public $sellers;

    public function mount($slug)
    {
        $this->book = Book::with(['category', 'author', 'user'])->where('slug', $slug)->firstOrFail();

        // Initialize form fields
        $this->fill($this->book->toArray());
        
        // Load dropdown data
        $this->categories = Category::all();
        $this->authors = Author::all();
        $this->sellers = User::whereHas('books')->get();
    }

    public function updatedTitle($value)
    {
        $this->slug = Str::slug($value);
    }

    public function updateBook()
    {
        $validated = $this->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:books,slug,' . $this->book->id,
            'category_id' => 'required|exists:categories,id',
            'author_id' => 'required|exists:authors,id',
            'sold_by' => 'required|exists:users,id',
            'edition' => 'nullable|string|max:100',
            'publisher' => 'nullable|string|max:255',
            'language' => 'nullable|string|max:50',
            'total_pages' => 'nullable|integer|min:1',
            'isbn' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:1000',
            'mrp' => 'nullable|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'condition' => 'required|in:new,old',
            'sku' => 'nullable|string|max:100',
            'quantity' => 'required|integer|min:0',
            'height' => 'nullable|numeric|min:0',
            'width' => 'nullable|numeric|min:0',
            'weight' => 'nullable|numeric|min:0',
        ]);
        
        $this->book->update($validated);
        $this->dispatch('notify', message: 'Book updated successfully.');
    }

    // Fixed delete method

    public function render()
    {
        return view('livewire.admin.sell-book.edit-seller-book');
    }
}