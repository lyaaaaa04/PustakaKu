@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="bg-white p-6 rounded shadow-sm">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">📘 Detail Buku</h2>
        <ul class="space-y-2 text-gray-700 text-sm">
            <li><strong>Judul:</strong> {{ $buku->judul }}</li>
            <li><strong>Penulis:</strong> {{ $buku->penulis }}</li>
            <li><strong>Penerbit:</strong> {{ $buku->penerbit }}</li>
            <li><strong>Tahun Terbit:</strong> {{ $buku->tahun_terbit }}</li>
            <li><strong>ISBN:</strong> {{ $buku->isbn }}</li>
            <li><strong>Kategori:</strong> {{ $buku->kategori }}</li>
            <li><strong>Stok:</strong> {{ $buku->stok }}</li>
        </ul>
        <div class="mt-4">
            <a href="{{ route('buku.index') }}" class="text-blue-600 hover:underline">← Kembali ke daftar</a>
        </div>
    </div>
</div>
@include('layouts.footer')
@endsection
