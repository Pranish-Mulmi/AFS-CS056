<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // 1. Validate
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Attempt authentication
        if (Auth::attempt($credentials)) {
            // 3. Regenerate session (prevents session fixation)
            $request->session()->regenerate();

            // 4. Redirect into the app
            return redirect()->intended(route('courses.index'));
        }

        // 5. Generic error: do not reveal whether the email exists
        return back()
            ->withErrors(['email' => 'The provided credentials are incorrect.'])
            ->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        // Only pass trusted fields. Never use $request->all(); role is set by the app
        // (database default = 'user'). The password is hashed by the 'hashed' cast on User.
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('courses.index');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();       // destroy the session
        $request->session()->regenerateToken();  // new CSRF token

        return redirect('/login');
    }
}
