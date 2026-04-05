@extends('layouts.public')

@section('content')
<main class="min-h-screen bg-base-200 py-10">
    <div class="container mx-auto px-4 max-w-5xl">
        
        {{-- Header Section --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-base-content">Pengaturan Profil</h1>
            <p class="text-base-content/70 mt-1">Kelola informasi pribadi, keamanan, dan preferensi akun Anda.</p>
        </div>

        @if(session('success'))
            <div role="alert" class="alert alert-success shadow-sm mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Sidebar: Profile Card --}}
            <div class="lg:col-span-1">
                <div class="card bg-base-100 shadow-xl border border-base-200">
                    <div class="card-body items-center text-center p-8">
                        <div class="avatar placeholder mb-4">
                            <div class="w-32 rounded-full ring ring-primary ring-offset-base-100 ring-offset-2 overflow-hidden">
                                @if($user->avatar)
                                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="object-cover w-full h-full" />
                                @else
                                    <div class="bg-neutral text-neutral-content w-full h-full flex items-center justify-center">
                                        <span class="text-4xl font-bold">{{ substr($user->name, 0, 1) }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <h2 class="card-title text-2xl">{{ $user->name }}</h2>
                        <p class="text-sm text-base-content/60">{{ $user->email }}</p>
                        
                        <div class="flex flex-wrap gap-2 justify-center mt-4">
                            <div class="badge badge-primary badge-outline">{{ ucfirst($user->role) }}</div>
                            @if($user->institution)
                                <div class="badge badge-secondary badge-outline">{{ $user->institution }}</div>
                            @endif
                        </div>

                        <div class="divider my-6"></div>

                        <div class="w-full text-left space-y-3 text-sm">
                            <div class="flex justify-between items-center">
                                <span class="text-base-content/60">Bergabung</span>
                                <span class="font-medium">{{ $user->created_at->format('d M Y') }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-base-content/60">Email</span>
                                @if($user->email_verified_at)
                                    <span class="badge badge-success badge-xs gap-1 pl-2 pr-2 h-5 text-white">Terverifikasi</span>
                                @else
                                    <span class="badge badge-warning badge-xs gap-1 pl-2 pr-2 h-5 text-white">Belum</span>
                                @endif
                            </div>
                            @if($user->position)
                                <div class="flex justify-between items-center">
                                    <span class="text-base-content/60">Pekerjaan</span>
                                    <span class="font-medium">{{ $user->position }}</span>
                                </div>
                            @endif
                            @if($user->work_status)
                                <div class="flex justify-between items-center">
                                    <span class="text-base-content/60">Status Kerja</span>
                                    <span class="font-medium">{{ $user->work_status }}</span>
                                </div>
                            @endif
                            @if($user->age)
                                <div class="flex justify-between items-center">
                                    <span class="text-base-content/60">Umur</span>
                                    <span class="font-medium">{{ $user->age }} Tahun</span>
                                </div>
                            @endif
                            @if($user->gender)
                                <div class="flex justify-between items-center">
                                    <span class="text-base-content/60">Gender</span>
                                    <span class="font-medium">{{ $user->gender === 'Male' ? 'Laki-laki' : ($user->gender === 'Female' ? 'Perempuan' : $user->gender) }}</span>
                                </div>
                            @endif
                            @if($user->education)
                                <div class="flex justify-between items-center">
                                    <span class="text-base-content/60">Pendidikan</span>
                                    <span class="font-medium">{{ $user->education }}</span>
                                </div>
                            @endif
                            @if($user->geographic_location)
                                <div class="flex justify-between items-center">
                                    <span class="text-base-content/60">Lokasi</span>
                                    <span class="font-medium">{{ $user->geographic_location }}</span>
                                </div>
                            @endif
                            @if($user->family_environment)
                                <div class="flex justify-between items-center">
                                    <span class="text-base-content/60">Lingkungan</span>
                                    <span class="font-medium">{{ $user->family_environment }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between items-center">
                                <span class="text-base-content/60">Status</span>
                                <span class="badge badge-success badge-xs gap-1 pl-2 pr-2 h-5 text-white">Aktif</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Main Content: Edit Form --}}
            <div class="lg:col-span-2">
                <div class="card bg-base-100 shadow-xl border border-base-200">
                    <div class="card-body p-8">
                        <h2 class="card-title text-xl mb-6 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-primary">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                            </svg>
                            Edit Informasi
                        </h2>
                        
                        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
                            @csrf

                            {{-- Avatar Input --}}
                            <div class="form-control w-full">
                                <label class="label">
                                    <span class="label-text font-medium">Foto Profil</span>
                                    <span class="label-text-alt">Max 2MB</span>
                                </label>
                                <input type="file" name="avatar" class="file-input file-input-bordered file-input-primary w-full" accept="image/*" />
                                @error('avatar')
                                    <div class="text-error text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                {{-- Name --}}
                                <div class="form-control w-full">
                                    <label class="label">
                                        <span class="label-text font-medium">Nama Lengkap</span>
                                    </label>
                                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="input input-bordered w-full focus:input-primary" required />
                                    @error('name')
                                        <div class="text-error text-sm mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Email --}}
                                <div class="form-control w-full">
                                    <label class="label">
                                        <span class="label-text font-medium">Email</span>
                                    </label>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="input input-bordered w-full focus:input-primary" required />
                                    @error('email')
                                        <div class="text-error text-sm mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                {{-- Institution --}}
                                <div class="form-control w-full">
                                    <label class="label">
                                        <span class="label-text font-medium">Mitra</span>
                                    </label>
                                    <input type="text" name="institution" value="{{ old('institution', $user->institution) }}" class="input input-bordered w-full focus:input-primary" placeholder="Contoh: Dinas Pertanian, Kelompok Tani, atau Masyarakat Umum" />
                                    @error('institution')
                                        <div class="text-error text-sm mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Position --}}
                                <div class="form-control w-full">
                                    <label class="label">
                                        <span class="label-text font-medium">Pekerjaan</span>
                                    </label>
                                    <input type="text" name="position" value="{{ old('position', $user->position) }}" class="input input-bordered w-full focus:input-primary" placeholder="Contoh: Kepala Dinas, Petani, Warga, atau Staff Admin" />
                                    @error('position')
                                        <div class="text-error text-sm mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                {{-- Date of Birth --}}
                                <div class="form-control w-full">
                                    <label class="label">
                                        <span class="label-text font-medium">Tanggal Lahir</span>
                                    </label>
                                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}" class="input input-bordered w-full focus:input-primary" />
                                    @error('date_of_birth')
                                        <div class="text-error text-sm mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Education --}}
                                <div class="form-control w-full">
                                    <label class="label">
                                        <span class="label-text font-medium">Pendidikan Terakhir</span>
                                    </label>
                                    <input type="text" name="education" value="{{ old('education', $user->education) }}" class="input input-bordered w-full focus:input-primary" placeholder="Contoh: S1 Administrasi Negara" />
                                    @error('education')
                                        <div class="text-error text-sm mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="form-control w-full">
                                    <label class="label">
                                        <span class="label-text font-medium">Gender</span>
                                    </label>
                                    <select name="gender" class="select select-bordered w-full focus:select-primary">
                                        <option value="" @selected(old('gender', $user->gender) === null || old('gender', $user->gender) === '')>-</option>
                                        <option value="Male" @selected(old('gender', $user->gender) === 'Male')>Laki-laki</option>
                                        <option value="Female" @selected(old('gender', $user->gender) === 'Female')>Perempuan</option>
                                    </select>
                                    @error('gender')
                                        <div class="text-error text-sm mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-control w-full">
                                    <label class="label">
                                        <span class="label-text font-medium">Status Pekerjaan</span>
                                    </label>
                                    <input type="text" name="work_status" value="{{ old('work_status', $user->work_status) }}" class="input input-bordered w-full focus:input-primary" placeholder="Contoh: PNS, Wiraswasta, Mahasiswa, Ibu Rumah Tangga" />
                                    @error('work_status')
                                        <div class="text-error text-sm mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="form-control w-full">
                                    <label class="label">
                                        <span class="label-text font-medium">Lokasi Geografis</span>
                                    </label>
                                    <select name="geographic_location" class="select select-bordered w-full focus:select-primary">
                                        <option value="" @selected(old('geographic_location', $user->geographic_location) === null || old('geographic_location', $user->geographic_location) === '')>-</option>
                                        <option value="Urban (Perkotaan)" @selected(old('geographic_location', $user->geographic_location) === 'Urban (Perkotaan)')>Urban (Perkotaan)</option>
                                        <option value="Suburban (Pinggiran Kota)" @selected(old('geographic_location', $user->geographic_location) === 'Suburban (Pinggiran Kota)')>Suburban (Pinggiran Kota)</option>
                                        <option value="Rural (Pedesaan/Remote)" @selected(old('geographic_location', $user->geographic_location) === 'Rural (Pedesaan/Remote)')>Rural (Pedesaan/Remote)</option>
                                    </select>
                                    @error('geographic_location')
                                        <div class="text-error text-sm mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-control w-full">
                                    <label class="label">
                                        <span class="label-text font-medium">Lingkungan Keluarga</span>
                                    </label>
                                    <input type="text" name="family_environment" value="{{ old('family_environment', $user->family_environment) }}" class="input input-bordered w-full focus:input-primary" placeholder="Contoh: Tinggal dengan keluarga besar, mandiri, atau campuran" />
                                    @error('family_environment')
                                        <div class="text-error text-sm mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="divider">Keamanan</div>

                            <div class="alert alert-info shadow-sm text-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="stroke-current shrink-0 w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 2a10 10 0 100 20 10 10 0 000-20z"></path></svg>
                                <span>Kosongkan kolom password jika tidak ingin mengubah password saat ini.</span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                {{-- Password --}}
                                <div class="form-control w-full">
                                    <label class="label">
                                        <span class="label-text font-medium">Password Baru</span>
                                    </label>
                                    <input type="password" name="password" class="input input-bordered w-full focus:input-primary" autocomplete="new-password" />
                                    @error('password')
                                        <div class="text-error text-sm mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Confirm Password --}}
                                <div class="form-control w-full">
                                    <label class="label">
                                        <span class="label-text font-medium">Konfirmasi Password</span>
                                    </label>
                                    <input type="password" name="password_confirmation" class="input input-bordered w-full focus:input-primary" autocomplete="new-password" />
                                </div>
                            </div>

                            <div class="card-actions justify-end mt-4">
                                <a href="{{ url()->previous() }}" class="btn btn-ghost">Batal</a>
                                <button type="submit" class="btn btn-primary px-8">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
