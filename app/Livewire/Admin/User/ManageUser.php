<?php

namespace App\Livewire\Admin\User;

use App\Models\User;
use Cache;
use Illuminate\Routing\RouteParameterBinder;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

#[Layout('components.layouts.admin')]
class ManageUser extends Component
{
    use WithPagination;

    public $search = '';

    public function deleteUser($userId)
    {
        $user = User::find($userId);
        if ($user) {
            $user->delete();
            session()->flash('message', 'User deleted successfully.');
        }
    }

    public function getTotalUsersProperty()
    {
        return User::count();
    }

    public function getNewThisMonthProperty()
    {
        return User::whereYear('created_at', now()->year)
                  ->whereMonth('created_at', now()->month)
                  ->count();
    }

    public function getActiveTodayProperty()
    {
        return User::whereDate('created_at', today())->count();
    }

    public function getVerifiedUsersProperty()
    {
        return User::whereNotNull('email_verified_at')->count();
    }
    

    public function render()
    {
         $totalUsers = Cache::remember('total_users_count', now()->addMinutes(value: 10), fn() => User::count());
        $users = User::when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%')
                      ->orWhere('id', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.user.manage-user', compact('users','totalUsers'));
    }
}