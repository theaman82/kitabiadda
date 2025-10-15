<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class Update extends Component
{
    public $name;
    public $description;
    public $parent_id;
    public $status = true;
    public $showModal = false;
    public $category_id;

    public function mount()
    {
        $this->resetState();
    }

    #[On('editCategory')]
    public function Edittoggle($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $this->category_id = $category->id;
        $this->name = $category->name;
        $this->parent_id = $category->parent_id;
        $this->description = $category->description;
        $this->status = $category->status;
        $this->showModal = true;
    }

    protected function rules()
    {
        return [
            'name' => 'required|min:3|unique:categories,name,' . $this->category_id,
            'description' => 'nullable',
            'parent_id' => 'nullable|exists:categories,id',
            'status' => 'boolean',
        ];
    }

    public function edit()
    {
        $this->validate();

        $category = Category::findOrFail($this->category_id);
        $category->update([
            'name' => $this->name,
            'description' => $this->description,
            'parent_id' => $this->parent_id,
            'status' => $this->status,
        ]);

        session()->flash('success', 'Category updated successfully.');
        $this->resetState();
        $this->dispatch('refreshCategoryList');
        return redirect()->route('categories.index');   
    }

    #[On('toggleModal')]
    public function toggleModal()
    {
        $this->resetState();
    }

    private function resetState()
    {
        $this->showModal = false;
        $this->reset(['name', 'description', 'parent_id', 'status', 'category_id']);
    }

    public function render()
    {
        if (!$this->category_id) {
            $this->showModal = false;
        }
        $categories = Category::select('id','name')->get();
        return view('livewire.admin.categories.update', ['categories' => $categories]);
    }
}