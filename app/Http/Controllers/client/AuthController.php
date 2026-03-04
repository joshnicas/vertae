<?php

namespace App\Http\Controllers\client;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Validation\ValidationException;


class AuthController extends Controller
{
    public function showClientRegister()
    {
        return view('client.auth.register');
    }
 
    public function showClientLogin()
    {
        return view('client.Auth.clientlogin');
    }

    

    public function Clientregister(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Here you would typically create the user and log them in

        $user = User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => $validatedData['password'], // Laravel will automatically hash this due to the casts in the User model
        ]);

        Auth::login($user);

       return redirect()->route('clienthome')->with('success','Registration successful. Please login.');
        
    }

    public function ClientLogin(Request $request)
    {
        $validatedData = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (auth::guard('web')->attempt($validatedData)) {

            $request->session()->regenerate();

            return redirect()->route('clienthome')->with('success', 'Login successful.');
        }

        throw ValidationException::withMessages([
            'email' => ['The provided credentials are incorrect.'],
        ]);
    }

    public function Clientlogout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('showClientLogin')->with('success', 'Logged out successfully.');
    }
}
