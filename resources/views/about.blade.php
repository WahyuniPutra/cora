@extends('layouts.public')

@section('content')
    <div class="min-h-screen flex items-center bg-gradient-to-b from-white via-blue-100 to-white py-10">
        <div class="site-container max-w-2xl mx-auto">
            <div class="bg-white border border-blue-200 rounded-2xl shadow-lg p-8">
                <div class="flex items-center gap-3 mb-6">
                    <div
                        class="w-12 h-12 rounded-lg flex items-center justify-center bg-blue-600 text-white font-semibold shadow">
                        <!-- Heroicon: InformationCircle -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M12 20a8 8 0 100-16 8 8 0 000 16z" />
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold text-black">{{ __('Tentang Agen Wawancara Digital') }}</h1>
                </div>
                <p class="text-black text-base mb-4">
                    {!! __('<span class="font-semibold text-blue-700">Agen Wawancara Digital</span> adalah platform wawancara cerdas berbasis <span class="font-semibold">Laravel 10</span> dan <span class="font-semibold">LLM (Gemini)</span> yang membantu analis, peneliti, dan pengembang menggali kebutuhan perangkat lunak secara otomatis, terstruktur, dan terdokumentasi.') !!}
                </p>
                <ul class="list-disc pl-5 text-black mb-4">
                    <li>{{ __('Pertanyaan adaptif sesuai jawaban stakeholder') }}</li>
                    <li>{{ __('Jejak wawancara tersimpan rapi untuk analisis lanjutan') }}</li>
                    <li>{{ __('Akses berbasis tiket untuk menjaga kerahasiaan dan konteks proyek') }}</li>
                </ul>
                <p class="text-black text-base mb-2">
                    {{ __('Platform ini dirancang agar proses wawancara menjadi lebih efisien, mudah, dan dapat diakses oleh berbagai pihak yang terlibat dalam pengembangan perangkat lunak.') }}
                </p>
                <div class="mt-6 text-sm text-blue-500">
                    &copy; {{ date('Y') }} {{ config('app.name', 'Agen Wawancara Berbasis LLM') }}. {{ __('Semua hak dilindungi.') }}
                </div>
            </div>
        </div>
    </div>
@endsection
