<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ShopAuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if ($request->user()) {
            return view('shop.profile.edit', ['user' => $request->user()]);
        }

        return view('shop.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $adminEmail = config('admin.email');
        $adminPassword = config('admin.password');

        if (
            $adminEmail &&
            $adminPassword &&
            hash_equals($adminEmail, $credentials['email']) &&
            hash_equals($adminPassword, $credentials['password'])
        ) {
            $request->session()->regenerate();
            $request->session()->put('admin_logged_in', true);

            return redirect()->route('admin.dashboard');
        }

        if (Auth::attempt([...$credentials, 'role' => 'customer'], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('shop.catalog'));
        }

        return back()->withInput($request->only('email'))->with('error', 'Email atau password salah.');
    }

    public function showRegister()
    {
        return view('shop.auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'required|string|max:50',
            'address' => 'required|string|max:1000',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'password' => Hash::make($data['password']),
            'role' => 'customer',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('shop.catalog'))->with('success', 'Akun berhasil dibuat. Selamat berbelanja.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('shop.catalog');
    }
}
