@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="bg-white p-6 rounded shadow-sm">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">🧑‍💼 Profil Saya</h2>

        {{-- Jika mode edit aktif --}}
        @if(request()->query('edit') === 'true')
            <form action="{{ route('profile.update') }}" method="POST" class="space-y-4 text-sm text-gray-700">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block font-medium mb-1">Nama</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block font-medium mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center space-x-3">
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Simpan</button>
                    <a href="{{ route('profile.show') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded">Kembali</a>
                </div>
            </form>
        
        {{-- Jika hanya tampilan --}}
        @else
            <ul class="space-y-2 text-gray-700 text-sm">
                <li><strong>Nama:</strong> {{ $user->name }}</li>
                <li><strong>Email:</strong> {{ $user->email }}</li>
                <li><strong>Role:</strong> {{ $user->role }}</li>
            </ul>

            <div class="mt-6">
                <a href="{{ route('profile.edit', ['edit' => 'true']) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Edit Profil</a>
                <br></br>
                <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">← Kembali ke dashboard</a>
            </div>
        @endif
    </div>
</div>
@include('layouts.footer')
@endsection
