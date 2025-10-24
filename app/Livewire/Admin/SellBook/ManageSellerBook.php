<?php

namespace App\Livewire\Admin\SellBook;

use App\Models\Book;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]

class ManageSellerBook extends Component
{
    use WithPagination;

    public $search ='';
    public $userFilter = '';

    public function render()
    {
        $totalbooks = Cache::remember('total_books_count', 60, fn () => Book::count());
      $sellers = User::whereIn('id', function($query) {
        $query->select('sold_by')
              ->from('books')
              ->groupBy('sold_by');
    })->get();

        $books = Book::with('author', 'category', 'user')->when($this->search, function($query) {
            $query->where('title', 'like', '%' . $this->search . '%')
                  ->orWhereHas('user', function($q) {
                      $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                  })->when($this->userFilter, function($query) {
                $query->where('sold_by', $this->userFilter);
            });
        })
        ->paginate(10);

        return view('livewire.admin.sell-book.manage-seller-book', compact('books', 'totalbooks', 'sellers'));
    }
}
