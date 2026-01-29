<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use App\Models\User;

class UniversalProfileController extends Controller
{
    /**
     * Tampilkan profil user yang sedang login (editable).
     */
    public function show(Request $request)
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    /**
     * Update profil user yang sedang login.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'institution' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'education' => ['nullable', 'string', 'max:255'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->institution = $data['institution'] ?? null;
        $user->position = $data['position'] ?? null;
        $user->date_of_birth = $data['date_of_birth'] ?? null;
        $user->education = $data['education'] ?? null;

        if (!empty($data['password'])) {
            $user->password = bcrypt($data['password']);
        }

        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        $user->save();

        return redirect()->route('profile.show')->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Admin melihat profil user lain (read-only view; bisa diubah jika mau).
     */
    public function showAsAdmin(User $user)
    {
        // Admin dapat melihat profil user yang dipilih
        return view('profile.admin_show', compact('user'));
    }
}
