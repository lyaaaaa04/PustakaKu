@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-6 mb-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-semibold text-gray-800">🧑‍🎓 Daftar Siswa</h1>
        @auth
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('siswa.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow-sm transition">
                    + Tambah Siswa
                </a>
            @endif
        @endauth
    </div>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full text-sm text-left border border-gray-200">
            <thead class="bg-gray-100 text-gray-700 uppercase">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Nomor Induk Siswa</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($siswas as $siswa)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $siswa->user->name }}</td>
                    <td class="px-4 py-2">{{ $siswa->nis }}</td>
                    <td class="px-4 py-2 space-x-2">
                        <a href="{{ route('siswa.show', $siswa->id) }}" class="text-blue-600 hover:underline">Lihat</a>
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('siswa.edit', $siswa->id) }}" class="text-yellow-600 hover:underline">Edit</a>
                            <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Yakin ingin hapus?')" class="text-red-600 hover:underline">
                                    Hapus
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@include('layouts.footer')
@endsection
