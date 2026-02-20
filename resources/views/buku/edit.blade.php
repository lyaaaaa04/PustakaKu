@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h2 class="text-2xl font-semibold text-gray-800 mb-4"> ✍️ {{ isset($buku) ? 'Edit Buku' : 'Tambah Buku' }}</h2>

    <form action="{{ isset($buku) ? route('buku.update', $buku->id) : route('buku.store') }}" method="POST" class="space-y-4 bg-white p-6 rounded shadow">
        @csrf
        @if(isset($buku)) @method('PUT') @endif

        @include('buku.form', ['buku' => $buku ?? null])

        <div class="flex justify-end space-x-3">
            <a href="{{ route('buku.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded">Kembali</a>
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                {{ isset($buku) ? 'Update' : 'Simpan' }}
            </button>
        </div>
    </form>
</div>
@include('layouts.footer')
@endsection
