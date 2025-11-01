<?php

namespace App\Livewire\Admin\Author;

use App\Models\Author;
use App\Models\Category;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
class Index extends Component
{
    use WithFileUploads;
    public $authors;
    public $search = '';
    public $statusFilter = '';
    protected $listeners = [
        'itemDeleted' => 'refreshData',
    ];
    public function confirmDelete($authorId)
    {
        $Author = Author::find($authorId);
        $this->dispatch('confirm', Author::class, $authorId, $Author->name);
    }
    public function refreshData()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->loadAuthors();
    }

    public function loadAuthors()
    {
        $query = Author::query();

        if ($this->search) {
            $query->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($this->search) . '%'])
                ->orWhereRaw('LOWER(bio) LIKE ?', ['%' . strtolower($this->search) . '%']);
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        $this->authors = $query->latest()->get();
    }

    public function updatedSearch()
    {
        $this->loadAuthors();
    }

    public function updatedStatusFilter()
    {
        $this->loadAuthors();
    }

    public function delete($id)
    {
        $author = Author::findOrFail($id);
        $author->delete();

        $this->loadAuthors();
        session()->flash('success', 'Author deleted successfully!');
    }
    public function toggleStatus($id)
    {
        $author = Author::findOrFail($id);

        // Toggle between 'active' and 'inactive' enum values
        $newStatus = $author->status === 'active' ? 'inactive' : 'active';
        $author->update(['status' => $newStatus]);

        $this->dispatch('notify', message: 'Status updated successfully.');
    }
    public function render()
    {
        return view('livewire.admin.author.index');
    }
}