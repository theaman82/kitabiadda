<?php

namespace App\Livewire\Admin\SellBook;

use App\Models\Book;
use App\Models\User;
use App\Models\Category;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class ManageSellerBook extends Component
{
    use WithPagination;

    public $search = '';
    public $userFilter = '';
    public $categoryFilter = '';
    public $conditionFilter = '';
    public $statusFilter = '';

    public function render()
    {
        $totalbooks = Cache::remember('total_books_count', 60, fn () => Book::count());
        
        // Get unique sellers for filter dropdown
        $sellers = User::whereIn('id', function($query) {
            $query->select('sold_by')
                  ->from('books')
                  ->groupBy('sold_by');
        })->get();

        // Get categories for filter dropdown
        $categories = Category::all();
        $activeBooks = Cache::remember('active_books_count', 30, fn () => Book::where('status', 'active')->count());
        $inactiveBooks = Cache::remember('inactive_books_count', 30, fn () => Book::where('status', 'inactive')->count());

        // Build the query with all filters
        $books = Book::with('author', 'category', 'user')
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('title', 'like', '%' . $this->search . '%')
                      ->orWhere('isbn', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%')
                      ->orWhereHas('user', function($userQuery) {
                          $userQuery->where('name', 'like', '%' . $this->search . '%')
                                    ->orWhere('email', 'like', '%' . $this->search . '%');
                      });
                });
            })
            ->when($this->userFilter, function($query) {
                $query->where('sold_by', $this->userFilter);
            })
            ->when($this->categoryFilter, function($query) {
                $query->where('category_id', $this->categoryFilter);
            })
            ->when($this->conditionFilter, function($query) {
                $query->where('condition', $this->conditionFilter);
            })
            ->when($this->statusFilter, function($query) {
                $query->where('status', $this->statusFilter);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.sell-book.manage-seller-book', 
            compact('books', 'totalbooks', 'sellers', 'categories', 'activeBooks', 'inactiveBooks')
        );
    }

    // Deactivate/Activate book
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
        $this->reset(['search', 'userFilter', 'categoryFilter', 'conditionFilter', 'statusFilter']);
        $this->resetPage();
    }
}