@extends('layouts.logheader')

@section('contentlog')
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
                <h1 class="text-2xl font-bold text-black">Login</h1>
            </div>
            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-black" />
                    <x-text-input id="email" class="block mt-1 w-full border-blue-200 text-black bg-blue-50" type="email"
                        name="email" :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>
                <!-- Password -->
                <div>
                    <x-input-label for="password" :value="__('Password')" class="text-black" />
                    <x-text-input id="password" class="block mt-1 w-full border-blue-200 text-black bg-blue-50"
                        type="password" name="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>
                <!-- Remember Me -->
                <div class="block">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox"
                            class="rounded border-blue-200 text-blue-600 shadow-sm focus:ring-blue-500" name="remember">
                        <span class="ms-2 text-sm text-black">{{ __('Remember me') }}</span>
                    </label>
                </div>
                <div class="flex items-center justify-between mt-4">
                    <a href="{{ route('home') }}"
                        class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-medium">
                        <!-- Heroicon: ArrowLeft -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Kembali ke Beranda
                    </a>
                    <div>
                        @if (Route::has('password.request'))
                            <a class="underline text-sm text-blue-600 hover:text-blue-800 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                                href="{{ route('password.request') }}">
                                {{ __('Forgot your password?') }}
                            </a>
                        @endif
                        <x-primary-button class="ms-3">
                            {{ __('Log in') }}
                        </x-primary-button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection