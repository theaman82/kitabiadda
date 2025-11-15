<?php

namespace App\Livewire\Admin\Books;

use App\Models\Book;
use App\Models\User;
use App\Models\Category;
use App\Models\Author;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class ManageAllBooks extends Component
{
    use WithPagination;

    public $search = '';
    public $categoryFilter = '';
    public $authorFilter = '';
    public $conditionFilter = '';
    public $statusFilter = '';
    public $sellerFilter = '';
    public $priceRange = '';

    public function render()
    {
        // Total Books Count
        $totalbooks = Cache::remember('total_books_count', 60, fn () => Book::count());

        // Filters data
        $categories = Category::all();
        $authors = Author::all();

        // FIX: pull sellers from book_variants (NOT books)
        $sellers = User::whereIn('id', function ($query) {
            $query->select('sold_by')
                  ->from('book_variants')
                  ->groupBy('sold_by');
        })->get();

        // Main books query with full optimization
        $books = Book::query()
            ->with(['authors', 'category', 'user', 'variants'])
            ->leftJoin('book_variants', 'books.id', '=', 'book_variants.book_id')
            ->select('books.*')

            // SEARCH FILTER
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('books.title', 'like', '%' . $this->search . '%')
                      ->orWhere('books.isbn', 'like', '%' . $this->search . '%')
                      ->orWhere('books.description', 'like', '%' . $this->search . '%')
                      ->orWhereHas('user', function ($u) {
                          $u->where('name', 'like', '%' . $this->search . '%')
                            ->orWhere('email', 'like', '%' . $this->search . '%');
                      })
                      ->orWhereHas('authors', function ($a) {
                          $a->where('name', 'like', '%' . $this->search . '%');
                      })
                      ->orWhereHas('category', function ($c) {
                          $c->where('name', 'like', '%' . $this->search . '%');
                      });
                });
            })

            // CATEGORY FILTER
            ->when($this->categoryFilter, fn($q) => 
                $q->where('books.category_id', $this->categoryFilter)
            )

            // AUTHOR FILTER (many-to-many)
            ->when($this->authorFilter, function ($q) {
                $q->whereHas('authors', fn($a) =>
                    $a->where('authors.id', $this->authorFilter)
                );
            })

            // CONDITION FILTER (book_variants)
            ->when($this->conditionFilter, fn($q) =>
                $q->where('book_variants.condition', $this->conditionFilter)
            )

            // STATUS FILTER (books table)
            ->when($this->statusFilter, fn($q) =>
                $q->where('books.status', $this->statusFilter)
            )

            // SELLER FILTER (book_variants)
            ->when($this->sellerFilter, fn($q) =>
                $q->where('book_variants.sold_by', $this->sellerFilter)
            )

            // PRICE RANGE FILTER (book_variants)
            ->when($this->priceRange, function ($q) {
                return match ($this->priceRange) {
                    '0-500' => $q->where('book_variants.price', '<=', 500),
                    '500-1000' => $q->whereBetween('book_variants.price', [500, 1000]),
                    '1000-2000' => $q->whereBetween('book_variants.price', [1000, 2000]),
                    '2000+' => $q->where('book_variants.price', '>=', 2000),
                    default => $q
                };
            })

            ->groupBy('books.id')
            ->orderBy('books.created_at', 'desc')
            ->paginate(12);

        return view('livewire.admin.books.manage-all-books', 
            compact('books', 'totalbooks', 'categories', 'authors', 'sellers')
        );
    }

    // Toggle book status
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

    // Delete book
    public function deleteBook($bookId)
    {
        try {
            $book = Book::findOrFail($bookId);

            if ($book->orderItems()->exists()) {
                $this->dispatch('notify', message: 'Cannot delete book. It has existing orders.', type: 'error');
                return;
            }

            $book->delete();
            $this->dispatch('notify', message: 'Book deleted successfully.');
        } catch (\Exception $e) {
            $this->dispatch('notify', message: 'Error deleting book: '.$e->getMessage(), type: 'error');
        }
    }

    // Reset all filters
    public function resetFilters()
    {
        $this->reset([
            'search', 'categoryFilter', 'authorFilter', 
            'conditionFilter', 'statusFilter', 'sellerFilter', 
            'priceRange'
        ]);
        $this->resetPage();
    }

    // Clear a single filter
    public function clearFilter($filterName)
    {
        $this->$filterName = '';
        $this->resetPage();
    }
}
