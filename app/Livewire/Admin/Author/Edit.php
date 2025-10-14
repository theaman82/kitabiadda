<?php

namespace App\Livewire\Admin\Author;

use App\Models\Author;
use App\Models\Category;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
class Edit extends Component
{
    use WithFileUploads;

    public $author;
    public $showEditModal = true;

    // Form fields
    public $name;
    public $bio;
    public $dob;
    public $profile_photo;
    public $genre = [];
    public $education;
    public $language;
    public $status;
    public $categories;

    public function mount(Author $author)
    {
        $this->author = $author;
 
        $this->name = $author->name;
        $this->bio = $author->bio;
        $this->dob = $author->dob;
        $this->genre = json_decode($author->genre, true) ?? [];
        $this->education = $author->education;
        $this->language = $author->language;
        $this->status = $author->status;

        $this->categories = Category::orderBy('name')->get();
    }

    public function updateAuthor()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'bio' => 'required|string',
            'dob' => 'nullable|date',
            'profile_photo' => 'nullable|image|max:1024',
            'genre' => 'nullable|array',
            'education' => 'nullable|string|max:255',
            'language' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive'
        ]);

        if ($this->profile_photo) {
            $path = $this->profile_photo->store('authors', 'public');
            $this->author->profile_photo = $path;
        }

        $this->author->update([
            'name' => $this->name,
            'bio' => $this->bio,
            'dob' => $this->dob,
            'genre' => json_encode($this->genre),
            'education' => $this->education,
            'language' => $this->language,
            'status' => $this->status,
        ]);

        session()->flash('message', 'Author updated successfully!');
        return redirect()->to('/admin/author/index');
    }

    public function cancel()
{
    return redirect()->to('/admin/author/index');
}
    public function render()
    {
        return view('livewire.admin.author.edit');
    }
}
