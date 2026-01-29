@extends('layouts.public')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-b from-white via-blue-100 to-white py-10">
        <div class="w-full max-w-md mx-auto bg-white border border-blue-200 rounded-2xl shadow-lg p-8">
            <div class="flex flex-col items-center mb-6">
                <div
                    class="w-12 h-12 rounded-lg flex items-center justify-center bg-blue-600 text-white font-semibold shadow mb-2">
                    <!-- Heroicon: LockClosed -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 11V7a4 4 0 118 0v4m-8 0h8m-8 0v4m8-4v4m-8 0h8" />
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-black">Login Stakeholder</h1>
            </div>
            @if (session('success'))
                <div class="alert alert-success mb-4">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-error mb-4">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('stakeholder.login') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-black mb-1">Email</label>
                    <input type="email" name="email"
                        class="input input-bordered w-full border-blue-200 text-black bg-blue-50" required autofocus>
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-black mb-1">Password</label>
                    <input type="password" name="password"
                        class="input input-bordered w-full border-blue-200 text-black bg-blue-50" required>
                </div>
                <button type="submit" class="btn btn-primary w-full font-semibold">Login</button>
                <div class="text-center mt-3">
                    <a href="{{ route('home') }}"
                        class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-medium">
                        <!-- Heroicon: ArrowLeft -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Kembali ke Beranda
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection