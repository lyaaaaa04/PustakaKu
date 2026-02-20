<x-guest-layout>
    <h1 class="text-2xl font-bold text-center mb-6">Pendaftaran Akun PustakaKu</h1>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block font-medium text-sm text-gray-700">
                Nama Lengkap <span class="text-red-500">*</span>
            </label>
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <label for="email" class="block font-medium text-sm text-gray-700">
                Email <span class="text-red-500">*</span>
            </label>
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <label for="password" class="block font-medium text-sm text-gray-700">
                Password <span class="text-red-500">*</span>
            </label>
            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <label for="password_confirmation" class="block font-medium text-sm text-gray-700">
                Konfirmasi Password <span class="text-red-500">*</span>
            </label>
            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Role -->
        <div class="mt-4">
            <label for="role" class="block font-medium text-sm text-gray-700">
                Role <span class="text-red-500">*</span>
            </label>
            <select name="role" id="role" required class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">- Pilih Role -</option>
                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="anggota" {{ old('role') == 'anggota' ? 'selected' : '' }}>Anggota</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>


        <!-- Checkbox Syarat -->
            <div class="my-6 flex items-start">
                <input id="terms" name="terms" type="checkbox" required
                       class="h-4 w-4 mt-1 text-indigo-600 border-gray-300 rounded" />
                <label for="terms" class="ml-2 block text-sm text-gray-600">
                    Saya menyetujui syarat dan ketentuan serta kebijakan privasi <span class="text-red-500">*</span>
                </label>
                <x-input-error :messages="$errors->get('terms')" class="mt-2" />
            </div>

            <!-- Tombol Daftar -->
            <div class="mb-4">
                <button type="submit"
                        class="w-full px-4 py-2 bg-[#75A47F] text-white rounded-md hover:bg-green-900">
                    Daftarkan Akun
                </button>
            </div>

            <!-- Link ke Login -->
            <p class="text-center text-sm text-gray-600">
                Sudah memiliki akun? <a href="{{ route('login') }}" class="text-green-900 font-medium hover:underline">Masuk disini</a>
            </p>
        </form>
    </div>
    </form>
</x-guest-layout>
