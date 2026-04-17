@extends('layouts.public')

@section('content')
    <div class="min-h-screen flex items-center bg-gradient-to-b from-white via-blue-100 to-white py-10">
        <div class="site-container max-w-xl mx-auto">
            <div class="bg-white border border-blue-200 rounded-2xl shadow-lg p-8">
                <div class="flex items-center gap-3 mb-6">
                    <div
                        class="w-12 h-12 rounded-lg flex items-center justify-center bg-blue-600 text-white font-semibold shadow">
                        <!-- Heroicon: Envelope -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold text-black">{{ __('Kontak Kami') }}</h1>
                </div>
                <p class="text-black text-base mb-4">
                    {!! __('Jika Anda memiliki pertanyaan, saran, atau ingin berkolaborasi, silakan hubungi kami melalui formulir di bawah ini atau email langsung ke <span class="font-semibold text-blue-700">admin@agenwawancara.com</span>.') !!}
                </p>
                <form class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">{{ __('Nama') }}</label>
                        <input type="text" class="input input-bordered w-full border-blue-200 text-black bg-blue-50"
                            placeholder="{{ __('Nama Anda') }}" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">{{ __('Email') }}</label>
                        <input type="email" class="input input-bordered w-full border-blue-200 text-black bg-blue-50"
                            placeholder="{{ __('Email Anda') }}" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-black mb-1">{{ __('Pesan') }}</label>
                        <textarea class="textarea textarea-bordered w-full border-blue-200 text-black bg-blue-50" rows="4"
                            placeholder="{{ __('Tulis pesan Anda...') }}" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-full font-semibold">{{ __('Kirim Pesan') }}</button>
                </form>
                <div class="mt-6 text-sm text-blue-500 text-center">
                    &copy; {{ date('Y') }} {{ config('app.name', 'Agen Wawancara Berbasis LLM') }}. {{ __('Semua hak dilindungi.') }}
                </div>
            </div>
        </div>
    </div>
@endsection
