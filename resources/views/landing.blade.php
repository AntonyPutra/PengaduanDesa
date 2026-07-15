<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengaduan Warga Desa</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

    <!-- Navbar -->
    <nav class="bg-emerald-700 text-white p-4 shadow-md sticky top-0 z-50">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <!-- Logo Desa (Menggunakan gambar jika ada, jika tidak ada fallback ke icon) -->
                @if(file_exists(public_path('logo-desa.png')))
                    <img src="{{ asset('logo-desa.png') }}" alt="Logo Desa" class="h-10 w-auto object-contain">
                @else
                    <i class="fa-solid fa-landmark text-2xl text-amber-400"></i>
                @endif
                <div>
                    <span class="font-bold text-lg tracking-wider block leading-none">DESA BLOROK</span>
                    <span class="text-xs text-emerald-200">Pelayanan & Pengaduan Online</span>
                </div>
            </div>
            <div>
                <a href="{{ route('login') }}" class="hover:underline text-sm font-semibold bg-emerald-800 px-4 py-2 rounded-lg transition hover:bg-emerald-900">
                    <i class="fa-solid fa-right-to-bracket mr-1"></i> Login Admin
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="bg-gradient-to-r from-emerald-600 to-teal-700 text-white py-16 px-4 text-center">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4">Layanan Pengaduan & Aspirasi Online Warga</h1>
            <p class="text-emerald-100 text-lg mb-8">Laporkan masalah infrastruktur, fasilitas umum, pelayanan, hingga keamanan desa Anda secara cepat, mudah, dan transparan.</p>
            
            <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                <!-- Tombol Form Utama -->
                <a href="{{ route('complaint.create') }}" class="w-full sm:w-auto bg-amber-500 hover:bg-amber-600 text-white font-bold py-3.5 px-8 rounded-full shadow-lg transform hover:scale-105 transition duration-300 text-center">
                    <i class="fa-solid fa-pen-to-square mr-2"></i> Tulis Laporan Pengaduan
                </a>
            </div>
        </div>
    </header>

    <!-- PANGGILAN DARURAT & KONTAK CEPAT (Fitur Baru) -->
    <section class="container mx-auto -mt-8 px-4 relative z-10">
        <div class="bg-white rounded-2xl shadow-xl p-6 max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-6 border border-gray-100">
            
            <!-- Kontak 110 Polisi -->
            <div class="flex items-center space-x-4 p-4 bg-red-50 rounded-xl border border-red-100">
                <div class="w-12 h-12 bg-red-500 text-white rounded-full flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-phone-volume animate-pulse"></i>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 text-sm">Darurat Kepolisian</h4>
                    <p class="text-xs text-gray-500 mb-1">Layanan darurat kepolisian guna merespons laporan warga dengan cepat, tepat, dan gratis selama 24 jam.</p>
                    <a href="tel:110" class="inline-block text-red-600 font-bold text-sm hover:underline">
                        <i class="fa-solid fa-phone mr-1"></i> Hubungi 110
                    </a>
                </div>
            </div>

            <!-- Kontak Telepon Kades -->
            <div class="flex items-center space-x-4 p-4 bg-blue-50 rounded-xl border border-blue-100">
                <div class="w-12 h-12 bg-blue-500 text-white rounded-full flex items-center justify-center text-xl shrink-0">
                    <i class="fa-solid fa-user-tie"></i>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 text-sm">Telepon Kepala Desa</h4>
                    <p class="text-xs text-gray-500 mb-1">Hubungi langsung via seluler</p>
                    <!-- Silakan ganti nomor di bawah ini dengan nomor HP Kades Anda -->
                    <a href="tel:081234567890" class="inline-block text-blue-600 font-bold text-sm hover:underline">
                        <i class="fa-solid fa-phone mr-1"></i> 0856-4115-2497
                    </a>
                </div>
            </div>

            <!-- Kontak WhatsApp Kades -->
            <div class="flex items-center space-x-4 p-4 bg-emerald-50 rounded-xl border border-emerald-100">
                <div class="w-12 h-12 bg-emerald-500 text-white rounded-full flex items-center justify-center text-xl shrink-0">
                    <i class="fa-brands fa-whatsapp text-2xl"></i>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 text-sm">WhatsApp Kepala Desa</h4>
                    <p class="text-xs text-gray-500 mb-1">Kirim pesan instan langsung</p>
                    <a href="https://wa.me/6285641152497?text=Halo%20Pak%20Kades,%20saya%20ingin%20menyampaikan%20aspirasi/laporan" target="_blank" class="inline-block text-emerald-600 font-bold text-sm hover:underline">
                        <i class="fa-brands fa-whatsapp mr-1"></i> Chat WhatsApp
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- Alur Layanan -->
    <section class="container mx-auto py-16 px-4">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Alur Pengaduan Warga</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div class="bg-white p-6 rounded-xl shadow border border-gray-100">
                <div class="w-16 h-16 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">1</div>
                <h3 class="text-xl font-semibold mb-2">Tulis Laporan</h3>
                <p class="text-gray-600 text-sm">Isi form pengaduan secara lengkap disertai dengan bukti foto valid.</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow border border-gray-100">
                <div class="w-16 h-16 bg-amber-100 text-amber-700 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">2</div>
                <h3 class="text-xl font-semibold mb-2">Proses Verifikasi</h3>
                <p class="text-gray-600 text-sm">Perangkat desa meninjau, memvalidasi, dan mulai memproses pengaduan Anda.</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow border border-gray-100">
                <div class="w-16 h-16 bg-blue-100 text-blue-700 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">3</div>
                <h3 class="text-xl font-semibold mb-2">Penyelesaian</h3>
                <p class="text-gray-600 text-sm">Laporan selesai ditindaklanjuti dan Anda dapat melihat update status transparan.</p>
            </div>
        </div>
    </section>

    <!-- FITUR LACAK ADUAN WARGA -->
    <section class="container mx-auto py-12 px-4">
        <div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-md border border-gray-100 text-center">
            <h3 class="text-xl font-bold text-gray-800 mb-2"><i class="fa-solid fa-magnifying-glass text-emerald-600 mr-2"></i> Lacak Pengaduan Anda</h3>
            <p class="text-gray-500 text-sm mb-6">Masukkan Nomor HP/WhatsApp atau Nomor Tiket Anda untuk melihat status perkembangan tindak lanjut dari perangkat desa.</p>
            
            <form action="{{ route('complaint.track') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <input type="text" name="search" required placeholder="Contoh: 0852xxxxxxxx / ADU-2026..." 
                       class="flex-1 border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-emerald-500 outline-none text-sm">
                <button type="submit" class="bg-emerald-700 hover:bg-emerald-800 text-white font-bold px-6 py-3 rounded-lg text-sm transition">
                    Cari Laporan
                </button>
            </form>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-950 text-gray-400 py-6 text-center border-t border-gray-800">
        <p class="text-sm">&copy; Sedayu Aldiyanto KKN PPM 28 USM - Sistem Pengaduan Digital Desa Blorok.</p>
    </footer>
</body>
</html>