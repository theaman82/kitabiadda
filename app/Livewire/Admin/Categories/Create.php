<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use Illuminate\Support\Str;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Create extends Component
{
    #[Validate('required|min:3')]
    public $name;

    #[Validate('nullable')]
    public $description;

    #[Validate('nullable|exists:categories,id')]
    public $parent_id;

    public function save()
    {
        $this->validate();

        Category::create([
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'description' => $this->description,
            'parent_id' => $this->parent_id,
        ]);

        return redirect()->route('categories.index')->with('success', 'Category created successfully');
    }

    public function render()
    {
        $categories = Category::all(); // For parent category dropdown
        return view('livewire.admin.categories.create', compact('categories'));
    }
}