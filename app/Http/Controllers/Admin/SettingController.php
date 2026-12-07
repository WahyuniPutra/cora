<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Tampilkan halaman pengaturan sistem.
     */
    public function index()
    {
        $manualBookSetting = Setting::firstOrCreate(
            ['key' => 'manual_book_url'],
            [
                'value' => 'https://drive.google.com',
                'label' => 'Link Google Drive Manual Book CORA',
                'description' => 'Tautan ke dokumen buku panduan pengguna CORA di Google Drive.',
            ]
        );

        return view('admin.settings.index', compact('manualBookSetting'));
    }

    /**
     * Simpan pembaruan pengaturan.
     */
    public function update(Request $request)
    {
        $request->validate([
            'manual_book_url' => ['required', 'url', 'max:1000'],
        ], [
            'manual_book_url.required' => 'Link Google Drive wajib diisi.',
            'manual_book_url.url' => 'Format URL tidak valid. Pastikan diawali dengan http:// atau https://.',
            'manual_book_url.max' => 'URL maksimal 1000 karakter.',
        ]);

        Setting::set(
            'manual_book_url',
            $request->manual_book_url,
            'Link Google Drive Manual Book CORA',
            'Tautan ke dokumen buku panduan pengguna CORA di Google Drive.'
        );

        return redirect()->route('admin.settings.index')
            ->with('success', 'Link Google Drive Manual Book CORA berhasil diperbarui.');
    }
}
