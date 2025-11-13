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
        $sellers = User::role('seller')->get();
       
        return view('livewire.admin.sell-book.manage-seller-book',compact('sellers')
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