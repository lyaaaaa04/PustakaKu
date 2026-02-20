<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\User;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\DetailPeminjaman;
use Carbon\Carbon;
use App\Models\Siswa;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();
        $totalUser = User::count();
        $totalSiswa = Siswa::count();

        // Total sedang dipinjam (belum dikembalikan)
        $totalDipinjam = Peminjaman::where('status', 'dipinjam')->count();

        // Peminjaman yang jatuh tempo hari ini
        $jatuhTempoHariIni = Peminjaman::whereDate('tanggal_kembali', Carbon::today())
            ->with(['user', 'detail_peminjamans.buku'])
            ->get();

        // Aktivitas terbaru (ambil dari peminjaman terbaru)
        $aktivitasTerbaru = DetailPeminjaman::with(['peminjaman.user', 'buku'])
            ->latest()
            ->take(5)
            ->get();

        // Buku terpopuler (paling sering dipinjam)
        $bukuTerpopuler = DetailPeminjaman::select('buku_id', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('buku_id')
            ->orderByDesc('jumlah')
            ->with('buku') // agar bisa akses judul
            ->take(5)
            ->get();

        return view('dashboard', [
            'totalBuku' => $totalBuku,
            'totalUser' => $totalUser,
            'totalDipinjam' => $totalDipinjam,
            'jatuhTempoHariIni' => $jatuhTempoHariIni,
            'aktivitasTerbaru' => $aktivitasTerbaru,
            'bukuTerpopuler' => $bukuTerpopuler,
            'totalSiswa' => $totalSiswa,
        ]);
    }
}
