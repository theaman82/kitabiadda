<?php

namespace App\Livewire\Admin\Publisher;

use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Models\Publisher;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Validator;

#[Layout('components.layouts.admin')]
class ManagePublisher extends Component
{
    use WithPagination;

    public $publisherId;
    public $name;
    public $search = '';

    // Reset pagination when searching
    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function viewPublisher($id)
    {
        $publisher = Publisher::findOrFail($id);
        $this->publisherId = $publisher->id;
        $this->name = $publisher->name;

        $this->dispatch('publisher-loaded');
    }

    public function savePublisher()
    {
        $validated = Validator::make(
            ['name' => $this->name],
            ['name' => 'required|string|max:255']
        )->validate();

        if ($this->publisherId) {
            Publisher::find($this->publisherId)->update(['name' => $this->name]);
        } else {
            Publisher::create(['name' => $this->name]);
        }

        $this->resetForm();
        $this->dispatch('notify', 'Publisher saved successfully!');
    }

    public function confirmDelete($id)
    {
        $publisher = Publisher::find($id);

        if (!$publisher) {
            $this->dispatch('notify-error', message: 'Publisher not found or already deleted!');
            return;
        }

        $this->dispatch('confirm', Publisher::class, $id, $publisher->name ?? 'Unknown name');
    }

    public function resetForm()
    {
        $this->publisherId = null;
        $this->name = '';
    }

    public function render()
    {
        return view('livewire.admin.publisher.manage-publisher', [
            'publishers' => Publisher::where('name', 'like', '%' . $this->search . '%')
                ->orderBy('id', 'DESC')
                ->paginate(10)
        ]);
    }
}
