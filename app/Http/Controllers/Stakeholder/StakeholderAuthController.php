<?php

namespace App\Http\Controllers\Stakeholder;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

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

        $user = User::where('email', $credentials['email'])->first();
        if (!$user) {
            return back()
                ->withErrors(['email' => 'Email belum terdaftar.'])
                ->onlyInput('email');
        }

        if (!Hash::check($credentials['password'], $user->password)) {
            if ($user->password === $credentials['password']) {
                $user->password = Hash::make($credentials['password']);
                $user->save();
            } else {
            return back()
                ->withErrors(['email' => 'Password salah.'])
                ->onlyInput('email');
            }
        }

        if (($user->role ?? '') !== 'stakeholder') {
            return back()
                ->withErrors(['email' => 'Akun ini bukan stakeholder. Silakan gunakan akun stakeholder atau hubungi admin.'])
                ->onlyInput('email');
        }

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
            'position' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date'],
            'gender' => ['required', 'string', 'in:Male,Female'],
            'education' => ['required', 'string', 'max:255'],
            'work_status' => ['required', 'string', 'in:Full-time,Part-time,Freelance,Unemployed,Student,Retired,Other'],
            'geographic_location' => ['required', 'string', 'in:Urban (Perkotaan),Suburban (Pinggiran Kota),Rural (Pedesaan/Remote)'],
            'family_environment' => ['required', 'string', 'in:Single,Married,Married with children,Living with parents,Other'],
        ]);

        // Buat user stakeholder
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'stakeholder',
            'institution' => $data['institution'] ?? null,
            'position' => $data['position'],
            'date_of_birth' => $data['date_of_birth'],
            'gender' => $data['gender'],
            'education' => $data['education'],
            'work_status' => $data['work_status'],
            'geographic_location' => $data['geographic_location'],
            'family_environment' => $data['family_environment'],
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
