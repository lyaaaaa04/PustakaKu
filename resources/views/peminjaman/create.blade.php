@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h2 class="text-2xl font-semibold text-gray-800 mb-4"> ✍️ {{ isset($peminjaman) ? 'Edit Peminjaman' : 'Tambah Peminjaman' }}</h2>

    <form action="{{ isset($peminjaman) ? route('peminjaman.update', $peminjaman->id) : route('peminjaman.store') }}" method="POST" class="space-y-4 bg-white p-6 rounded shadow">
        @csrf
        @if(isset($peminjaman)) @method('PUT') @endif

        @include('peminjaman.form', ['peminjaman' => $peminjaman ?? null])

        <div class="flex justify-end space-x-3">
            <a href="{{ route('peminjaman.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded">Kembali</a>
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                {{ isset($peminjaman) ? 'Update' : 'Simpan' }}
            </button>
        </div>
    </form>
</div>
@include('layouts.footer')
@endsection
