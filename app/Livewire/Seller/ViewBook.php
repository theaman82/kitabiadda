<?php

namespace App\Livewire\Seller;

use App\Models\Book;
use App\Models\publisher;
use Livewire\Attributes\Layout;
use Livewire\Component;

class ViewBook extends Component
{

    // public $publisher;
    public $book;
    #[Layout('components.layouts.seller')]

    public function mount($slug){
        $this->book = Book::with([
        'author',
        'publisher',
        'category.parent',
        'images',
        'primaryImage'
    ])->where('slug', $slug)->firstOrFail();
    }
    public function render()
    {
        // $publisher = publisher::firstOrCreate(['name' => $this->publisher_name]);
        return view('livewire.seller.view-book',[
            'book'=>$this->book,
              
        ]);
    }
}
