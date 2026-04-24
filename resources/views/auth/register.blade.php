<x-guest-layout>
    {{-- <form method="POST" action="{{ route('register') }}">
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
    </form> --}}


<div class="container mx-auto px-4 py-12 flex justify-center">
    <div class="w-full max-w-[500px] border border-black/10 rounded-[20px] p-8 md:p-10 shadow-sm">
        <h1 class="text-3xl font-black uppercase mb-2">Create Account</h1>
        <p class="text-black/60 mb-8">Join Shop.co for the best shopping experience.</p>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block font-bold mb-2 text-sm">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full bg-[#F0F0F0] px-5 py-4 rounded-full outline-none border-none focus:ring-1 focus:ring-black">
                @error('name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <input type="hidden" name="role" value="admin">
            <div>
                <label class="block font-bold mb-2 text-sm">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full bg-[#F0F0F0] px-5 py-4 rounded-full outline-none border-none focus:ring-1 focus:ring-black">
                @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block font-bold mb-2 text-sm">Password</label>
                <input type="password" name="password" required class="w-full bg-[#F0F0F0] px-5 py-4 rounded-full outline-none border-none focus:ring-1 focus:ring-black">
                @error('password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block font-bold mb-2 text-sm">Confirm Password</label>
                <input type="password" name="password_confirmation" required class="w-full bg-[#F0F0F0] px-5 py-4 rounded-full outline-none border-none focus:ring-1 focus:ring-black">
            </div>

            <button type="submit" class="w-full bg-black text-white py-4 rounded-full font-bold mt-4 hover:bg-black/90 transition-all">
                Create Account
            </button>

            <p class="text-center text-black/60 mt-6 text-sm">
                Already have an account? <a href="{{ route('login') }}" class="text-black font-bold border-b border-black">Login here</a>
            </p>
        </form>
    </div>
</div>
</x-guest-layout>
