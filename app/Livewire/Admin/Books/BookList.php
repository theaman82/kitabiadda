<?php

namespace App\Livewire\Admin\Books;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;

class BookList extends Component
{
    use WithPagination;

    #[Url(as: 'q')]   public $search = '';
    #[Url(as: 'cat')] public $category_id = '';
    #[Url(as: 'status')] public $status = '';
    #[Url(as: 'per')] public $perPage = 10;
    public $showDrafts = false; // already works

    #[Layout('components.layouts.seller')]
    public function render()
    {
        $query = Book::query()
            ->where('sold_by', Auth::id())
            ->with(['primaryImage', 'author', 'category', 'publisher'])
            ->when(!$this->showDrafts, fn($q) => $q->where('is_draft', false))
            ->when($this->search, function ($q) {
                $term = trim($this->search);
                $q->where(function ($sub) use ($term) {
                    $sub->where('title', 'ilike', "%{$term}%")
                        ->orWhere('isbn', 'ilike', "%{$term}%")
                        ->orWhereHas('author', fn($aq) => $aq->where('name', 'ilike', "%{$term}%"));
                });
            })
            ->when($this->category_id, fn($q) => $q->where('category_id', $this->category_id))
            ->when($this->status !== '', function ($q) {
                $q->where('quantity', $this->status === 'in-stock' ? '>' : '=', 0);
            })
            ->orderBy('id', 'desc');

        $books = $query->paginate($this->perPage);
        $categories = Category::orderBy('name')->get();

        return view('livewire.admin.books.book-list', compact('books', 'categories'));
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
        $book = Book::where('id', $id)->where('sold_by', Auth::id())->firstOrFail();

        if ($book->primaryImage && Storage::exists($book->primaryImage->image_path)) {
            Storage::delete($book->primaryImage->image_path);
        }

        $book->delete();
        session()->flash('success', 'Book deleted successfully!');
    }

    public function toggleDraft($bookId)
    {
        $book = Book::where('id', $bookId)
            ->where('sold_by', Auth::id())
            ->firstOrFail();

        $book->is_draft = !$book->is_draft;
        $book->save();

        session()->flash('success', 'Book draft status updated!');
    }
}