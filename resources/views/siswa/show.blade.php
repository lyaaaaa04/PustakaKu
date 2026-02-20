@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="bg-white p-6 rounded shadow-sm">
        <h2 class="text-xl font-semibold text-gray-800 mb-4">🧑‍🎓 Detail Siswa</h2>
        <ul class="space-y-2 text-gray-700 text-sm">
            <li><strong>Nama:</strong> {{ $user->name }}</li>
            <li><strong>Nomor Induk Siswa:</strong> {{ $siswa->nis }}</li>
        </ul>
        <div class="mt-4">
            <a href="{{ route('siswa.index') }}" class="text-blue-600 hover:underline">← Kembali ke daftar</a>
        </div>
    </div>
</div>
@include('layouts.footer')
@endsection