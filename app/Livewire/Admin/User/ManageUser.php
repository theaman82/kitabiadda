<?php

namespace App\Livewire\Admin\User;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;
#[Layout('components.layouts.admin')]

class ManageUser extends Component
{
    public function render()
    {
        $users = User::all();
        return view('livewire.admin.user.manage-user', compact('users'));
    }
}
