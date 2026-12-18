<x-guest-layout>
    <div class="px-7 py-8 bg-white text-gray-900 shadow-2xl rounded-2xl">
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" autocomplete="off">
            @csrf

            <!-- Username -->
            <div>
                <label for="username" class="block text-sm font-semibold text-gray-800 mb-1">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus
                    autocomplete="off"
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

            <!-- Tombol Login -->
            <div class="mt-6">
                <button type="submit"
                    class="w-full py-2.5 rounded-full font-bold tracking-wider uppercase text-sm transition hover:opacity-90"
                    style="background-color: #4d0400; color: #f5ebd6;">
                    Login
                </button>
            </div>

            <!-- Link Register -->
            <p class="mt-5 text-sm text-center text-gray-600">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-bold underline hover:opacity-80" style="color: #4d0400;">
                    Register
                </a>
            </p>
        </form>
    </div>
</x-guest-layout>