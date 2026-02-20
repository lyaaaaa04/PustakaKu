@php
    $inputClasses = 'w-full border border-gray-300 rounded px-4 focus:outline-none focus:ring focus:border-green-400';
@endphp

<div>
    <label class="block mb-1 font-medium text-gray-700">Nama</label>
    <input type="text" name="name" class="{{ $inputClasses }}" value="{{ old('name', $user->name ?? '') }}" required>
</div>

<div>
    <label class="block mb-1 font-medium text-gray-700">Email</label>
    <input type="email" name="email" class="{{ $inputClasses }}" value="{{ old('email', $user->email ?? '') }}" required>
</div>

<div>
    <label class="block mb-1 font-medium text-gray-700">Password 
        @if(isset($user)) <span class="text-sm text-gray-500">(Kosongkan jika tidak ingin ubah)</span> @endif
    </label>
    <input type="password" name="password" class="w-full px-4 py-2 border rounded" autocomplete="new-password" />
</div>

<div>
    <label class="block mb-1 font-medium text-gray-700">Role</label>
    <select name="role" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
        <option value="anggota" {{ (old('role', $user->role ?? '') == 'anggota') ? 'selected' : '' }}>Anggota</option>
        <option value="admin" {{ (old('role', $user->role ?? '') == 'admin') ? 'selected' : '' }}>Admin</option>
    </select>
</div>
