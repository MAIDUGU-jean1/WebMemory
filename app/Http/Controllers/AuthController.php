<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    public function store(Request $request){
        $request->validate([
            'email' => 'required|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

       $validate = User::create([
           'name' => $request->input('name'),
           'email' => $request->input('email'),
           'password' => Hash::make($request->input('password'))
       ]);

       return redirect()->route('pages')->with('success', 'Account created successfully. Please log in.');
    }

    public function login(Request $request)
{
    // Validate inputs
    $credentials = $request->validate([
        'email' => 'required|email:users',
        'password' => 'required|min:6'
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->route('pages')->with('success', 'Login successful.');
    }
    return back()->withErrors([
        'email' => 'Invalid credentials.',
    ])->onlyInput('email');
}
    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('pages')->with('success', 'Logout successful.');        
    }

}
