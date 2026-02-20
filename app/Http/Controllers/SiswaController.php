<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $siswas = Siswa::with('user')->get(); // eager load
        return view('siswa.index', compact('siswas'));
    }

public function create()
{
    $users = User::whereDoesntHave('siswa') // hanya user yang belum punya data siswa
                ->where('role', 'anggota') // hanya yang rolenya anggota
                ->get();

    return view('siswa.create', compact('users'));
}


    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'nis' => 'required|string|max:20|unique:siswa,nis',
        ]);

        Siswa::create($request->only('user_id', 'nis'));

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function show($id)
    {
        $siswa = Siswa::findOrFail($id);
        $user = $siswa->user; // Asumsikan relasi Siswa belongsTo User

        return view('siswa.show', compact('siswa', 'user'));
    }

    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);
        $user = $siswa->user; // atau User::find($siswa->user_id);
        return view('siswa.edit', compact('siswa', 'user'));
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        $user = $siswa->user; // ambil user terkait

        $request->validate([
            'name' => 'required|string|max:255',
            'nis' => 'required|string|max:20|unique:siswa,nis,' . $siswa->id,
        ]);

        // Update data di tabel users
        $user->name = $request->input('name');
        $user->save();

        // Update data di tabel siswa
        $siswa->update([
            'user_id' => $user->id,
            'nis' => $request->input('nis'),
        ]);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }


    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Siswa berhasil dihapus.');
    }

}
