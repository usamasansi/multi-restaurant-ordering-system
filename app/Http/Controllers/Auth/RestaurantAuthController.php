<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Restaurant;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class RestaurantAuthController extends Controller
{
    public function showLoginForm()
    {
        return Inertia::render('Restaurant/Login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('restaurant')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/restaurant/dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('restaurant')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/restaurant/login');
    }
}
