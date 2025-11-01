<?php

namespace App\Livewire\Admin\Author;

use App\Models\Author;
use App\Models\Category; // Add this import
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Storage;

#[Layout('components.layouts.admin')]
class AddAuthor extends Component
{
    use WithFileUploads;
    public $authorId = null;
    public $isEditing = false;

    // Form fields
    public $name = '';
    public $bio = '';
    public $profile_photo;
    public $existing_photo;
    public $dob = '';
    public $genre = [];
    public $education = '';
    public $language = '';
    public $status = 'active';

   
    public function mount($id = null)
    {
        if ($id) {
            $this->authorId = $id;
            $this->isEditing = true;
            $this->loadAuthor();
        }
    }

    public function loadAuthor()
    {
        $author = Author::findOrFail($this->authorId);

        $this->name = $author->name;
        $this->bio = $author->bio;
        $this->existing_photo = $author->profile_photo;
        $this->dob = $author->dob;

        // FIX: Check if genre is already an array or needs decoding
        $this->genre = $this->getGenreAsArray($author->genre);

        $this->education = $author->education;
        $this->language = $author->language;
        $this->status = $author->status;
    }

    /**
     * Get dynamic genres from categories table
     */
    public function getGenreOptionsProperty()
    {
        return Category::where('status', true)
                      ->orderBy('name')
                      ->pluck('name')
                      ->toArray();
    }

    /**
     * Safely convert genre to array
     */
    private function getGenreAsArray($genre)
    {
        if (is_array($genre)) {
            return $genre;
        }

        if (is_string($genre)) {
            return json_decode($genre, true) ?? [];
        }

        return [];
    }

    protected function rules()
    {
        return [
            'name' => 'required|min:3|max:255',
            'bio' => 'required|min:10|max:1000',
            'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'dob' => 'nullable|date|before:today',
            'genre' => 'required|array|min:1',
            'genre.*' => 'string|in:'.implode(',', $this->genreOptions), // Use dynamic options
            'education' => 'nullable|string|max:255',
            'language' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
        ];
    }

    protected function messages()
    {
        return [
            'name.required' => 'Author name is required.',
            'bio.required' => 'Please provide a biography.',
            'genre.required' => 'Please select at least one genre.',
            'profile_photo.max' => 'Profile photo must not exceed 2MB.',
            'profile_photo.image' => 'Profile photo must be an image file.',
        ];
    }

    public function save()
    {
        try {
            \Log::info('Starting save method', ['isEditing' => $this->isEditing, 'authorId' => $this->authorId]);

            $validated = $this->validate();
            \Log::info('Validation passed', $validated);

            $authorData = [
                'name' => $this->name,
                'bio' => $this->bio,
                'dob' => $this->dob,
                'genre' => $this->genre,
                'education' => $this->education,
                'language' => $this->language,
                'status' => $this->status,
            ];

            \Log::info('Author data prepared', $authorData);

            // Handle profile photo upload
            if ($this->profile_photo) {
                \Log::info('Processing profile photo upload');

                // Delete old photo if exists and we're editing
                if ($this->isEditing && $this->existing_photo) {
                    Storage::disk('public')->delete($this->existing_photo);
                }

                $filename = 'author_'.time().'.'.$this->profile_photo->getClientOriginalExtension();
                $path = $this->profile_photo->storeAs('authors', $filename, 'public');
                $authorData['profile_photo'] = $path;

                \Log::info('Profile photo stored', ['path' => $path]);
            } elseif ($this->isEditing) {
                // Keep existing photo when editing
                $authorData['profile_photo'] = $this->existing_photo;
            }

            if ($this->isEditing) {
                // Update existing author
                \Log::info('Updating author', ['id' => $this->authorId, 'data' => $authorData]);

                $author = Author::find($this->authorId);
                if ($author) {
                    $updated = $author->update($authorData);
                    \Log::info('Update result', ['updated' => $updated, 'author' => $author->toArray()]);
                } else {
                    \Log::error('Author not found for update', ['id' => $this->authorId]);
                }
            } else {
                // Create new author
                \Log::info('Creating new author');
                $author = Author::create($authorData);
                \Log::info('Author created', ['id' => $author->id]);
            }

            // Clear temporary file upload
            $this->profile_photo = null;

            $this->dispatch('notify', message: 'Author saved successfully!');

            if (! $this->isEditing) {
                return $this->redirect(route('authors.index'), navigate: true);
            }

        } catch (\Exception $e) {
            \Log::error('Error saving author: '.$e->getMessage());
            \Log::error($e->getTraceAsString());
            $this->dispatch('notify', message: 'Error saving author: '.$e->getMessage(), type: 'error');
        }
    }

    public function removePhoto()
    {
        if ($this->existing_photo) {
            Storage::disk('public')->delete($this->existing_photo);
            Author::where('id', $this->authorId)->update(['profile_photo' => null]);
            $this->existing_photo = null;
        }
        $this->profile_photo = null;
    }

    public function toggleGenre($genre)
    {
        if (in_array($genre, $this->genre)) {
            $this->genre = array_diff($this->genre, [$genre]);
        } else {
            $this->genre[] = $genre;
        }
    }

    public function render()
    {
        return view('livewire.admin.author.add-author', [
            'genreOptions' => $this->genreOptions, // This now uses the dynamic property
        ]);
    }
}