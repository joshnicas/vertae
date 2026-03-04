<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AuthController

{

    public function showAdminRegister()
    {
        return view('admin.Auth.register');
    }

    public function Adminregister(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:admins',
            'password' => 'required|min:6|confirmed',
        ]);

        $admin = Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        auth()->guard('admin')->login($admin);

        return redirect()->route('admin.posts.index');
    }
    public function showAdminLogin()
    {
        return view('admin.Auth.login');
    }

    public function Adminlogin(Request $request)
    {
        if (Auth::guard('admin')->attempt($request->only('email','password'))) {
            return redirect()->route('admin.posts.index')->with('success', 'Login successful.');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function Adminlogout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.showAdminLogin')->with('success', 'Logged out successfully.');
    }
}
