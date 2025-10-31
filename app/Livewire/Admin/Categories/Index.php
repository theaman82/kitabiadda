<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class Index extends Component
{
    use WithPagination;
    public $search = '';
    protected $listeners = [
        'itemDeleted' => 'refreshData',
        'categorySaved' => 'refreshData'
    ];
    public function confirmDelete($catId)
    {
        $Category = Category::find($catId);
        $this->dispatch('confirm', Category::class, $catId, $Category->name);
    }
    public function refreshData()
    {
        $this->resetPage();
    }
    public function toggleStatus($id)
    {
        $category = Category::findOrFail($id);
        $category->update(['status' => !$category->status]);
        $this->dispatch('alert', [
            'type' => 'success',
            'message' => 'Status updated successfully.'
        ]);
    }
    public function render()
    {
        $categories = Category::query()
            ->when($this->search, function ($query) {
                $query->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower(trim($this->search)) . '%']);
            })
            ->orderBy('id', 'DESC')
            ->paginate(10);

        return view('livewire.admin.categories.index', [
            'categories' => $categories,
        ]);
    }
}