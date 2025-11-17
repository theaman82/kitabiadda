<?php

namespace App\Livewire\Admin\Publisher;

use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Models\Publisher;
use Livewire\WithPagination;

#[Layout('components.layouts.admin')]
class ManagePublisher extends Component
{
    use WithPagination;

    public $publisherId;
    public $name;
    public $search = '';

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
    $this->validate([
        'name' => 'required|string|max:255'
    ]);

    if ($this->publisherId) {
        Publisher::where('id', $this->publisherId)->update([
            'name' => $this->name
        ]);
    } else {
        Publisher::create(['name' => $this->name]);
    }

    cache()->flush();
    $this->reset(['publisherId', 'name']);

    // Close modal after save
    $this->dispatch('close-modal');

    // Notification
    $this->dispatch('notify', message: 'Publisher saved successfully!');
}



    public function confirmDelete($id)
    {
        $publisher = Publisher::find($id);

        if (!$publisher) {
            $this->dispatch('notify-error', message: 'Publisher not found!');
            return;
        }

        $this->dispatch('confirm', Publisher::class, $id, $publisher->name);
    }

    public function render()
    {
        $publishers = cache()->remember(
            "publishers_{$this->search}_" . $this->getPage(),
            30,
            fn() => Publisher::select('id', 'name', 'created_at', 'updated_at')
                ->where('name', 'like', '%' . $this->search . '%')
                ->orderBy('id', 'DESC')
                ->paginate(10)
        );

        return view('livewire.admin.publisher.manage-publisher', compact('publishers'));
    }
}
