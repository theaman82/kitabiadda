<?php

namespace App\Livewire\Seller;

use App\Models\Book;
use App\Models\Author;
use App\Models\Category;
use App\Models\Publisher;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.seller')]
class Edit extends Component
{
    use WithFileUploads;

    public $book; 
    public $slug;

    public $title, $author_id, $isbn, $publisher_id;
    public $mrp, $price, $quantity, $category_id, $language, $condition;
    public $description, $cover_image;

    public $authors = [];
    public $categories = [];
    public $publishers = [];

   
    public function mount($slug)
    {
        $this->slug = $slug;

        
        $this->authors = Author::all();
        $this->categories = Category::all();
        $this->publishers = Publisher::all();

     
        $this->book = Book::where('slug', $slug)->firstOrFail();


        $this->title = $this->book->title;
        $this->author_id = $this->book->author_id;
        $this->isbn = $this->book->isbn;
        $this->publisher_id = $this->book->publisher_id;
        $this->mrp = $this->book->mrp;
        $this->price = $this->book->price;
        $this->quantity = $this->book->quantity;
        $this->category_id = $this->book->category_id;
        $this->language = $this->book->language;
        $this->condition = $this->book->condition;
        $this->description = $this->book->description;
    }
    public function updateBook()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'author_id' => 'required|exists:authors,id',
            'isbn' => 'nullable|string|max:100',
            'publisher_id' => 'nullable|exists:publishers,id',
            'mrp' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'language' => 'nullable|string|max:50',
            'condition' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048', 
        ]);

 
        $this->book->update([
            'title' => $this->title,
            'author_id' => $this->author_id,
            'isbn' => $this->isbn,
            'publisher_id' => $this->publisher_id,
            'mrp' => $this->mrp,
            'price' => $this->price,
            'quantity' => $this->quantity,
            'category_id' => $this->category_id,
            'language' => $this->language,
            'condition' => $this->condition,
            'description' => $this->description,
        ]);

    
        if ($this->cover_image) {
            $path = $this->cover_image->store('books', 'public');
            $this->book->update(['image' => $path]);
        }

        session()->flash('success', 'Book updated successfully!');
        return redirect()->route('seller.books.list');
    }

    public function render()
    {
        return view('livewire.seller.edit');
    }
}
