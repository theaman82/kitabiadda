<?php

namespace App\Livewire\Admin\SellBook;

use App\Models\Book;
use Livewire\Attributes\Layout;
use Livewire\Component;
#[Layout('components.layouts.admin')]

class ViewSellerBook extends Component
{
    public Book $book;
    
    public function mount($slug)
    {
        $this->book = Book::with(['user', 'category', 'author'])->where('slug', $slug)->firstOrFail();
    }
    public function render()
    {
        return view('livewire.admin.sell-book.view-seller-book');
    }
}
