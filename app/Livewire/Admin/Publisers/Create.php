<?php

namespace App\Livewire\Admin\Publisers;

use App\Models\Publisher;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

#[Layout('components.layouts.admin')]
class Create extends Component
{
    public $name = '';
    public $publisherId = null;
    public $showModal = false;

    #[On('toggleModal')]
    public function toggleModal($id = null)
    {
        $this->publisherId = $id;
        $this->showModal = true;

        if ($this->publisherId) {
            $this->loadPublisher($this->publisherId);
        } else {
            $this->resetForm();
        }
    }

    public function loadPublisher($id)
    {
        $publisher = Publisher::find($id);
        if ($publisher) {
            $this->name = $publisher->name;
        }
    }

    public function resetForm()
    {
        $this->reset(['name', 'publisherId']);
        $this->resetErrorBag();
    }

   public function save()
{
    $this->validate([
        'name' => 'required|min:2|unique:publishers,name' . ($this->publisherId ? ','.$this->publisherId : '')
    ]);

    $data = ['name' => $this->name];

    if ($this->publisherId) {
        Publisher::find($this->publisherId)?->update($data);
        $msg = 'Publisher updated successfully.';
    } else {
        Publisher::create($data);
        $msg = 'Publisher created successfully.';
    }

    $this->dispatch('notify', message: $msg);
    $this->dispatch('refresh-publishers'); // ← This now works!
    $this->closeModal();
}
    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function render()
    {
        return view('livewire.admin.publisers.create');
    }
}