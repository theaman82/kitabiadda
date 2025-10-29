<?php

namespace App\Livewire\Admin\User;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

#[Layout('components.layouts.admin')]
class ManageUser extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedUser = null;
    public $selectedRoles = [];
    public $showRoleModal = false;
    
    public function mount()
    {
        $this->totalUsers = User::count();
        $this->newUsersToday = User::whereDate('created_at', today())->count();
        $this->verifiedUsers = User::whereNotNull('email_verified_at')->count();
    }

    public function render()
    {
        return view('livewire.admin.user.manage-user', [
            'users' => User::where('name', 'like', '%'.$this->search.'%')
                          ->orWhere('email', 'like', '%'.$this->search.'%')
                          ->paginate(10),
            'roles' => Role::all()
        ]);
    }

    public function openRoleModal($userId)
    {
        $this->selectedUser = User::find($userId);
        // Get role names instead of IDs
        $this->selectedRoles = $this->selectedUser->roles->pluck('name')->toArray();
        $this->showRoleModal = true;
    }

    public function updateUserRoles()
    {
        $this->validate([
            'selectedRoles' => 'required|array'
        ]);

        // Sync roles using role names
        $this->selectedUser->syncRoles($this->selectedRoles);
        $this->showRoleModal = false;
        session()->flash('message', 'User roles updated successfully.');
    }

    public function closeRoleModal()
    {
        $this->showRoleModal = false;
        $this->selectedUser = null;
        $this->selectedRoles = [];
    }

    public function deleteUser($userId)
    {
        $user = User::find($userId);
        $user->delete();
        session()->flash('message', 'User deleted successfully.');
    }
}