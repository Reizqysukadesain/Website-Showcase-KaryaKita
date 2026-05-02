<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use App\Models\Admin;
use App\Models\User;

class AuthController extends Controller
{
    public function showLoginForm(Request $request)
    {
        if (session()->has('admin_id')) {
            return redirect()->route('dashboard.index');
        }

        if ($request->route() && $request->route()->getName() === 'login') {
            return redirect()->route('admin.login');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'identifier' => 'required|string|max:255',
            'password' => 'required|string|max:255',
        ]);

        $identifier = trim($credentials['identifier']);

        $admin = Admin::where('username', $identifier)->first();
        if ($admin && Hash::check($credentials['password'], $admin->password)) {
            $request->session()->regenerate();
            $request->session()->put('admin_id', $admin->id);
            $request->session()->put('admin_username', $admin->username);
            $request->session()->forget(['user_id', 'user_name', 'user_role']);

            return redirect()->route('dashboard.index')->with('success', 'Selamat datang, ' . $admin->username . '!');
        }

        return back()->withErrors(['identifier' => 'Login gagal. Periksa username dan password admin.'])->withInput();
    }

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            report($e);
            return redirect()->route('admin.login')->withErrors(['google' => 'Login Google gagal: ' . $e->getMessage()]);
        }

        if (! $googleUser->getEmail()) {
            return redirect()->route('admin.login')->withErrors(['google' => 'Email Google tidak tersedia. Silakan gunakan akun lain.']);
        }

        $admin = Admin::where('username', $googleUser->getEmail())->first();

        if (! $admin) {
            $admin = Admin::create([
                'username' => $googleUser->getEmail(),
                'password' => Hash::make(Str::random(24)),
            ]);
        }

        $request->session()->regenerate();
        $request->session()->put('admin_id', $admin->id);
        $request->session()->put('admin_username', $admin->username);
        $request->session()->forget(['user_id', 'user_name', 'user_role']);

        return redirect()->route('dashboard.index')->with('success', 'Selamat datang, ' . $admin->username . '! Akun Google Anda berhasil digunakan sebagai admin.');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda.index')->with('success', 'Anda telah berhasil logout.');
    }
}
