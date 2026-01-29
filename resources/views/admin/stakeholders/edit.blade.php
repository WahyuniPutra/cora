@extends('layouts.public')

@section('content')
    <main class="min-h-screen bg-gradient-to-b from-white via-blue-50 to-white py-8">
        <div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow">

            <h3 class="text-xl font-semibold mb-6">Edit Stakeholder</h3>

            <form method="POST" action="{{ route('admin.stakeholders.update', $user->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="label">Nama</label>
                    <input type="text" name="name" class="input input-bordered w-full"
                        value="{{ old('name', $user->name) }}" required>
                    @error('name') <div class="text-error text-sm">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="label">Email</label>
                    <input type="email" name="email" class="input input-bordered w-full"
                        value="{{ old('email', $user->email) }}" required>
                    @error('email') <div class="text-error text-sm">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="label">Instansi</label>
                    <input type="text" name="institution" class="input input-bordered w-full"
                        value="{{ old('institution', $user->institution) }}">
                    @error('institution') <div class="text-error text-sm">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="label">Jabatan</label>
                    <input type="text" name="position" class="input input-bordered w-full"
                        value="{{ old('position', $user->position) }}">
                    @error('position') <div class="text-error text-sm">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="label">Tanggal Lahir</label>
                    <input type="date" name="date_of_birth" class="input input-bordered w-full"
                        value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}">
                    @error('date_of_birth') <div class="text-error text-sm">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label class="label">Pendidikan Terakhir</label>
                    <input type="text" name="education" class="input input-bordered w-full"
                        value="{{ old('education', $user->education) }}">
                    @error('education') <div class="text-error text-sm">{{ $message }}</div> @enderror
                </div>

                <div class="mb-6">
                    <label class="label">Password Baru (opsional)</label>
                    <input type="password" name="password" class="input input-bordered w-full">
                    <span class="text-xs text-slate-500">Kosongkan jika tidak diubah</span>
                    @error('password') <div class="text-error text-sm">{{ $message }}</div> @enderror
                </div>

                <div class="flex justify-between">
                    <a href="{{ route('admin.stakeholders.index') }}" class="btn btn-ghost">Kembali</a>
                    <button class="btn btn-primary">Update</button>
                </div>
            </form>

        </div>
    </main>
@endsection
