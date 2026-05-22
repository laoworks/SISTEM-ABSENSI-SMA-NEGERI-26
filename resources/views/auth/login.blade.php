<x-guest-layout>
    <div class="mb-6 text-center">
        <div class="flex justify-center mb-4">
            @php
                $logo = App\Helpers\Helper::logo();
            @endphp
            @if($logo)
                <img src="{{ $logo }}" alt="Logo" class="h-16">
            @else
                <div class="flex items-center justify-center w-16 h-16 mx-auto bg-blue-600 rounded-2xl">
                    <span class="text-3xl text-white">📸</span>
                </div>
            @endif
        </div>
        <h2 class="text-2xl font-bold text-gray-900">Selamat Datang</h2>
        <p class="mt-1 text-sm text-gray-600">Silakan login untuk melanjutkan</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block w-full mt-1" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="guru@absensi.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block w-full mt-1"
                            type="password"
                            name="password"
                            required autocomplete="current-password"
                            placeholder="********" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="text-indigo-600 border-gray-300 rounded shadow-sm focus:ring-indigo-500" name="remember">
                <span class="text-sm text-gray-600 ms-2">{{ __('Remember me') }}</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-gray-600 underline rounded-md hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Lupa password?') }}
                </a>
            @endif
        </div>

        <div class="mt-6">
            <x-primary-button class="justify-center w-full">
                {{ __('Login') }}
            </x-primary-button>
        </div>
    </form>


</x-guest-layout>
