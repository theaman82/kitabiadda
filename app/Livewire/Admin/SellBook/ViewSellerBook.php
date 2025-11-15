<?php

namespace App\Livewire\Admin\SellBook;

use App\Models\Book;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class ViewSellerBook extends Component
{
    public Book $book;

    public $seller;

    public $sellerBooksCount;

    public function mount($id)
    {
       $this->seller = $id;
    }

    public function render()
    {
        return view('livewire.admin.sell-book.view-seller-book');
    }
}
