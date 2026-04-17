@extends('layouts.app')

@section('content')
    <form method="POST" action="{{ route('stakeholder.logout') }}" class="inline">
        @csrf
        <button type="submit" class="text-red-600 hover:text-red-800 font-semibold">
            {{ __('Logout') }}
        </button>
    </form>

    <div class="card shadow">
        <div class="card-header bg-dark text-white">
            {{ __('Ringkasan Kebutuhan') }} - {{ $session->stakeholder->role_label }}
        </div>
        <div class="card-body">
            @if ($summary)
                <pre class="bg-light p-3 rounded">{{ $summary->summary }}</pre>
            @else
                <p>{{ __('Ringkasan belum tersedia. Silakan selesaikan sesi wawancara terlebih dahulu.') }}</p>
            @endif
            <a href="{{ url('/') }}" class="btn btn-secondary mt-3">{{ __('Kembali ke Beranda') }}</a>
        </div>
    </div>
@endsection
