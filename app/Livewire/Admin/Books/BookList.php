<?php

namespace App\Livewire\Admin\Books;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;

class BookList extends Component
{
    use WithPagination;

    #[Url(as: 'q')]    public $search      = '';
    #[Url(as: 'cat')]  public $category_id = '';
    #[Url(as: 'status')] public $status   = '';   // in-stock | out-of-stock | ''
    #[Url(as: 'per')]  public $perPage    = 10;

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
        $query = Book::query()
            ->with(['primaryImage', 'author', 'category', 'publisher'])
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

    // Reset pagination on any filter change
    public function updated($property)
    {
        if (in_array($property, ['search', 'category_id', 'status', 'perPage'])) {
            $this->resetPage();
        }
    }

    public function clearFilters()
    {
        $this->reset(['search', 'category_id', 'status', 'perPage']);
        $this->resetPage();
    }

    // public function delete($id)
    // {
    //     $book = Book::findOrFail($id);

    //     // Delete primary image file
    //     if ($book->primaryImage && file_exists(public_path($book->primaryImage->image_path))) {
    //         unlink(public_path($book->primaryImage->image_path));
    //     }

    //     $book->delete();

    //     $this->dispatch('toast', [
    //         'message' => 'Book deleted successfully!',
    //         'type'    => 'success'
    //     ]);
    // }
}