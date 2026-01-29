@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-gradient-to-b from-white via-blue-50 to-white py-8">
        <div class="site-container max-w-xl mx-auto">
            <div class="mb-6 flex items-center gap-3">
                {{-- Heroicon: PlusCircle --}}
                <svg aria-hidden="true" class="w-6 h-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <h1 class="text-2xl font-semibold text-slate-900">Buat Project Baru</h1>
            </div>

            {{-- Error --}}
            @if ($errors->any())
                <div class="alert alert-error mb-4">
                    <div class="flex items-start gap-3">
                        {{-- Heroicon: Exclamation --}}
                        <svg aria-hidden="true" class="w-5 h-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.29 3.86L3.9 14.0A2 2 0 005.74 18h12.52a2 2 0 001.85-2.99L13.71 3.86a2 2 0 00-3.42 0z" />
                        </svg>
                        <div class="prose-sm">
                            {{ $errors->first() }}
                        </div>
                    </div>
                </div>
            @endif

            <form action="{{ route('admin.projects.store') }}" method="POST" class="space-y-4" novalidate>
                @csrf

                {{-- Judul --}}
                <div>
                    <label for="name" class="label">
                        <span class="label-text text-sm font-medium text-slate-700">Judul Project</span>
                    </label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required
                        class="input input-bordered input-primary w-full" placeholder="Masukkan judul project" />
                </div>


                <div>
                    <label for="description" class="label">
                        <span class="label-text text-sm font-medium text-slate-700">Deskripsi</span>
                    </label>
                    <textarea id="description" name="description" rows="4"
                        class="textarea textarea-bordered textarea-primary w-full"
                        placeholder="Deskripsi singkat proyek">{{ old('description') }}</textarea>
                </div>



                <div class="flex items-center gap-3">
                    <button type="submit" class="btn btn-primary flex items-center gap-2">
                        <svg aria-hidden="true" class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 5v14a2 2 0 002 2h10a2 2 0 002-2V7.5L16.5 3H7a2 2 0 00-2 2z" />
                        </svg>
                        Simpan
                    </button>

                    <a href="{{ route('admin.projects.index') }}" class="btn btn-outline btn-secondary">
                        {{-- Heroicon: ArrowLeft --}}
                        <svg aria-hidden="true" class="w-4 h-4 -ml-1" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </main>


@endsection