<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ManualBook;
use Illuminate\Http\Request;

class ManualBookController extends Controller
{
    /**
     * Tampilkan daftar manual book.
     */
    public function index()
    {
        $manualBooks = ManualBook::orderBy('order')->orderBy('id', 'desc')->paginate(10);
        return view('admin.manual_books.index', compact('manualBooks'));
    }

    /**
     * Tampilkan form tambah manual book.
     */
    public function create()
    {
        return view('admin.manual_books.create');
    }

    /**
     * Simpan manual book baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'drive_url' => ['required', 'url', 'max:1000'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
            'order' => ['nullable', 'integer', 'min:0'],
        ], [
            'title.required' => 'Judul manual book wajib diisi.',
            'drive_url.required' => 'Link Google Drive wajib diisi.',
            'drive_url.url' => 'Format Link Google Drive harus berupa URL yang valid (diawali https:// atau http://).',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        ManualBook::create($validated);

        return redirect()->route('admin.manual-books.index')
            ->with('success', 'Manual book berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit manual book.
     */
    public function edit(ManualBook $manualBook)
    {
        return view('admin.manual_books.edit', compact('manualBook'));
    }

    /**
     * Simpan perubahan manual book.
     */
    public function update(Request $request, ManualBook $manualBook)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'drive_url' => ['required', 'url', 'max:1000'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
            'order' => ['nullable', 'integer', 'min:0'],
        ], [
            'title.required' => 'Judul manual book wajib diisi.',
            'drive_url.required' => 'Link Google Drive wajib diisi.',
            'drive_url.url' => 'Format Link Google Drive harus berupa URL yang valid (diawali https:// atau http://).',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['order'] = $validated['order'] ?? 0;

        $manualBook->update($validated);

        return redirect()->route('admin.manual-books.index')
            ->with('success', 'Manual book berhasil diperbarui.');
    }

    /**
     * Hapus manual book.
     */
    public function destroy(ManualBook $manualBook)
    {
        $title = $manualBook->title;
        $manualBook->delete();

        return redirect()->route('admin.manual-books.index')
            ->with('success', "Manual book '{$title}' berhasil dihapus.");
    }

    /**
     * Toggle status aktif (ON / OFF).
     */
    public function toggleStatus(ManualBook $manualBook)
    {
        $manualBook->toggleActive();
        $status = $manualBook->is_active ? 'diaktifkan (ON)' : 'dinonaktifkan (OFF)';

        return back()->with('success', "Tombol '{$manualBook->title}' berhasil {$status}.");
    }
}
