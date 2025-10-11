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
    #[Validate('required|min:3|unique:categories,name')]
    public $name;
    #[Validate('nullable')]
    public $description;

    #[Validate('nullable|exists:categories,id')]
    public $parent_id;

    #[Validate('boolean')]
    public $status = true;

    public $showModal = false;



    #[On('toggleModal')]
    public function toggleModal()
    {
        $this->showModal = !$this->showModal;
        if (!$this->showModal) {
            $this->reset(['name', 'description', 'status', 'parent_id']);
        }
    }


    public function save()
    {
        $this->validate();

        Category::create([
            'name' => $this->name,
            'slug' => Str::slug($this->name),
            'description' => $this->description,
            'parent_id' => $this->parent_id,
        ]);

        session()->flash('success', 'Category created successfully.');
        $this->showModal = false; // Close modal after saving

        return redirect()->route('categories.index');
    }

    public function render()
    {
        $categories = Category::all(); // For parent category dropdown
        return view('livewire.admin.categories.create', compact('categories'));
    }
}