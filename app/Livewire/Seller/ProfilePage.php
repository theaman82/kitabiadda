<?php

namespace App\Livewire\Seller;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

#[Layout('components.layouts.seller')]
class ProfilePage extends Component
{
    public $name;
    public $email;
    public $current_password;
    public $new_password;
    public $new_password_confirmation;
    public $showPasswordForm = false;

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function updateProfile()
    {
        $user = Auth::user();

        $validatedData = $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        try {
            $user->update($validatedData);
            
            session()->flash('profile_message', 'Profile updated successfully!');
            $this->dispatch('profile-updated');
        } catch (\Exception $e) {
            session()->flash('profile_error', 'Failed to update profile. Please try again.');
        }
    }

    public function updatePassword()
    {
        $user = Auth::user();

        $validatedData = $this->validate([
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', 'confirmed', Password::min(8)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols()
                ->uncompromised()],
        ]);

        try {
            $user->update([
                'password' => Hash::make($validatedData['new_password'])
            ]);

            // Reset password fields
            $this->reset(['current_password', 'new_password', 'new_password_confirmation', 'showPasswordForm']);
            
            session()->flash('password_message', 'Password updated successfully!');
            $this->dispatch('password-updated');
        } catch (\Exception $e) {
            session()->flash('password_error', 'Failed to update password. Please try again.');
        }
    }

    public function togglePasswordForm()
    {
        $this->showPasswordForm = !$this->showPasswordForm;
        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);
        $this->resetErrorBag([
            'current_password', 
            'new_password', 
            'new_password_confirmation'
        ]);
    }

    public function render()
    {
        return view('livewire.seller.profile-page');
    }
}