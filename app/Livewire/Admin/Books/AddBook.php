<?php

namespace App\Livewire\Admin\Books;

use App\Models\Book;
use Livewire\Component;

class AddBook extends Component
{

    public $title ;
    public $slug ;
    public $category_id ;
    public $subcategory_id ;
    public $author_id ;
    public $edition ;
    public $publisher ;
    public $language ;
    public $total_pages ;
    public $isbn ;
    public $description ;
    public $mrp ;
    public $price ;
    public $condition ;
    public $quantity ;
    public $sku ;

    protected $rules = [
        'title' => 'required|string|max:255',
        'slug' => 'required|string|max:255|unique:books,slug',
        'category_id' => 'required|exists:categories,id',
        'subcategory_id' => 'required|exists:subcategories,id',
        'author_id' => 'required|exists:authors,id',
        'edition' => 'nullable|string|max:255',
        'publisher' => 'nullable|string|max:255',
        'language' => 'nullable|string|max:255',
        'total_pages' => 'nullable|integer|min:1',
        'isbn' => 'nullable|string|max:13|unique:books,isbn',
        'description' => 'nullable|string',
        'mrp' => 'nullable|numeric|min:0',
        'price' => 'required|numeric|min:0',
        'condition' => 'nullable|in:new,old',
        'quantity' => 'required|integer|min:0',
        'sku' => 'nullable|string|max:255|unique:books,sku',
    ];

    public function submit()
    {
        $this->validate();

        // Create the book
        Book::create([
            'title' => $this->title,
            'slug' => $this->slug,
            'category_id' => $this->category_id,
            'subcategory_id' => $this->subcategory_id,
            'author_id' => $this->author_id,
            'edition' => $this->edition,
            'publisher' => $this->publisher,
            'language' => $this->language,
            'total_pages' => $this->total_pages,
            'isbn' => $this->isbn,
            'description' => $this->description,
            'mrp' => $this->mrp,
            'price' => $this->price,
            'condition' => $this->condition,
            'quantity' => $this->quantity,
            'sku' => $this->sku,
        ]);

        // Reset form fields
        $this->reset();

        // Optionally, you can add a success message or redirect
        session()->flash('message', 'Book added successfully!');
    }



    public function render()
    {
        return view('livewire.admin.books.add-book');
    }
}
