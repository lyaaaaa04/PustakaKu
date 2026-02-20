@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    {{-- Sambutan --}}
    <div class="flex items-center gap-4 bg-white p-4 rounded-lg shadow-sm mb-6">
        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'User') }}" class="w-12 h-12 rounded-full" alt="User Avatar">
        <div>
            <h1 class="text-lg font-semibold text-green-900">Selamat Datang, {{ Auth::user()->name ?? 'Made Jennie' }}!</h1>
            <p class="text-sm text-green-700">Lanjutkan eksplorasimu di PustakaKu!</p>
        </div>
        <div class="ml-auto flex items-center gap-2 text-sm text-gray-600 mr-4 border-gray-500">
            {{-- Tanggal Hari Ini --}}
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="text-[#75A47F] size-6">
                    <path fill-rule="evenodd" d="M6.75 2.25A.75.75 0 0 1 7.5 3v1.5h9V3A.75.75 0 0 1 18 3v1.5h.75a3 3 0 0 1 3 3v11.25a3 3 0 0 1-3 3H5.25a3 3 0 0 1-3-3V7.5a3 3 0 0 1 3-3H6V3a.75.75 0 0 1 .75-.75Zm13.5 9a1.5 1.5 0 0 0-1.5-1.5H5.25a1.5 1.5 0 0 0-1.5 1.5v7.5a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5v-7.5Z" clip-rule="evenodd" />
                </svg>
            <span>{{ now()->format('d F Y') }}</span>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="grid gap-4 mb-8" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
        @php
            $cards = [
                ['title' => 'Total Buku', 'value' => $totalBuku, 'icon' => '📚', 'color' => 'bg-[#FAF6E9]'],
                $cards[] = ['title' => 'Total Siswa', 'value' => $totalSiswa, 'icon' => '🧑‍🎓', 'color' => 'bg-[#FAF6E9]'],
            ];

            if (Auth::user()->role === 'admin') {
                $cards[] = ['title' => 'Total User', 'value' => $totalUser, 'icon' => '👤', 'color' => 'bg-[#FAF6E9]'];
                $cards[] = ['title' => 'Total Peminjaman', 'value' => $totalDipinjam, 'icon' => '🏷️', 'color' => 'bg-[#FAF6E9]'];
                $cards[] = ['title' => 'Jatuh Tempo Hari Ini', 'value' => $jatuhTempoHariIni->count(), 'icon' => '⏰', 'color' => 'bg-[#FAF6E9]'];
            }
        @endphp

        @foreach ($cards as $card)
            <div class="p-4 rounded shadow hover:shadow-lg transition duration-300 transform hover:-translate-y-1 {{ $card['color'] }}">
                <div class="flex items-center gap-3">
                    <div class="text-3xl">{{ $card['icon'] }}</div>
                    <div>
                        <h2 class="text-sm font-medium text-gray-600">{{ $card['title'] }}</h2>
                        <p class="text-2xl font-bold text-gray-800">{{ $card['value'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Jatuh Tempo Hari Ini --}}
    @if(Auth::user()->role === 'admin')
    <div class="bg-blue-100 p-4 rounded shadow mb-8">
        <h2 class="text-xl font-semibold mb-4">📅 Peminjaman Jatuh Tempo Hari Ini</h2>
        @if($jatuhTempoHariIni->isEmpty())
            <div class="text-center text-gray-500 p-6">
                <p>Tidak ada peminjaman yang jatuh tempo hari ini.</p>
            </div>
        @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-blue-300 text-white">
                    <tr>
                        <th class="px-4 py-2 text-left">Nama Peminjam</th>
                        <th class="px-4 py-2 text-left">Judul Buku</th>
                        <th class="px-4 py-2 text-left">Tanggal Kembali</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($jatuhTempoHariIni as $peminjaman)
                        @foreach($peminjaman->detail_peminjamans as $detail)
                        <tr>
                            <td class="px-4 py-2">{{ $peminjaman->user->name }}</td>
                            <td class="px-4 py-2">{{ $detail->buku->judul }}</td>
                            <td class="px-4 py-2">{{ $peminjaman->tanggal_kembali }}</td>
                        </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
    @endif

    {{-- Aktivitas Terbaru --}}
    @if(Auth::user()->role === 'admin')
    <div class="bg-[#FAF6E9] p-4 rounded shadow mb-8">
        <h2 class="text-xl font-semibold mb-4">🕒 Aktivitas Peminjaman Terbaru</h2>
    
        @if($aktivitasTerbaru->isEmpty())
            <div class="text-center text-gray-500 p-6">
                <p>Belum ada aktivitas peminjaman terbaru.</p>
            </div>
        @else
        <ul class="divide-y divide-gray-200 text-sm">
            @foreach($aktivitasTerbaru as $aktivitas)
                <li class="py-2">
                    <strong>{{ $aktivitas->peminjaman->user->name }}</strong> meminjam <em>{{ $aktivitas->buku->judul }}</em> pada {{ $aktivitas->created_at->format('d M Y') }}
                </li>
            @endforeach
        </ul>
        @endif
    </div>
    @endif

    {{-- Buku Terbaru --}}

    {{-- Buku Terpopuler --}}
    <div class="bg-blue-100 p-4 rounded shadow">
        <h2 class="text-xl font-semibold mb-4">🔥 Buku Terpopuler</h2>
        @if($bukuTerpopuler->isEmpty())
            <div class="text-center text-gray-500 p-6">
                <p>Belum ada data buku populer.</p>
            </div>
        @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-blue-300 text-white">
                    <tr>
                        <th class="px-4 py-2 text-left">Judul Buku</th>
                        <th class="px-4 py-2 text-left">Jumlah Dipinjam</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($bukuTerpopuler as $buku)
                    <tr>
                        <td class="px-4 py-2">{{ $buku->buku->judul ?? 'Tidak ditemukan' }}</td>
                        <td class="px-4 py-2">{{ $buku->jumlah }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>

@include('layouts.footer')
@endsection
