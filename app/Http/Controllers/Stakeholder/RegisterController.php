<?php

namespace App\Http\Controllers\Stakeholder;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    /**
     * Tampilkan form registrasi stakeholder.
     */
    public function showRegistrationForm()
    {
        return view('auth.register'); // lihat blade di bawah
    }

    /**
     * Proses registrasi.
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'stakeholder', // pastikan kolom role ada
        ]);

        // auto-login
        Auth::login($user);

        // redirect ke halaman tiket stakeholder
        return redirect()->route('ticket.form')
            ->with('success', 'Akun berhasil dibuat. Selamat datang!');
    }
}
