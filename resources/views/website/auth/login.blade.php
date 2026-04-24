<x-guest-layout>

<div class="container mx-auto px-4 py-12 flex justify-center">
    <div class="w-full max-w-[500px] border border-black/10 rounded-[20px] p-8 md:p-10 shadow-sm">
        <h1 class="text-3xl font-black uppercase mb-2">Login</h1>
        <p class="text-black/60 mb-8">Enter your details to access your account.</p>

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf
<input type="hidden" name="loginDestination" value="customer-login-form">





            <div>
                <label class="block font-bold mb-2">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full bg-[#F0F0F0] px-5 py-4 rounded-full outline-none border-none focus:ring-1 focus:ring-black">
                @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <div class="flex justify-between items-center mb-2">
                    <label class="font-bold">Password</label>
                    <a href="{{ route('password.request') }}" class="text-sm text-black/40 hover:text-black">Forgot Password?</a>
                </div>
                <input type="password" name="password" required
                       class="w-full bg-[#F0F0F0] px-5 py-4 rounded-full outline-none border-none focus:ring-1 focus:ring-black">
            </div>

            <button type="submit" class="w-full bg-black text-white py-4 rounded-full font-bold mt-4 hover:bg-black/90 active:scale-95 transition-all">
                Login
            </button>

            <p class="text-center text-black/60 mt-6">
                Don't have an account? <a href="{{ route('register') }}" class="text-black font-bold border-b border-black">Sign Up</a>
            </p>
        </form>
    </div>
</div>
    {{-- <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form> --}}
</x-guest-layout>
