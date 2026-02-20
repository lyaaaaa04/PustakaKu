@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 my-6 space-y-10">

    @if(Auth::user()->role === 'admin')
        <div>
            <h2 class="text-2xl font-semibold text-gray-800 mb-4 mt-8">📕 Buku Belum Dikembalikan</h2>

            @if(session('success'))
                <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-2 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-x-auto bg-white shadow rounded-lg">
                <table class="min-w-full text-sm text-left border border-gray-200">
                    <thead class="bg-gray-100 text-gray-700 uppercase">
                        <tr>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Judul Buku</th>
                            <th class="px-4 py-3">Tanggal Pinjam</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($peminjamans as $pinjam)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2">{{ $pinjam->user->name }}</td>
                            <td class="px-4 py-2">
                                {{ $pinjam->detail_peminjamans->pluck('buku.judul')->join(', ') }}
                            </td>
                            <td class="px-4 py-2">{{ $pinjam->tanggal_pinjam }}</td>
                            <td class="px-4 py-2">
                                <form action="{{ route('pengembalian.update', $pinjam->id) }}" method="POST" onsubmit="return confirm('Yakin ingin mengembalikan buku ini?')">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
                                        Kembalikan
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Riwayat Pengembalian --}}
    <div>
        <h2 class="text-2xl font-semibold text-gray-800 mb-4">📄 Riwayat Pengembalian</h2>
        <div class="overflow-x-auto bg-white shadow rounded-lg">
            <table class="min-w-full text-sm text-left border border-gray-200">
                <thead class="bg-gray-100 text-gray-700 uppercase">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Judul Buku</th>
                        <th class="px-4 py-3">Tanggal Pinjam</th>
                        <th class="px-4 py-3">Tanggal Kembali</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($riwayatPengembalian as $riwayat)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $riwayat->user->name }}</td>
                        <td class="px-4 py-2">
                            {{ $riwayat->detail_peminjamans->pluck('buku.judul')->join(', ') }}
                        </td>
                        <td class="px-4 py-2">{{ $riwayat->tanggal_pinjam }}</td>
                        <td class="px-4 py-2">{{ $riwayat->tanggal_kembali }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@include('layouts.footer')
@endsection
