<?php

namespace App\Livewire\Admin\Publisers;

use App\Models\Publisher;         
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

class Manage extends Component
{
    use WithPagination;

    #[Layout('components.layouts.admin')]

    public $search = '';

    protected $listeners = ['refresh-publishers' => '$refresh'];

    // Reset pagination when the search term changes
    public function updatingSearch()
    {
        $this->resetPage();
    }

    // Delete handler
    public function confirmDelete($publisherId)
    {
        $Publisher = publisher::find($publisherId);
        $this->dispatch('confirm', publisher::class, $publisherId, $Publisher->name);
    }

    public function render()
    {
        $publishers = Publisher::query()
            ->when($this->search, fn($q) => $q->where('name', 'like', "%{$this->search}%"))
->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.publisers.manage', [
            'publishers' => $publishers,
        ]);
    }
}