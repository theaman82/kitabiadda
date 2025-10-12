<?php

namespace App\Livewire\Admin\Author;

use App\Models\Author;
use Livewire\Attributes\Layout;
use Livewire\Component;

   #[Layout('components.layouts.admin')]
class Index extends Component
{

    public $list;

    public function mount(){
         $this->list = Author::all();
    }
 

      public function delete($id)
    {
        $author = Author::findOrFail($id);
        $author->delete();
        $this->list = Author::all();
        session()->flash('message', 'Author deleted successfully!');
    }

    public function render()
    {
         return view('livewire.admin.author.index', [
            'list' => $this->list,
        ]);
    }
}
