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
    }

    public function render()
    {
        return view('livewire.admin.author.view', [
            'author' => $this->author,
        ]);
    }
}
