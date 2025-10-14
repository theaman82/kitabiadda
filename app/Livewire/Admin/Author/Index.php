<?php

namespace App\Livewire\Admin\Author;

use App\Models\Author;
use App\Models\Category;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class Index extends Component
{
    use WithPagination;

    public $categories = [];
    public $search = '';
    protected $paginationTheme = 'tailwind';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->categories = Category::orderBy('name')->get();
    }
    public function confirmDelete($id)
{
    // Dispatch event to show confirmation dialog
    $this->dispatch('confirm', id: $id);
}

#[On('delete')]
public function delete($id)
{
    $author = Author::findOrFail($id);
    $author->delete();
    session()->flash('message', 'Author deleted successfully!');
    $this->dispatch('authorDeleted');
}

    public function render()
    {
        $list = Author::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('bio', 'like', '%' . $this->search . '%')
                      ->orWhere('education', 'like', '%' . $this->search . '%')
                      ->orWhere('language', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('livewire.admin.author.index', [
            'list' => $list,
        ]);
    }
}
