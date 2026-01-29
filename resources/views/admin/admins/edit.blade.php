@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-gradient-to-b from-white via-blue-50 to-white py-8">
        <div class="site-container max-w-2xl mx-auto">
            <div class="mb-6">
                <a href="{{ route('admin.admins.index') }}" class="btn btn-ghost btn-sm gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    Kembali
                </a>
            </div>

            <div class="bg-white border border-blue-100 rounded-lg shadow-sm p-6 md:p-8">
                <h3 class="text-2xl font-semibold text-slate-900 mb-6">Edit Admin</h3>

                <form action="{{ route('admin.admins.update', $admin->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-4">
                        <div class="form-control w-full">
                            <label class="label">
                                <span class="label-text font-medium text-slate-700">Nama Lengkap</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name', $admin->name) }}"
                                class="input input-bordered w-full @error('name') input-error @enderror" required />
                            @error('name')
                                <span class="text-error text-xs mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-control w-full">
                            <label class="label">
                                <span class="label-text font-medium text-slate-700">Email</span>
                            </label>
                            <input type="email" name="email" value="{{ old('email', $admin->email) }}"
                                class="input input-bordered w-full @error('email') input-error @enderror" required />
                            @error('email')
                                <span class="text-error text-xs mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="divider">Ubah Password (Opsional)</div>

                        <div class="form-control w-full">
                            <label class="label">
                                <span class="label-text font-medium text-slate-700">Password Baru</span>
                            </label>
                            <input type="password" name="password"
                                class="input input-bordered w-full @error('password') input-error @enderror" />
                            <p class="text-xs text-slate-500 mt-1">Biarkan kosong jika tidak ingin mengganti password.</p>
                            @error('password')
                                <span class="text-error text-xs mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-control w-full">
                            <label class="label">
                                <span class="label-text font-medium text-slate-700">Konfirmasi Password Baru</span>
                            </label>
                            <input type="password" name="password_confirmation"
                                class="input input-bordered w-full" />
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
@endsection
