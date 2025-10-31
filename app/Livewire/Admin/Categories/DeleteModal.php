<?php

namespace App\Livewire\Admin\Categories;

use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Component;

class DeleteModal extends Component
{
    public $show = false;
    public $itemId;
    public $modelClass;
    public $itemName;
    #[Layout('components.layouts.admin')]
    protected $listeners = ['confirm' => 'confirmDelete'];
    #[On('confirm')]
    public function confirmDelete($modelClass, $id, $itemName = null)
    {
        $this->modelClass = $modelClass;
        $this->itemId = $id;
        $this->itemName = $itemName ?: 'this item';
        $this->show = true;
    }

    public function delete()
    {
        try {
            // Find and delete the item
            $model = $this->modelClass::findOrFail($this->itemId);
            $model->delete();
            // Dispatch event to refresh the index component
            $this->dispatch('itemDeleted');
            $this->show = false;
            $this->dispatch('notify', message: 'Deleted Successfully');
        } catch (\Exception $e) {
            $this->dispatch('notify-error', message: 'Failed to delete item!');
        }
    }

    public function closeModal()
    {
        $this->show = false;
    }
    public function render()
    {
        return view('livewire.admin.categories.delete-modal');
    }
}
