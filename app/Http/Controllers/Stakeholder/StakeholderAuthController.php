<?php

namespace App\Http\Controllers\Stakeholder;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StakeholderAuthController extends Controller
{
    // Halaman login
    public function showLoginForm()
    {
        return view('stakeholder.auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($user->role !== 'stakeholder') {
                Auth::logout();
                return back()->withErrors(['email' => 'Akun ini bukan stakeholder.']);
            }

            $request->session()->regenerate();
            return redirect()->route('ticket.form')
                ->with('success', 'Login berhasil sebagai stakeholder.');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])
            ->onlyInput('email');
    }

    // FORM REGISTER (GET)
    public function showRegisterForm()
    {
        return view('stakeholder.auth.register');
    }

    // PROSES REGISTER (POST)
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
            'institution' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'education' => ['nullable', 'string', 'max:255'],
        ]);

        // Buat user stakeholder
        $user = \App\Models\User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => \Illuminate\Support\Facades\Hash::make($data['password']),
            'role' => 'stakeholder',
            'institution' => $data['institution'] ?? null,
            'position' => $data['position'] ?? null,
            'date_of_birth' => $data['date_of_birth'] ?? null,
            'education' => $data['education'] ?? null,
        ]);

        // Auto-login setelah register (opsional tapi nyaman)
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('ticket.form')->with('success', 'Registrasi berhasil. Selamat datang!');
    }


    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('stakeholder.login.form')->with('success', 'Anda telah logout.');
    }
}
