<?php

namespace App\Livewire\Admin\Books;

use App\Models\Book;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class BookList extends Component
{
    use WithPagination;

    #[Layout('components.layouts.seller')]
    public function render()
    {
        $books = Book::with(['primaryImage', 'publisher', 'category']) // Eager load here
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.admin.books.book-list', [
            'books' => $books,
            // dd($books)
        ]);
    }
}
