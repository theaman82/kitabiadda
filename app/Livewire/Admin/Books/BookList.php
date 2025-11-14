<?php

namespace App\Livewire\Admin\Books;

use Livewire\Component;

class BookList extends Component
{
    public function render()
    {
        return view('livewire.admin.books.book-list');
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