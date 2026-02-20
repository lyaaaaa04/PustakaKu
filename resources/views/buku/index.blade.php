@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6 mb-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-semibold text-gray-800">📚 Daftar Buku</h1>
        @auth
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('buku.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow-sm transition">
                    + Tambah Buku
                </a>
            @endif
        @endauth
    </div>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full text-sm text-left border border-gray-200">
            <thead class="bg-gray-100 text-gray-700 uppercase">
                <tr>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Penulis</th>
                    <th class="px-4 py-3">Penerbit</th>
                    <th class="px-4 py-3">Tahun</th>
                    <th class="px-4 py-3">ISBN</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Stok</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($buku as $bk)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $bk->judul }}</td>
                    <td class="px-4 py-2">{{ $bk->penulis }}</td>
                    <td class="px-4 py-2">{{ $bk->penerbit }}</td>
                    <td class="px-4 py-2">{{ $bk->tahun_terbit }}</td>
                    <td class="px-4 py-2">{{ $bk->isbn }}</td>
                    <td class="px-4 py-2">{{ $bk->kategori }}</td>
                    <td class="px-4 py-2">{{ $bk->stok }}</td>
                    <td class="px-4 py-2 space-x-2">
                        <a href="{{ route('buku.show', $bk->id) }}" class="text-blue-600 hover:underline">Lihat</a>
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('buku.edit', $bk->id) }}" class="text-yellow-600 hover:underline">Edit</a>
                            <form action="{{ route('buku.destroy', $bk->id) }}" method="POST" class="inline">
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
