<?php

namespace App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class ManageRoles extends Component
{
    
    public $roles;
    public $permissions;
    public $name;
    public $selectedPermissions = [];
    public $editingRoleId = null;
    public $isEditing = false;
    public $showDeleteModal = false;
    public $roleToDelete = null;

   

    protected $rules = [
        'name' => 'required|min:3|unique:roles,name',
        'selectedPermissions' => 'required|array|min:1',
    ];

    public function mount()
    {
        $this->loadRoles();
        $this->permissions = Permission::all();
    }

    public function loadRoles()
    {
        $this->roles = Role::with('permissions')->get();
    }

    #[Layout('components.layouts.admin')]
    public function render()
    {
        return view('livewire.admin.manage-roles');
    }

    public function createRole()
    {
        $this->validate();

        $role = Role::create(['name' => $this->name]);
        $role->syncPermissions($this->selectedPermissions);

        $this->reset(['name', 'selectedPermissions']);
        $this->loadRoles();
        session()->flash('message', 'Role created successfully.');
    }

    public function editRole($roleId)
    {
        $this->isEditing = true;
        $this->editingRoleId = $roleId;
        $role = Role::findById($roleId);
        $this->name = $role->name;
        $this->selectedPermissions = $role->permissions->pluck('name')->toArray();
    }

    public function updateRole()
    {
        $this->validate([
            'name' => 'required|min:3|unique:roles,name,' . $this->editingRoleId,
            'selectedPermissions' => 'required|array|min:1',
        ]);

        $role = Role::findById($this->editingRoleId);
        $role->update(['name' => $this->name]);
        $role->syncPermissions($this->selectedPermissions);

        $this->reset(['name', 'selectedPermissions', 'editingRoleId', 'isEditing']);
        $this->loadRoles();
        session()->flash('message', 'Role updated successfully.');
    }

    public function confirmDelete($roleId)
    {
        $this->roleToDelete = $roleId;
        $this->showDeleteModal = true;
    }

    public function deleteRole()
    {
        $role = Role::findById($this->roleToDelete);
        $role->delete();

        $this->showDeleteModal = false;
        $this->roleToDelete = null;
        $this->loadRoles();
        session()->flash('message', 'Role deleted successfully.');
    }

    public function cancelDelete()
    {
        $this->showDeleteModal = false;
        $this->roleToDelete = null;
    }

    public function cancel()
    {
        $this->reset(['name', 'selectedPermissions', 'editingRoleId', 'isEditing']);
    }
}
