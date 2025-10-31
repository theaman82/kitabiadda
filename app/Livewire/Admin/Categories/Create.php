<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Create extends Component
{
    #[Layout('components.layouts.admin')]
    
    public $categoryId = null;
    
    #[Validate('required|min:3')]
    public $name;
    
    #[Validate('nullable')]
    public $description;

    #[Validate('nullable|exists:categories,id')]
    public $parent_id;

    #[Validate('boolean')]
    public $status = true;

    public $showModal = false;

    #[On('toggleModal')]
    public function toggleModal($id = null)
    {
        $this->categoryId = $id;
        $this->showModal = !$this->showModal;
        
        if ($this->categoryId) {
            $this->loadCategory($this->categoryId);
        } else {
            $this->resetForm();
        }
    }
    

    protected function loadCategory($id)
    {
        $category = Category::find($id);
        if ($category) {
            $this->name = $category->name;
            $this->description = $category->description;
            $this->parent_id = $category->parent_id;
            $this->status = $category->status;
        }
    }
    protected function resetForm()
    {
        $this->reset(['name', 'description', 'parent_id', 'status', 'categoryId']);
    }

    public function save()
    {
        $rules = [
            'name' => 'required|min:3|unique:categories,name',
            'description' => 'nullable',
            'parent_id' => 'nullable|exists:categories,id',
            'status' => 'boolean'
        ];

        if ($this->categoryId) {
            $rules['name'] = 'required|min:3|unique:categories,name,' . $this->categoryId;
        }
        $this->validate($rules);
        $categoryData = [
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'description' => $this->description,
            'parent_id' => $this->parent_id,
            'status' => $this->status,
        ];

        if ($this->categoryId) {
            $category = Category::find($this->categoryId);
            $category->update($categoryData);
            $message = 'Category updated successfully.';
        } else {
            Category::create($categoryData);
            $message = 'Category created successfully.';
        }
        $this->dispatch('notify', message: $message);
        $this->dispatch('categorySaved'); // Dispatch event to refresh parent
        $this->showModal = false;
        $this->resetForm();
    }
    public function render()
    {
        $categories = Category::where('id', '!=', $this->categoryId)
            ->select('id', 'name')
            ->get();
            
        return view('livewire.admin.categories.create', compact('categories'));
    }
}