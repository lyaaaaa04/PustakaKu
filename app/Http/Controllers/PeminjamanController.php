<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Buku;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function index()
    {
        // Mengambil semua data peminjaman dengan relasi user dan detail peminjaman
        $peminjamans = Peminjaman::with(['user', 'buku'])->get();
        return view('peminjaman.index', compact('peminjamans'));
        }

    public function create()
    {
        $users = \App\Models\User::all();
        $bukus = \App\Models\Buku::all();
        return view('peminjaman.create', compact('users', 'bukus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
            'buku_ids' => 'required|array',
            'jumlahs' => 'required|array',
            'status' => 'required|in:Dipinjam,Dikembalikan'
        ]);

        DB::transaction(function () use ($request) {
            $peminjaman = Peminjaman::create([
                'user_id' => $request->user_id,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'tanggal_kembali' => $request->tanggal_kembali,
                'status' => 'Dipinjam'
            ]);

            foreach ($request->buku_ids as $index => $bukuId) {
                DetailPeminjaman::create([
                    'peminjaman_id' => $peminjaman->id,
                    'buku_id' => $bukuId,
                    'jumlah' => $request->jumlahs[$index]
                ]);

                $buku = Buku::findOrFail($bukuId);
                $buku->stok -= $request->jumlahs[$index];
                $buku->save();
            }
        });

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
            'status' => 'required|in:Dipinjam,Dikembalikan',
            'buku_ids' => 'required|array',
            'jumlahs' => 'required|array',
        ]);

        DB::transaction(function () use ($request, $id) {
            $peminjaman = Peminjaman::findOrFail($id);

            // Update data utama
            $peminjaman->update([
                'user_id' => $request->user_id,
                'tanggal_pinjam' => $request->tanggal_pinjam,
                'tanggal_kembali' => $request->tanggal_kembali,
                'status' => $request->status,
            ]);

            // Kembalikan stok sebelumnya
            foreach ($peminjaman->detail_peminjamans as $detail) {
                $buku = Buku::find($detail->buku_id);
                if ($buku) {
                    $buku->stok += $detail->jumlah;
                    $buku->save();
                }
            }

            // Hapus detail lama
            $peminjaman->detail_peminjamans()->delete();

            // Tambah ulang detail baru
            foreach ($request->buku_ids as $i => $bukuId) {
                if ($bukuId) {
                    DetailPeminjaman::create([
                        'peminjaman_id' => $peminjaman->id,
                        'buku_id' => $bukuId,
                        'jumlah' => $request->jumlahs[$i],
                    ]);

                    // Kurangi stok
                    $buku = Buku::findOrFail($bukuId);
                    $buku->stok -= $request->jumlahs[$i];
                    $buku->save();
                }
            }
        });

        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil diperbarui.');
    }

    public function updateStatus(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->status = $request->status;
        $peminjaman->save();

        return response()->json(['message' => 'Status peminjaman diperbarui']);
    }

    public function show($id)
    {
        $peminjaman = Peminjaman::with(['user', 'detail_peminjamans.buku'])->findOrFail($id);
        return view('peminjaman.show', compact('peminjaman'));
    }

    public function edit(Peminjaman $peminjaman)
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])->findOrFail($peminjaman->id);
        $users = \App\Models\User::all();
        $bukus = \App\Models\Buku::all();
        return view('peminjaman.edit', compact('peminjaman', 'users', 'bukus'));
    }


    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->delete();

        return redirect()->route('peminjaman.index')->with('success', 'Peminjaman berhasil dihapus.');
    }

}