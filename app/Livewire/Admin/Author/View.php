<?php

namespace App\Livewire\Admin\Author;

use App\Models\Author;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class View extends Component
{
    public $author;
    public $authorId;

    public function mount($authorId)
    {
        $this->authorId = $authorId;
        $this->author = Author::findOrFail($authorId);
        
        // Ensure genre is properly formatted as array
        if (is_string($this->author->genre)) {
            $this->author->genre = json_decode($this->author->genre, true) ?? [];
        }
    }

    public function render()
    {
        return view('livewire.admin.author.view', [
            'author' => $this->author,
        ]);
    }
}