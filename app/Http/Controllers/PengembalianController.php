<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class PengembalianController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with('detail_peminjamans.buku', 'user')
            ->where('status', 'dipinjam')
            ->get();

        $riwayatPengembalian = Peminjaman::with('detail_peminjamans.buku', 'user')
            ->where('status', 'dikembalikan')
            ->get();

        return view('pengembalian.index', compact('peminjamans', 'riwayatPengembalian'));
    }


    public function update(Request $request, $id)
    {
        $peminjaman = Peminjaman::with('detail_peminjamans')->findOrFail($id);

        // Kembalikan stok buku
        foreach ($peminjaman->detail_peminjamans as $detail) {
            $buku = Buku::find($detail->buku_id); // pastikan ini sesuai nama kolom foreign key di detail_peminjamans
            if ($buku) {
                $buku->stok += $detail->jumlah; // pastikan kolom ini sesuai field jumlah yang dipinjam
                $buku->save();
            }
        }

        $peminjaman->status = 'dikembalikan';
        $peminjaman->tanggal_kembali = now(); // atau Carbon::now()
        $peminjaman->save();

        return redirect()->route('pengembalian.index')->with('success', 'Buku berhasil dikembalikan.');
    }
}