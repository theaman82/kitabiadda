<?php

namespace App\Livewire\Auth;

use App\Models\Seller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Tymon\JWTAuth\Facades\JWTAuth;

class Register extends Component
{
    public $name = '';
    public $email, $password, $password_confirmation;
    public $contact , $status = false;
    public $isLoading = false;

    protected $rules = [
        'name' => 'required|min:3|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6|confirmed',
    ];

    public function register()
    {
        $this->validate();
        $this->isLoading = true;

        try {
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
            ]);
            $seller = Seller::create([
                'user_id' => $user->id,
                'contact' => $this->contact,
                'status' => $this->status
            ]);

            // generate jwt token
            $token = JWTAuth::fromUser($user);

            session([
                'jwt_token' => $token,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ]
            ]);

            // log the user in
            Auth::login($user);
            redirect()->route('seller.dashboard');
            $this->dispatch('notify', message: 'User Logged In successfully');
        } catch (\Exception $e) {
            $this->error = 'Registration failed. Please try again.';
            \Log::error('Registration error: ' . $e->getMessage());
        }
        $this->isLoading = false;

    }
    #[Layout('components.layouts.app')]
    public function render()
    {
        return view('livewire.auth.register');
    }
}
