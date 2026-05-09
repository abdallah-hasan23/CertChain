<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:8',
        ]);

        if (!Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return redirect()->back()
                ->withInput($request->only('email'))
                ->with('error', 'البريد الإلكتروني أو كلمة المرور غير صحيحة.');
        }

        if (!Auth::user()->is_active) {
            Auth::logout();
            return redirect()->back()
                ->withInput($request->only('email'))
                ->with('error', 'هذا الحساب معطل. تواصل مع الدعم.');
        }

        $request->session()->regenerate();

        return redirect('/dashboard');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role'     => 'in:admin,verifier',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->input('role', 'verifier'),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function showLoginForm()
    {
        return view('login', ['activeTab' => 'login']);
    }

    public function showRegisterForm()
    {
        return view('login', ['activeTab' => 'register']);
    }
}
