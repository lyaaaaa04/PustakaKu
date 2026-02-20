@php
    $inputClasses = 'w-full border border-gray-300 rounded px-4 focus:outline-none focus:ring focus:border-green-400';
@endphp

<div>
    <label class="block mb-1 font-medium text-gray-700">Judul</label>
    <input type="text" name="judul" class="{{ $inputClasses }}" value="{{ old('judul', $buku->judul ?? '') }}" required>
</div>

<div>
    <label class="block mb-1 font-medium text-gray-700">Penulis</label>
    <input type="text" name="penulis" class="{{ $inputClasses }}" value="{{ old('penulis', $buku->penulis ?? '') }}" required>
</div>

<div>
    <label class="block mb-1 font-medium text-gray-700">Penerbit</label>
    <input type="text" name="penerbit" class="{{ $inputClasses }}" value="{{ old('penerbit', $buku->penerbit ?? '') }}" required>
</div>

<div>
    <label class="block mb-1 font-medium text-gray-700">Tahun Terbit</label>
    <input type="number" name="tahun_terbit" class="{{ $inputClasses }}" value="{{ old('tahun_terbit', $buku->tahun_terbit ?? '') }}" required>
</div>

<div>
    <label class="block mb-1 font-medium text-gray-700">ISBN</label>
    <input type="text" name="isbn" class="{{ $inputClasses }}" value="{{ old('isbn', $buku->isbn ?? '') }}" required>
</div>

<div>
    <label class="block mb-1 font-medium text-gray-700">Kategori</label>
    <input type="text" name="kategori" class="{{ $inputClasses }}" value="{{ old('kategori', $buku->kategori ?? '') }}" required>
</div>

<div>
    <label class="block mb-1 font-medium text-gray-700">Stok</label>
    <input type="number" name="stok" class="{{ $inputClasses }}" value="{{ old('stok', $buku->stok ?? '') }}" required>
</div>
