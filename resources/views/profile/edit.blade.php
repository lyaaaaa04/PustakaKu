@extends('layouts.app')

@section('content')
@php
    $inputClasses = 'w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring focus:border-green-400';
@endphp

<div class="container mx-auto px-4 py-6">
    <h2 class="text-2xl font-semibold text-gray-800 mb-4">✍️ Edit Profil</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" class="space-y-4 bg-white p-6 rounded shadow">
        @csrf
        @method('PATCH')

        <div>
            <label for="name" class="block mb-1 font-medium text-gray-700">Nama</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                class="{{ $inputClasses }}" required>
            @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block mb-1 font-medium text-gray-700">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                class="{{ $inputClasses }}" required>
            @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="block mb-1 font-medium text-gray-700">Password Baru (opsional)</label>
            <input type="password" name="password" id="password"
                class="{{ $inputClasses }}">
            @error('password') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block mb-1 font-medium text-gray-700">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation"
                class="{{ $inputClasses }}">
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('profile.show') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded">
                Kembali
            </a>
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@include('layouts.footer')
@endsection
