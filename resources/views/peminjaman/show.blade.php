@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="bg-white p-6 rounded shadow-sm">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">📄 Detail Peminjaman</h2>

        <ul class="space-y-2 text-gray-700 text-sm">
            <li><strong>Nama Peminjam:</strong> {{ $peminjaman->user->name }}</li>

            <li><strong>Judul Buku:</strong>
                <ul class="ml-4 list-disc">
                    @foreach ($peminjaman->buku as $buku)
                        <li>{{ $buku->judul }} <span class="text-gray-500">(Jumlah: {{ $buku->pivot->jumlah }})</span></li>
                    @endforeach
                </ul>
            </li>

            <li><strong>Tanggal Pinjam:</strong> {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y') }}</li>
            <li><strong>Tanggal Kembali:</strong> {{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d M Y') }}</li>
            <li><strong>Status:</strong> 
                <span class="inline-block px-2 py-1 rounded text-white 
                    {{ $peminjaman->status === 'dikembalikan' ? 'bg-green-600' : 'bg-yellow-500' }}">
                    {{ ucfirst($peminjaman->status) }}
                </span>
            </li>
        </ul>

        <div class="mt-4">
            <a href="{{ route('peminjaman.index') }}" class="text-blue-600 hover:underline">← Kembali ke daftar</a>
        </div>
    </div>
</div>
@include('layouts.footer')
@endsection
