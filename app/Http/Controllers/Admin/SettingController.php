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

        Setting::firstOrCreate(
            ['key' => 'rmar_audit_enabled'],
            [
                'value' => '1',
                'label' => 'Aktifkan Form Audit RMAR',
                'description' => 'Menampilkan dan memfungsikan form Audit RMAR (16 checkpoint & gatekeeper rilis tiket wawancara).',
            ]
        );

        $rmarAuditEnabled = Setting::isRmarAuditEnabled();

        return view('admin.settings.index', compact('manualBookSetting', 'rmarAuditEnabled'));
    }

    /**
     * Simpan pembaruan pengaturan sistem.
     */
    public function update(Request $request)
    {
        $request->validate([
            'manual_book_url' => ['required', 'url', 'max:1000'],
            'rmar_audit_enabled' => ['nullable', 'boolean'],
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

        $rmarEnabled = $request->boolean('rmar_audit_enabled');

        Setting::set(
            'rmar_audit_enabled',
            $rmarEnabled ? '1' : '0',
            'Aktifkan Form Audit RMAR',
            'Menampilkan dan memfungsikan form Audit RMAR (16 checkpoint & gatekeeper rilis tiket wawancara).'
        );

        $rmarStatusMsg = $rmarEnabled
            ? 'Form Audit RMAR AKTIF dan digunakan sebagai gatekeeper wawancara.'
            : 'Form Audit RMAR DISEMBUNYIKAN dan tidak difungsikan pada alur wawancara.';

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan sistem berhasil disimpan. ' . $rmarStatusMsg);
    }
}
