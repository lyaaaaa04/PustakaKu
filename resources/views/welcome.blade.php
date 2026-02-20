<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PustakaKu</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.1/dist/tailwind.min.css" rel="stylesheet">
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/x-icon">
</head>
<body class="bg-gradient-to-b from-green-100 to-pink-100 text-gray-900">

<header class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <div class="flex items-center space-x-2">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 w-10">
            <span class="font-bold text-lg text-green-900">PustakaKu</span>
        </div>

        <div class="flex items-center space-x-4">
            <a href="{{ route('login') }}" class="px-4 py-2 bg-white text-green-900 border border-[#75A47F] rounded-md hover:bg-green-100">Masuk</a>
            <a href="{{ route('register') }}" class="px-4 py-2 bg-[#75A47F] text-white rounded-md hover:bg-green-900">Daftar</a>
        </div>
    </div>
</header>

<main class="bg-gradient-to-b from-[#BACD92] via-[#FCFFE0] to-[#F5DAD2] text-center px-6 py-16">
    <h1 class="text-4xl font-bold mb-4">Cari, Pinjam, Kembalikan</h1>
    <p class="text-bold text-[16px] mb-6">Sistem informasi perpustakaan yang membantu siswa dan guru mengakses, meminjam, serta mengelola buku dengan lebih cepat dan terorganisir.</p>
    <a href="{{ route('register') }}" class="px-4 py-2 bg-green-900 text-center text-white font-semibold rounded-lg hover:bg-green-700 transition">Jelajahi Koleksi</a>

    <div class="mt-10">
        <img src="{{ asset('images/preview (1).png') }}" alt="Preview" class="mx-auto rounded-xl shadow-lg w-80"> 
    </div>
</main>

<section class="bg-white py-16">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-center mb-4">Fitur Unggulan yang Memudahkan Perpustakaan</h2>
        <p class="text-center text-gray-600 mb-12">Kendalikan manajemen buku dan pinjaman dengan fitur-fitur canggih untuk mendukung literasi di sekolah.</p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-center">
            <div class="bg-[#FAF6E9] p-6 rounded-xl shadow p-4 hover:shadow-lg transition duration-300">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-12 text-green-900 mx-auto mb-4">
            <path fill-rule="evenodd" d="M2 3a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1H2Zm0 4.5h16l-.811 7.71a2 2 0 0 1-1.99 1.79H4.802a2 2 0 0 1-1.99-1.79L2 7.5ZM10 9a.75.75 0 0 1 .75.75v2.546l.943-1.048a.75.75 0 1 1 1.114 1.004l-2.25 2.5a.75.75 0 0 1-1.114 0l-2.25-2.5a.75.75 0 1 1 1.114-1.004l.943 1.048V9.75A.75.75 0 0 1 10 9Z" clip-rule="evenodd" />
            </svg>
                    <h3 class="font-semibold mb-2 text-[15px]">Kelola Koleksi Buku dengan Detail</h3>
                    <p class="text-[14px] text-gray-600">Tambah, edit, dan hapus data buku lengkap dengan kategori, penulis, penerbit, dan stok buku.</p>
            </div>
            <div class="bg-[#FAF6E9] p-6 rounded-xl shadow p-4 hover:shadow-lg transition duration-300">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-12 text-green-900 mx-auto mb-4">
            <path d="M10.75 16.82A7.462 7.462 0 0 1 15 15.5c.71 0 1.396.098 2.046.282A.75.75 0 0 0 18 15.06v-11a.75.75 0 0 0-.546-.721A9.006 9.006 0 0 0 15 3a8.963 8.963 0 0 0-4.25 1.065V16.82ZM9.25 4.065A8.963 8.963 0 0 0 5 3c-.85 0-1.673.118-2.454.339A.75.75 0 0 0 2 4.06v11a.75.75 0 0 0 .954.721A7.506 7.506 0 0 1 5 15.5c1.579 0 3.042.487 4.25 1.32V4.065Z" />
            </svg>
                    <h3 class="font-semibold mb-2 text-[15px]">Peminjaman dan Pengembalian Cepat</h3>
                    <p class="text-[14px] text-gray-600">Catat transaksi peminjaman dan pengembalian buku dengan sistem terintegrasi.</p>
            </div>
        </div>
    </div>
</section>

<section class="bg-gradient-to-t from-[#F5DAD2] to-[#FAF6E9] py-16">
    <div class="max-w-5xl mx-auto text-center px-6">
        <h2 class="text-2xl font-bold text-center mb-4">Bagaimana Cara Kerjanya?</h2>
        <p class="text-center text-gray-600 mb-12">Mulai tingkatkan literasi hanya dalam 4 langkah sederhana.</p>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <div>
                <div class="text-3xl font-bold bg-white rounded-full w-12 h-12 flex items-center justify-center mx-auto shadow">1</div>
                <p class="mt-3 font-semibold mb-2">Buat Akun Perpustakaan</p>
                <p class="text-sm text-gray-600">Daftar sebagai admin dan atur profil perpustakaan sekolah Anda.</p>
            </div>
            <div>
                <div class="text-3xl font-bold bg-white rounded-full w-12 h-12 flex items-center justify-center mx-auto shadow">2</div>
                <p class="mt-3 font-semibold mb-2">Tambah Data Buku</p>
                <p class="text-sm text-gray-600">Masukkan detail buku ke sistem, termasuk judul, penulis, kategori, dan stok.</p>
            </div>
            <div>
                <div class="text-3xl font-bold bg-white rounded-full w-12 h-12 flex items-center justify-center mx-auto shadow">3</div>
                <p class="mt-3 font-semibold mb-2">Kelola Peminjaman</p>
                <p class="text-sm text-gray-600">Catat transaksi peminjaman dan pengembalian dengan mudah.</p>
            </div>
            <div>
                <div class="text-3xl font-bold bg-white rounded-full w-12 h-12 flex items-center justify-center mx-auto shadow">4</div>
                <p class="mt-3 font-semibold mb-2">Pantau Aktivitas</p>
                <p class="text-sm text-gray-600">Lihat riwayat pinjaman, buku yang sering dipinjam, dan aktivitas perpustakaan lainnya.</p>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-12">
    <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row items-center justify-center gap-6">
        <img src="{{ asset('images/animasi.png') }}" alt="Animasi Produktivitas" class="w-48 md:w-56 mr-12">
        
        <div class="text-center md:text-left md:max-w-md">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Siap Membuat Perpustakaan Lebih Modern?</h2>
            <p class="text-gray-600 text-base">
                Bergabunglah dengan sistem <span class="font-semibold text-black">PustakaKu</span> untuk mengelola perpustakaan secara lebih efisien dan menarik minat baca siswa.
            </p>
        </div>
        
        <img src="{{ asset('images/toa.png') }}" alt="Toa" class="w-20 md:w-24">
    </div>
</section>

@include('layouts.footer')

</body>
</html>