@php
    $inputClasses = 'w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring focus:border-green-400';
    $labelClasses = 'block mb-1 font-medium text-gray-700';
@endphp

<div class="space-y-4">
    <div>
        <label class="{{ $labelClasses }}">Nama Peminjam</label>
        <select name="user_id" class="{{ $inputClasses }}" required>
            <option value="">- Pilih Siswa -</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" {{ (old('user_id', $peminjaman->user_id ?? '') == $user->id) ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    </div>

    @if(isset($peminjaman))
        <div>
            <h4 class="font-semibold text-gray-800">Buku yang Sudah Dipinjam</h4>
            @foreach ($peminjaman->buku as $buku)
                <div class="grid md:grid-cols-2 gap-4 mt-2">
                    <div>
                        <label class="{{ $labelClasses }}">Judul Buku</label>
                        <input type="text" value="{{ $buku->judul }}" disabled class="{{ $inputClasses }}">
                        <input type="hidden" name="buku_ids[]" value="{{ $buku->id }}">
                    </div>
                    <div>
                        <label class="{{ $labelClasses }}">Jumlah</label>
                        <input type="number" name="jumlahs[]" value="{{ $buku->pivot->jumlah }}" min="1" class="{{ $inputClasses }}">
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div>
        <h4 class="font-semibold text-gray-800 mt-4">Tambah Buku Baru</h4>
        <div id="buku-container">
            <div class="buku-wrapper grid md:grid-cols-2 gap-4 mt-2">
                <div>
                    <label class="{{ $labelClasses }}">Judul Buku</label>
                    <select name="buku_ids[]" class="{{ $inputClasses }}">
                        <option value="">- Pilih Buku -</option>
                        @foreach ($bukus as $buku)
                            <option value="{{ $buku->id }}">{{ $buku->judul }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="{{ $labelClasses }}">Jumlah</label>
                    <input type="number" name="jumlahs[]" placeholder="Jumlah" min="1" class="{{ $inputClasses }}">
                </div>
            </div>
        </div>
        <button type="button" onclick="tambahBuku()" class="mt-2 text-sm text-blue-600 hover:underline">+ Tambah Buku</button>
    </div>

    <div>
        <label class="{{ $labelClasses }}">Tanggal Pinjam</label>
        <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam ?? '') }}" class="{{ $inputClasses }}" required>
    </div>

    <div>
        <label class="{{ $labelClasses }}">Tanggal Kembali</label>
        <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali ?? '') }}" class="{{ $inputClasses }}" required>
    </div>

    <div>
        <label class="{{ $labelClasses }}">Status</label>
        <select name="status" class="{{ $inputClasses }}" required>
            <option value="Dipinjam" {{ old('status', $peminjaman->status ?? '') == 'Dipinjam' ? 'selected' : '' }}>Dipinjam</option>
            <option value="Dikembalikan" {{ old('status', $peminjaman->status ?? '') == 'Dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
        </select>
    </div>
</div>

<script>
    function tambahBuku() {
        const container = document.getElementById('buku-container');
        const wrapper = container.querySelector('.buku-wrapper');
        const clone = wrapper.cloneNode(true);

        clone.querySelectorAll('input, select').forEach(el => {
            if (el.tagName === 'INPUT') el.value = '';
            if (el.tagName === 'SELECT') el.selectedIndex = 0;
        });

        container.appendChild(clone);
    }
</script>
