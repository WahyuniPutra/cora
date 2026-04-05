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
            'institution' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date'],
            'gender' => ['required', 'string', 'in:Male,Female'],
            'education' => ['required', 'string', 'max:255'],
            'work_status' => ['required', 'string', 'max:255'],
            'geographic_location' => ['required', 'string', 'in:Urban (Perkotaan),Suburban (Pinggiran Kota),Rural (Pedesaan/Remote)'],
            'family_environment' => ['required', 'string', 'max:255'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'stakeholder',
            'institution' => $data['institution'],
            'position' => $data['position'],
            'date_of_birth' => $data['date_of_birth'],
            'gender' => $data['gender'],
            'education' => $data['education'],
            'work_status' => $data['work_status'],
            'geographic_location' => $data['geographic_location'],
            'family_environment' => $data['family_environment'],
        ]);

        // auto-login
        Auth::login($user);

        // redirect ke halaman tiket stakeholder
        return redirect()->route('ticket.form')
            ->with('success', 'Akun berhasil dibuat. Selamat datang!');
    }
}
