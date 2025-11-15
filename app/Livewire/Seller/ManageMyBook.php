<?php

namespace App\Livewire\Seller;

use App\Models\Book;
use App\Models\Category;
use App\Models\BookVariant;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.seller')]
class ManageMyBook extends Component
{
    use WithPagination;

    #[Url(as: 'q')]   
    public $search = '';
    #[Url(as: 'cat')] 
    public $category_id = '';
    #[Url(as: 'status')] 
    public $status = '';
    #[Url(as: 'per')] 
    public $perPage = 10;
    public $showDrafts = false;

    public function render()
    {
        $query = Book::query()
            ->whereHas('variants', function($q) {
                $q->where('sold_by', Auth::id());
            })
            ->with(['primaryImage', 'authors', 'category', 'publisher', 'variants' => function($q) {
                $q->where('sold_by', Auth::id());
            }])
            ->when(!$this->showDrafts, function($q) {
                $q->whereHas('variants', function($vq) {
                    $vq->where('sold_by', Auth::id())
                       ->where('status', 'active');
                });
            })
            ->when($this->search, function ($q) {
                $term = trim($this->search);
                $q->where(function ($sub) use ($term) {
                    $sub->where('title', 'like', "%{$term}%")
                        ->orWhere('isbn', 'like', "%{$term}%")
                        ->orWhereHas('authors', fn($aq) => $aq->where('name', 'like', "%{$term}%"));
                });
            })
            ->when($this->category_id, fn($q) => $q->where('category_id', $this->category_id))
            ->when($this->status !== '', function ($q) {
                if ($this->status === 'in-stock') {
                    $q->whereHas('variants', function($vq) {
                        $vq->where('sold_by', Auth::id())
                           ->where('quantity', '>', 0);
                    });
                } else if ($this->status === 'out-of-stock') {
                    $q->whereHas('variants', function($vq) {
                        $vq->where('sold_by', Auth::id())
                           ->where('quantity', '=', 0);
                    });
                }
            })
            ->orderBy('created_at', 'desc');

        $books = $query->paginate($this->perPage);
        $categories = Category::orderBy('name')->get();

        return view('livewire.seller.manage-my-book', compact('books', 'categories'));
    }

    public function updated($property)
    {
        if (in_array($property, ['search', 'category_id', 'status', 'perPage', 'showDrafts'])) {
            $this->resetPage();
        }
    }

    public function clearFilters()
    {
        $this->reset(['search', 'category_id', 'status', 'perPage', 'showDrafts']);
        $this->resetPage();
    }

    public function delete($id)
    {
        // Find book by ID
        $book = Book::findOrFail($id);
        
        // Delete only the variants that belong to this seller
        $book->variants()->where('sold_by', Auth::id())->delete();
        
        // Check if this is the only variant for this book
        $remainingVariants = $book->variants()->count();
        
        // If this was the only variant, delete the book and related data
        if ($remainingVariants === 0) {
            $book->images()->delete();
            $book->authors()->detach();
            $book->delete();
        }
        
        session()->flash('success', 'Book deleted successfully!');
    }

    public function toggleStatus($bookId)
    {
        // Toggle status on the variant, not the book
        $variant = BookVariant::where('book_id', $bookId)
            ->where('sold_by', Auth::id())
            ->firstOrFail();

        $variant->status = $variant->status === 'active' ? 'inactive' : 'active';
        $variant->save();

        session()->flash('success', 'Book status updated!');
    }

    public function getTotalStockProperty()
    {
        return BookVariant::where('sold_by', Auth::id())->sum('quantity');
    }

    // New method to get seller's variants count
    public function getTotalBooksProperty()
    {
        return BookVariant::where('sold_by', Auth::id())->count();
    }

    // New method to get out of stock count
    public function getOutOfStockProperty()
    {
        return BookVariant::where('sold_by', Auth::id())
            ->where('quantity', 0)
            ->count();
    }
}