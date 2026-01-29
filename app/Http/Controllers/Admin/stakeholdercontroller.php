<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StakeholderController extends Controller
{
    public function index()
    {
        $stakeholders = User::stakeholder()
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('admin.stakeholders.index', compact('stakeholders'));
    }

    public function create()
    {
        return view('admin.stakeholders.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'institution' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'education' => 'nullable|string|max:255',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'stakeholder',
            'institution' => $request->institution,
            'position' => $request->position,
            'date_of_birth' => $request->date_of_birth,
            'education' => $request->education,
        ]);

        return redirect()
            ->route('admin.stakeholders.index')
            ->with('success', 'Stakeholder berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = User::stakeholder()->findOrFail($id);

        return view('admin.stakeholders.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::stakeholder()->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
            'institution' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'education' => 'nullable|string|max:255',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'institution' => $request->institution,
            'position' => $request->position,
            'date_of_birth' => $request->date_of_birth,
            'education' => $request->education,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()
            ->route('admin.stakeholders.index')
            ->with('success', 'Stakeholder berhasil diperbarui');
    }

    public function destroy($id)
    {
        $user = User::stakeholder()->findOrFail($id);
        $user->delete();

        return redirect()
            ->route('admin.stakeholders.index')
            ->with('success', 'Stakeholder berhasil dihapus');
    }
}
