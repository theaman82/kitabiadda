<?php

namespace App\Livewire\Admin\Author;

use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Author;
use Livewire\Attributes\Validate;
use Livewire\WithFileUploads;

#[Layout('components.layouts.admin')]
class Create extends Component
{
    use WithFileUploads;

    // Form fields
    #[Validate('required|min:3')]
    public $name;

    #[Validate('required|min:10')]
    public $bio;
    #[Validate('nullable|image:jpg,jpeg,png|max:2048')]
    public $profile_photo;
    #[Validate('nullable')]
    public $dob;
    #[Validate('required|array|min:1')]
    public $genre = [];
    #[Validate('nullable|string|max:255')]
    public $education;
    #[Validate('nullable|string|max:255')]
    public $language;
    #[Validate('required|in:active,inactive')]
    public $status = 'active';

    // Validation rules
    // protected function rules()
    // {
    //     return [
    //         'name' => 'required|string|max:255',
    //         'bio' => 'required|string|min:20|max:255',
    //         'profile_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // 2MB
    //         'dob' => 'nullable|date',
    //         'genre' => 'required|array|min:1',
    //         'education' => 'nullable|string|max:255',
    //         'language' => 'nullable|string|max:255',
    //         'status' => 'required|in:active,inactive',
    //     ];
    // }

    // Save Author
    public function save()
    {
        $validatedData = $this->validate();

        // Handle file upload
        if ($this->profile_photo) {
            $filename = time() . '.' . $this->profile_photo->getClientOriginalExtension();
            $this->profile_photo->storeAs('authors', $filename, 'public');
            $validatedData['profile_photo'] = $filename;
            Cache();
        }

        // Convert genre array to JSON
          $validatedData['genre'] = json_encode($this->genre);

        // Store in database
        Author::create($validatedData);

        // Reset form fields but keep status as default
        $this->reset(['name','bio','profile_photo','dob','genre','education','language']);
        $this->status = 'active';

        // Flash message
        session()->flash('message', 'Author created successfully!');
    }

    public function render()
    {
        return view('livewire.admin.author.create');
    }
}
