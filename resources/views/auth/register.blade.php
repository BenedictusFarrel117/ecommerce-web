<x-guest-layout>
    <div class="px-7 py-8 bg-white text-gray-900 shadow-2xl rounded-2xl">
        <h2 class="text-center text-lg font-bold tracking-widest uppercase mb-5" style="color: #4d0400;">
            Register
        </h2>

        <form method="POST" action="{{ route('register') }}" autocomplete="off">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-semibold text-gray-800 mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="off"
                    class="block w-full rounded-lg border border-gray-300 px-3.5 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#4d0400] focus:border-[#4d0400]" />
                <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
            </div>

            <!-- Username -->
            <div class="mt-4">
                <label for="username" class="block text-sm font-semibold text-gray-800 mb-1">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required autocomplete="off"
                    class="block w-full rounded-lg border border-gray-300 px-3.5 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#4d0400] focus:border-[#4d0400]" />
                <x-input-error :messages="$errors->get('username')" class="mt-1.5" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <label for="password" class="block text-sm font-semibold text-gray-800 mb-1">Password</label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                    class="block w-full rounded-lg border border-gray-300 px-3.5 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#4d0400] focus:border-[#4d0400]" />
                <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-800 mb-1">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                    class="block w-full rounded-lg border border-gray-300 px-3.5 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#4d0400] focus:border-[#4d0400]" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
            </div>

            <!-- Tombol Register -->
            <div class="mt-6">
                <button type="submit"
                    class="w-full py-2.5 rounded-full font-bold tracking-wider uppercase text-sm transition hover:opacity-90"
                    style="background-color: #4d0400; color: #f5ebd6;">
                    Register
                </button>
            </div>

            <!-- Link Kembali ke Login -->
            <p class="mt-5 text-sm text-center text-gray-600">
                Already have an account?
                <a href="{{ route('login') }}" class="font-bold underline hover:opacity-80" style="color: #4d0400;">
                    Login
                </a>
            </p>
        </form>
    </div>
</x-guest-layout>
