<?php

namespace App\Livewire\Auth;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;

class Login extends Component
{
    public $email;
    public $password;

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required|min:6',
    ];

    public function login()
    {
        $this->validate();

        $credentials = [
            'email' => $this->email,
            'password' => $this->password,
        ];

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Generate JWT token after successful authentication
            $token = JWTAuth::fromUser($user);
            session(['jwt_token' => $token]);

            // Store token in remember_token
            $user->update(['remember_token' => $token]);

            if ($user->hasRole('admin')) {
                return redirect()->intended(route('dashboard'));
            } elseif ($user->hasRole('seller')) {
                return redirect()->intended(route('seller.dashboard'));
            } else {
                return redirect()->intended(route('home'));
            }
        }

        $this->addError('email', 'Invalid credentials');
        return null;
    }

    #[Layout('components.layouts.app')]
    public function render()
    {
        return view('livewire.auth.login');
    }
}
