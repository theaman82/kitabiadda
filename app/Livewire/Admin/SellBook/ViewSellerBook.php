<?php

namespace App\Livewire\Admin\SellBook;

use App\Models\Book;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class ViewSellerBook extends Component
{
    public Book $book;

    public $sellerBooks;

    public $sellerBooksCount;

    public function mount($slug)
    {
        $this->book = Book::with(['user', 'category', 'author'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Get seller's book history (latest books first, excluding current book)
        $this->sellerBooks = Book::with(['category', 'author'])
            ->where('sold_by', $this->book->sold_by)
            ->where('id', '!=', $this->book->id) // Exclude current book
            ->orderBy('created_at', 'desc')
            ->limit(6) // Show latest 6 books
            ->get();

        // Get total books count for this seller
        $this->sellerBooksCount = Book::where('sold_by', $this->book->sold_by)->count();
    }

    public function toggleStatus($bookId)
    {
        try {
            $book = Book::findOrFail($bookId);
            $newStatus = $book->status === 'active' ? 'inactive' : 'active';
            $book->update(['status' => $newStatus]);

            $action = $newStatus === 'inactive' ? 'deactivated' : 'activated';
            $this->dispatch('notify', message: "Book {$action} successfully.");

        } catch (\Exception $e) {
            $this->dispatch('notify', message: 'Error updating book status: '.$e->getMessage(), type: 'error');
        }
    }

    public function render()
    {
        return view('livewire.admin.sell-book.view-seller-book');
    }
}
