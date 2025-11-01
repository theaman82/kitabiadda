<?php

namespace App\Livewire\Admin\Books;

use App\Models\Book;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class BookList extends Component
{
    use WithPagination;

    #[Layout('components.layouts.seller')]


    public function delete($slug)
    {

        $book = Book::where('slug', $slug)->firstOrFail();


        if ($book->primaryImage) {
            Storage::delete($book->primaryImage->path);
        }
        $book->delete();


        session()->flash('success', 'Book deleted successfully!');
        return redirect()->route('seller.books.list');
    }
    public function render()
    {
        $books = Book::with(['primaryImage', 'publisher', 'category'])
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.admin.books.book-list', [
            'books' => $books,

        ]);
    }
}
