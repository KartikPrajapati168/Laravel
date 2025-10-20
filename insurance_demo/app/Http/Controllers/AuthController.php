<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Signup/Register Logic
    public function register(Request $request)
    {
        // dd("Reached controller", $request->all());
        $request->validate([
            'email' => 'required|email|unique:users',
            'first_name' => 'required',
            'last_name' => 'required',
            'password' => 'required|confirmed|min:6',
        ]);

        // dd($request->all());

        // Create user
        $user = new User();
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->email = $request->email;
        $user->password = $request->password;
        // $user->password = Hash::make($request->password);
        $user->save();

        // Store user in DB
        // User::create([
        //     'name' => $request->name,
        //     'email' => $request->email,
        //     'password' => Hash::make($request->password),
        // ]);
        Auth::login($user);

        // Return JSON for AJAX
        return response()->json([
            'success' => true,
            'first_name' => $user->first_name,
        ]);

        return redirect('index')->with('success', 'Account created successfully!');
    }

    // Signin/Login Logic
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'first_name' => $user->first_name,
                ]);
            }

            return redirect()->intended('/');
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials.',
            ]);
        } else {
            return response()->json([
                'success' => true,
                'first_name' => Auth::user()->first_name
            ]);
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    // Optional: Logout logic
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Logged out successfully!');
    }
}
