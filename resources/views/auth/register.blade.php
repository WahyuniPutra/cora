<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Institution -->
        <div class="mt-4">
            <x-input-label for="institution" :value="__('Institution')" />
            <x-text-input id="institution" class="block mt-1 w-full" type="text" name="institution" :value="old('institution')" required />
            <x-input-error :messages="$errors->get('institution')" class="mt-2" />
        </div>

        <!-- Position -->
        <div class="mt-4">
            <x-input-label for="position" :value="__('Position')" />
            <x-text-input id="position" class="block mt-1 w-full" type="text" name="position" :value="old('position')" required />
            <x-input-error :messages="$errors->get('position')" class="mt-2" />
        </div>

        <!-- Date of Birth -->
        <div class="mt-4">
            <x-input-label for="date_of_birth" :value="__('Date of Birth')" />
            <x-text-input id="date_of_birth" class="block mt-1 w-full" type="date" name="date_of_birth" :value="old('date_of_birth')" required />
            <x-input-error :messages="$errors->get('date_of_birth')" class="mt-2" />
        </div>

        <!-- Gender -->
        <div class="mt-4">
            <x-input-label for="gender" :value="__('Gender')" />
            <select id="gender" name="gender" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                <option value="">Select Gender</option>
                <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
            </select>
            <x-input-error :messages="$errors->get('gender')" class="mt-2" />
        </div>

        <!-- Education -->
        <div class="mt-4">
            <x-input-label for="education" :value="__('Latest Education')" />
            <x-text-input id="education" class="block mt-1 w-full" type="text" name="education" :value="old('education')" placeholder="e.g. S1 Teknik Informatika" required />
            <x-input-error :messages="$errors->get('education')" class="mt-2" />
        </div>

        <!-- Work Status -->
        <div class="mt-4">
            <x-input-label for="work_status" :value="__('Work Status')" />
            <x-text-input id="work_status" class="block mt-1 w-full" type="text" name="work_status" :value="old('work_status')" placeholder="e.g. Full-time, Part-time, Freelance" required />
            <x-input-error :messages="$errors->get('work_status')" class="mt-2" />
        </div>

        <!-- Geographic Location -->
        <div class="mt-4">
            <x-input-label for="geographic_location" :value="__('Geographic Location')" />
            <select id="geographic_location" name="geographic_location" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                <option value="">Pilih Lokasi</option>
                <option value="Urban (Perkotaan)" {{ old('geographic_location') == 'Urban (Perkotaan)' ? 'selected' : '' }}>Urban (Perkotaan)</option>
                <option value="Suburban (Pinggiran Kota)" {{ old('geographic_location') == 'Suburban (Pinggiran Kota)' ? 'selected' : '' }}>Suburban (Pinggiran Kota)</option>
                <option value="Rural (Pedesaan/Remote)" {{ old('geographic_location') == 'Rural (Pedesaan/Remote)' ? 'selected' : '' }}>Rural (Pedesaan/Remote)</option>
            </select>
            <x-input-error :messages="$errors->get('geographic_location')" class="mt-2" />
        </div>

        <!-- Family Environment -->
        <div class="mt-4">
            <x-input-label for="family_environment" :value="__('Family Environment')" />
            <x-text-input id="family_environment" class="block mt-1 w-full" type="text" name="family_environment" :value="old('family_environment')" placeholder="e.g. Single, Married with 2 kids" required />
            <x-input-error :messages="$errors->get('family_environment')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
