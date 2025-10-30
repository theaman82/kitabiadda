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
        $totalbooks = Cache::remember('total_books_count', 60, fn () => Book::count());
        
        // Get data for filters
        $categories = Category::all();
        $authors = Author::all();
        $sellers = User::whereIn('id', function($query) {
            $query->select('sold_by')
                  ->from('books')
                  ->groupBy('sold_by');
        })->get();

        // Build the query with all filters
        $books = Book::with('author', 'category', 'user')
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('title', 'like', '%' . $this->search . '%')
                      ->orWhere('isbn', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%')
                      ->orWhere('publisher', 'like', '%' . $this->search . '%')
                      ->orWhereHas('user', function($userQuery) {
                          $userQuery->where('name', 'like', '%' . $this->search . '%')
                                    ->orWhere('email', 'like', '%' . $this->search . '%');
                      })
                      ->orWhereHas('author', function($authorQuery) {
                          $authorQuery->where('name', 'like', '%' . $this->search . '%');
                      })
                      ->orWhereHas('category', function($categoryQuery) {
                          $categoryQuery->where('name', 'like', '%' . $this->search . '%');
                      });
                });
            })
            ->when($this->categoryFilter, function($query) {
                $query->where('category_id', $this->categoryFilter);
            })
            ->when($this->authorFilter, function($query) {
                $query->where('author_id', $this->authorFilter);
            })
            ->when($this->conditionFilter, function($query) {
                $query->where('condition', $this->conditionFilter);
            })
            ->when($this->statusFilter, function($query) {
                $query->where('status', $this->statusFilter);
            })
            ->when($this->sellerFilter, function($query) {
                $query->where('sold_by', $this->sellerFilter);
            })
            ->when($this->priceRange, function($query) {
                match($this->priceRange) {
                    '0-500' => $query->where('price', '<=', 500),
                    '500-1000' => $query->whereBetween('price', [500, 1000]),
                    '1000-2000' => $query->whereBetween('price', [1000, 2000]),
                    '2000+' => $query->where('price', '>=', 2000),
                    default => $query
                };
            })
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('livewire.admin.books.manage-all-books', 
            compact('books', 'totalbooks', 'categories', 'authors', 'sellers')
        );
    }

    // Toggle book status (active/inactive)
    public function toggleStatus($bookId)
    {
        try {
            $book = Book::findOrFail($bookId);
            $newStatus = $book->status === 'active' ? 'inactive' : 'active';
            $book->update(['status' => $newStatus]);
            
            $action = $newStatus === 'inactive' ? 'deactivated' : 'activated';
            $this->dispatch('notify', message: "Book {$action} successfully.");
            
        } catch (\Exception $e) {
            $this->dispatch('notify', message: 'Error updating book status: ' . $e->getMessage(), type: 'error');
        }
    }

    // Delete book
    public function deleteBook($bookId)
    {
        try {
            $book = Book::findOrFail($bookId);
            
            // Check if book has orders before deletion
            if ($book->orderItems()->exists()) {
                $this->dispatch('notify', message: 'Cannot delete book. It has existing orders. Please deactivate it instead.', type: 'error');
                return;
            }
            
            $book->delete();
            $this->dispatch('notify', message: 'Book deleted successfully.');
            
        } catch (\Exception $e) {
            $this->dispatch('notify', message: 'Error deleting book: ' . $e->getMessage(), type: 'error');
        }
    }

    // Reset all filters
    public function resetFilters()
    {
        $this->reset(['search', 'categoryFilter', 'authorFilter', 'conditionFilter', 'statusFilter', 'sellerFilter', 'priceRange']);
        $this->resetPage();
    }

    // Clear individual filter
    public function clearFilter($filterName)
    {
        $this->$filterName = '';
        $this->resetPage();
    }
}