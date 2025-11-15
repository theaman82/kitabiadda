<?php

namespace App\Livewire\Admin\Author;

use App\Helpers\ImageKitHelper;
use App\Models\Author;
use App\Models\Category;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
class Index extends Component
{
    use WithFileUploads;

    public $search = '';
    public $statusFilter = '';
    public $authors;

    // Modal control
    public $showModal = false;
    public $editMode = false;
    public $viewMode = false;
    public $editAuthorId = null;

    // Form fields
    public $name, $bio, $profile_photo, $existing_photo, $dob, $genre = [], $education, $language, $status = 'active';
    protected $listeners = [
        'itemDeleted' => 'loadAuthors',
    ];
    public function mount()
    {
        $this->loadAuthors();
    }

    public function loadAuthors()
    {
        $query = Author::query();

        if ($this->search) {
            $search = strtolower($this->search);

            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(bio) LIKE ?', ["%{$search}%"]);
            });
        }


        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        $this->authors = $query->orderBy('id', 'desc')->get();
    }

    public function updated($property)
    {
        if (in_array($property, ['search', 'statusFilter'])) {
            $this->loadAuthors();
        }
    }

    public function toggleStatus($id)
    {
        $author = Author::find($id);
        if ($author) {
            $author->status = $author->status === 'active' ? 'inactive' : 'active';
            $author->save();
            $this->loadAuthors();
        }
    }

    public function create()
    {
        $this->resetForm();
        $this->editMode = false;
        $this->viewMode = false;
        $this->showModal = true;
    }

    public function saveAuthor()
    {
        $validated = $this->validateData();

        $imageUrl = null;
        if ($this->profile_photo && $this->profile_photo->isValid()) {
            $upload = ImageKitHelper::uploadImage($this->profile_photo, 'authors');

            if ($upload && isset($upload['url'])) {
                $imageUrl = $upload['url'];
            }
        }

        $validated['profile_photo'] = $imageUrl;
        $validated['genre'] = json_encode($validated['genre']);

        Author::create($validated);

        session()->flash('success', 'Author added successfully!');
        $this->resetForm();
        $this->showModal = false;
        $this->loadAuthors();
    }

    public function edit($id)
    {
        $author = Author::findOrFail($id);

        $this->editAuthorId = $author->id;
        $this->name = $author->name;
        $this->bio = $author->bio;
        $this->dob = $author->dob;
        $this->genre = is_array($author->genre) ? $author->genre : json_decode($author->genre, true);
        $this->education = $author->education;
        $this->language = $author->language;
        $this->status = $author->status;
        $this->existing_photo = $author->profile_photo;

        $this->editMode = true;
        $this->viewMode = false;
        $this->showModal = true;
    }

    public function viewAuthor($id)
    {
        $author = Author::findOrFail($id);

        $this->editAuthorId = $author->id;
        $this->name = $author->name;
        $this->bio = $author->bio;
        $this->dob = $author->dob;
        $this->genre = is_array($author->genre) ? $author->genre : json_decode($author->genre, true);
        $this->education = $author->education;
        $this->language = $author->language;
        $this->status = $author->status;
        $this->existing_photo = $author->profile_photo;

        $this->editMode = false;
        $this->viewMode = true;
        $this->showModal = true;
    }

    public function enableEdit()
    {
        $this->viewMode = false;
        $this->editMode = true;
    }

    public function updateAuthor()
    {
        $validated = $this->validateData();
        $author = Author::findOrFail($this->editAuthorId);

        if ($this->profile_photo) {
            $upload = ImageKitHelper::uploadImage($this->profile_photo, '/authors');
            if ($upload && isset($upload['url'])) {
                $validated['profile_photo'] = $upload['url'];
            }
        } else {
            $validated['profile_photo'] = $this->existing_photo;
        }

        $validated['genre'] = json_encode($validated['genre']);
        $author->update($validated);

        $this->resetForm();
        $this->showModal = false;
        $this->loadAuthors();

        session()->flash('success', 'Author updated successfully!');
    }

    private function validateData()
    {
        return $this->validate([
            'name' => 'required|min:3|max:255',
            'bio' => 'nullable|max:1000',
            'profile_photo' => 'nullable|image|max:2048',
            'dob' => 'nullable|date|before:today',
            'genre' => 'required|array|min:1',
            'education' => 'nullable|string|max:255',
            'language' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
        ]);
    }

    public function confirmDelete($authorId)
    {
        $author = Author::find($authorId);

        if (!$author) {
            $this->dispatch('notify-error', message: 'Author not found or already deleted!');
            return;
        }

        $this->dispatch('confirm', Author::class, $authorId, $author->name ?? 'Unknown Author');
    }


    public function resetForm()
    {
        $this->reset([
            'editAuthorId',
            'name',
            'bio',
            'profile_photo',
            'existing_photo',
            'dob',
            'genre',
            'education',
            'language',
            'status',
            'viewMode',
            'editMode',
        ]);
    }

    public function getGenreOptionsProperty()
    {
        return Category::where('status', true)->pluck('name')->toArray();
    }

    public function render()
    {
        return view('livewire.admin.author.index', [
            'genreOptions' => $this->genreOptions,
        ]);
    }
}
