@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-slate-50 py-12">
        <div class="site-container max-w-xl mx-auto px-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-8 text-center space-y-4">
                <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-600 flex items-center justify-center mx-auto text-xl font-bold">
                    ✓
                </div>
                <h1 class="text-xl font-bold text-slate-900">Terima Kasih Atas Keputusan Anda</h1>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Penolakan persetujuan untuk sesi <span class="font-mono font-bold">{{ $session->session_code }}</span> telah dicatat secara administratif. Tidak ada wawancara yang dijalankan, tidak ada pesan yang diproses oleh AI, dan tidak ada sanksi atau konsekuensi apa pun bagi Anda.
                </p>
                @if ($consent)
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600 text-left">
                        <div><strong>Kontak Peneliti (jika berubah pikiran atau ingin bertanya):</strong></div>
                        <div>{{ $consent->reviewer_name ?: $consent->pic_name }} — {{ $consent->pic_email }} / {{ $consent->pic_phone }}</div>
                    </div>
                @endif
                <div class="pt-2">
                    <a href="{{ route('stakeholder.dashboard') }}" class="btn btn-primary btn-sm">Kembali ke Dashboard</a>
                </div>
            </div>
        </div>
    </main>
@endsection
