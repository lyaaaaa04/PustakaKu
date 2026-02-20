<x-guest-layout>
    <div class="flex flex-col lg:flex-row bg-white rounded-3xl shadow-lg overflow-hidden max-w-5xl mx-auto mt-10">
        <!-- Gambar -->
        <div class="w-full lg:w-1/2 h-60 lg:h-auto">
            <img src="{{ asset('images/login.png') }}"
                alt="To Do Image"
                class="w-full h-full object-cover object-center">
        </div>

        <!-- Form Login -->
        <div class="w-full lg:w-1/2 p-6 sm:p-10 flex flex-col justify-center">
            <h2 class="text-2xl font-bold mb-1 text-center lg:text-left">Selamat Datang Kembali!</h2>
            <p class="text-sm text-gray-600 mb-6 text-center lg:text-left">
                Lanjutkan eksplorasimu di <span class="text-green-900 font-semibold">PustakaKu</span>.
            </p>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <!-- Form -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">
                        Email<span class="text-red-500">*</span>
                    </label>
                    <x-text-input id="email" class="block mt-1 w-full" type="email" name="email"
                        :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <label for="password" class="block text-sm font-medium text-gray-700">
                        Password<span class="text-red-500">*</span>
                    </label>
                    <x-text-input id="password" class="block mt-1 w-full" type="password" name="password"
                        required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember Me -->
                <div class="block mt-4">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox"
                            class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800"
                            name="remember">
                        <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
                    </label>
                </div>

                <!-- Actions -->
                <div class="mb-6 text-right text-sm">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-gray-500 hover:text-gray-700 underline">Lupa password?</a>
                    @endif
                </div>

                <!-- Tombol Login -->
                <div>
                    <button type="submit"
                            class="w-full px-4 py-2 bg-[#75A47F] text-white rounded-md hover:bg-green-900">
                        Masuk
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
