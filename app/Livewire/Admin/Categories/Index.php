<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    #[Layout('components.layouts.admin')]

    public $search = '';

    public function toggleStatus($id)
    {
        $category = Category::findOrFail($id);
        $category->update(['status' => !$category->status]);
        $this->dispatch('alert', [
            'type' => 'success',
            'message' => 'Status updated successfully.'
        ]);
    }

    public function delete($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        $this->dispatch('notify-error', message: 'Category deleted successfully.');

       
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