@php
    $inputClasses = 'w-full border border-gray-300 rounded px-4 focus:outline-none focus:ring focus:border-green-400';
@endphp

<div>
    <label for="name" class="block mb-1 font-medium text-gray-700">Nama</label>
    @if(isset($siswa))
        <!-- Untuk edit -->
        <input type="text" name="name" id="name" value="{{ old('name', $siswa->name) }}"
            class="{{ $inputClasses }}" required>
    @else
        <!-- Untuk create -->
        <select name="user_id" id="user_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
            <option value="">- Pilih User -</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    @endif
</div>

<div>
    <label for="nis" class="block mb-1 font-medium text-gray-700">Nomor Induk Siswa</label>
    <input type="text" name="nis" id="nis" value="{{ old('nis', $siswa->nis ?? '') }}"
           class="{{ $inputClasses }}"
        required>
</div>
