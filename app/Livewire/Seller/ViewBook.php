<?php

namespace App\Livewire\Seller;

use App\Models\Book;
use Livewire\Attributes\Layout;
use Livewire\Component;

class ViewBook extends Component
{

    public $book;
    #[Layout('components.layouts.seller')]

    public function mount($slug){
         $this->book=Book::where('slug',$slug)->firstOrFail();
         
    }
    public function render()
    {
        return view('livewire.seller.view-book',[
            'book'=>$this->book,
              
        ]);
    }
}
