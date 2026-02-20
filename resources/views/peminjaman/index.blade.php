@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 my-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-semibold text-gray-800">🏷️ Daftar Peminjaman</h1>
        <a href="{{ route('peminjaman.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow-sm transition">
           + Tambah Peminjaman
        </a>
    </div>

    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full text-sm text-left border border-gray-200">
            <thead class="bg-gray-100 text-gray-700 uppercase">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Nama Peminjam</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Judul Buku</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Tanggal Pinjam</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Tanggal Kembali</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Status</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($peminjamans as $pinjam)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-2">{{ $pinjam->user->name }}</td>
                    <td class="px-4 py-2">
                        @foreach ($pinjam->buku as $buku)
                            • {{ $buku->judul }} ({{ $buku->pivot->jumlah }})<br>
                        @endforeach
                    </td>
                    <td class="px-4 py-2">{{ $pinjam->tanggal_pinjam }}</td>
                    <td class="px-4 py-2">{{ $pinjam->tanggal_kembali ?? '-' }}</td>
                    <td class="px-4 py-2">
                        <span class="inline-block px-2 py-1 text-xs rounded {{ $pinjam->status === 'Dikembalikan' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ $pinjam->status }}
                        </span>
                    </td>
                    <td class="px-4 py-2 space-x-2">
                        <a href="{{ route('peminjaman.show', $pinjam->id) }}" class="text-blue-600 hover:underline">Lihat</a>
                        @if(Auth::user()->role === 'admin')
                        <a href="{{ route('peminjaman.edit', $pinjam->id) }}" class="text-yellow-600 hover:underline">Edit</a>
                        <form action="{{ route('peminjaman.destroy', $pinjam->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin ingin hapus?')" class="text-red-600 hover:underline">Hapus</button>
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
