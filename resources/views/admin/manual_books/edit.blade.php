@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-gradient-to-b from-white via-blue-50 to-white py-8">
        <div class="site-container max-w-3xl mx-auto">

            {{-- Top bar --}}
            <div class="flex items-center justify-between gap-4 mb-6">
                <div>
                    <h3 class="text-2xl font-bold text-slate-900">Edit Manual Book</h3>
                    <p class="text-sm text-slate-500">Ubah detail judul, tautan Google Drive, atau status aktif</p>
                </div>

                <a href="{{ route('admin.manual-books.index') }}" class="btn btn-outline btn-sm gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
            </div>

            {{-- Error Alerts --}}
            @if ($errors->any())
                <div class="alert alert-error shadow-lg mb-6">
                    <div class="flex flex-col gap-1">
                        <div class="font-bold">Terjadi kesalahan input:</div>
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- Form Card --}}
            <div class="bg-white rounded-2xl border border-blue-100 shadow-sm overflow-hidden">
                <form method="POST" action="{{ route('admin.manual-books.update', $manualBook) }}" class="p-6 md:p-8 space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="title" class="block text-sm font-semibold text-slate-700 mb-2">
                            Judul Manual Book <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="title" 
                            name="title" 
                            value="{{ old('title', $manualBook->title) }}"
                            placeholder="Contoh: Manual Book CORA"
                            class="input input-bordered w-full border-blue-200 focus:border-blue-500 bg-blue-50/30 text-slate-800 @error('title') border-red-500 @enderror"
                            required
                        />
                    </div>

                    <div>
                        <label for="drive_url" class="block text-sm font-semibold text-slate-700 mb-2">
                            Link Google Drive (URL) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                </svg>
                            </div>
                            <input 
                                type="url" 
                                id="drive_url" 
                                name="drive_url" 
                                value="{{ old('drive_url', $manualBook->drive_url) }}"
                                placeholder="https://drive.google.com/file/d/.../view"
                                class="input input-bordered w-full pl-10 border-blue-200 focus:border-blue-500 bg-blue-50/30 text-slate-800 @error('drive_url') border-red-500 @enderror"
                                required
                            />
                        </div>
                        <p class="text-xs text-slate-500 mt-1">
                            Pastikan hak akses link Google Drive diatur ke <em>"Anyone with the link can view"</em>.
                        </p>
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">
                            Keterangan / Deskripsi (Opsional)
                        </label>
                        <textarea 
                            id="description" 
                            name="description" 
                            rows="3"
                            placeholder="Deskripsi singkat mengenai isi buku panduan..."
                            class="textarea textarea-bordered w-full border-blue-200 focus:border-blue-500 bg-blue-50/30 text-slate-800"
                        >{{ old('description', $manualBook->description) }}</textarea>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                        <div>
                            <div class="font-semibold text-slate-800">Status Visibilitas Tombol di Header</div>
                            <div class="text-xs text-slate-500">Jika diaktifkan (ON), tombol akan langsung muncul di header website.</div>
                        </div>
                        <label class="cursor-pointer label gap-3">
                            <span class="label-text font-medium text-slate-700">Aktifkan (ON)</span>
                            <input type="checkbox" name="is_active" value="1" class="toggle toggle-primary" {{ old('is_active', $manualBook->is_active) ? 'checked' : '' }} />
                        </label>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <a href="{{ route('admin.manual-books.index') }}" class="btn btn-ghost">Batal</a>
                        <button type="submit" class="btn btn-primary px-6 font-semibold gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </main>
@endsection
