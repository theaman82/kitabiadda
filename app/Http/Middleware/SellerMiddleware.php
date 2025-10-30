<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (!Auth::user()->hasRole('seller')) {
            Auth::logout();
            return redirect()->route('login')
                ->with('error', 'Unauthorized access. Seller only.');
        }

        return $next($request);
    }
}