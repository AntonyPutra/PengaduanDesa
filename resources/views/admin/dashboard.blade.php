<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Desa Blorok</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col justify-between shrink-0 shadow-xl">
        <div class="p-6">
            <!-- Header Sidebar dengan Logo Desa dari Folder Public -->
            <div class="flex items-center space-x-3 pb-6 border-b border-slate-800">
                <div class="w-10 h-10 rounded-xl bg-white/10 p-1.5 backdrop-blur-xs flex items-center justify-center border border-white/10 shadow-sm">
                    <img src="{{ asset('logo-desa.png') }}" alt="Logo Desa Blorok" class="w-full h-full object-contain filter drop-shadow">
                </div>
                <div>
                    <h2 class="text-xs font-extrabold text-white tracking-wider block">PANEL ADMIN</h2>
                    <span class="text-[10px] text-emerald-400 font-bold uppercase tracking-wider">Desa Blorok</span>
                </div>
            </div>

            <!-- Menu Navigasi -->
            <nav class="mt-6 space-y-1">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl bg-emerald-600 text-white font-medium shadow-md shadow-emerald-900/20 transition">
                    <i class="fa-solid fa-chart-pie text-lg"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('complaints.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-slate-800 hover:text-white transition group">
                    <i class="fa-solid fa-list-check text-lg text-slate-400 group-hover:text-emerald-400"></i>
                    <span>Data Pengaduan</span>
                </a>
            </nav>
        </div>

        <!-- Bagian Bawah Sidebar (User, Logout & Credit) -->
        <div class="p-6 border-t border-slate-800 bg-slate-950/50 space-y-4">
            <div class="flex items-center space-x-3">
                <div class="w-9 h-9 rounded-full bg-emerald-500 text-slate-900 font-bold flex items-center justify-center text-sm shadow">
                    AD
                </div>
                <div>
                    <h4 class="text-xs font-bold text-white">{{ Auth::user()->name }}</h4>
                    <span class="text-[10px] text-emerald-400 font-semibold uppercase tracking-wider">{{ Auth::user()->role }}</span>
                </div>
            </div>
            
            <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin keluar?')">
                @csrf
                <button type="submit" class="w-full text-center text-xs bg-red-500/10 hover:bg-red-500 hover:text-white text-red-400 font-semibold py-2 px-4 rounded-lg transition-all duration-200 cursor-pointer">
                    <i class="fa-solid fa-right-from-bracket mr-2"></i>Keluar Aplikasi
                </button>
            </form>

            <!-- Credit Maker KKN -->
            <div class="text-[9px] text-slate-500 text-center pt-2 border-t border-slate-800/60 flex items-center justify-center gap-1">
                <i class="fa-solid fa-copyright text-slate-600"></i>
                <span>Sedayu Aldiyanto KKN PPM 28</span>
            </div>
        </div>
    </aside>

    <!-- Area Konten Utama -->
    <main class="flex-1 flex flex-col min-h-screen">
        <!-- Top Navbar -->
        <header class="bg-white border-b border-gray-200 py-4 px-8 flex justify-between items-center shadow-xs">
            <div class="flex items-center space-x-2 text-gray-400 text-sm">
                <span>Panel</span>
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                <span class="text-gray-800 font-semibold">Dashboard Utama</span>
            </div>
            <!-- Waktu & Tanggal Realtime (WIB) -->
            <div id="live-clock" class="text-sm font-semibold text-gray-700 flex items-center gap-2">
                <i class="fa-solid fa-calendar-days text-emerald-600"></i>
                <span class="text-gray-400">Memuat waktu...</span>
            </div>
        </header>

        <!-- Isi Dashboard -->
        <div class="p-8 space-y-8 flex-1">
            <!-- Selamat Datang Banner -->
            <div class="bg-gradient-to-r from-slate-800 to-slate-900 p-6 rounded-2xl shadow-sm text-white flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold mb-1">Selamat Datang kembali, {{ Auth::user()->name }}! 👋</h2>
                    <p class="text-xs text-slate-400">Pantau, proses, dan tuntaskan aspirasi warga Desa dengan mudah dalam satu sistem terintegrasi.</p>
                </div>
                <a href="{{ route('complaints.index') }}" class="bg-emerald-500 hover:bg-emerald-600 text-slate-950 text-xs font-bold px-4 py-2.5 rounded-lg shadow-lg transition text-center">
                    Lihat Laporan Baru <i class="fa-solid fa-arrow-right ml-1"></i>
                </a>
            </div>

            <!-- Grid Card Statistik -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total Laporan -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200/80 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Laporan</p>
                        <p id="stat-total" class="text-3xl font-extrabold text-gray-800 mt-1">{{ $counts['total'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-slate-100 rounded-xl text-slate-600 flex items-center justify-center text-xl shadow-xs">
                        <i class="fa-solid fa-folder-open"></i>
                    </div>
                </div>

                <!-- Menunggu Verifikasi -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200/80 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Menunggu Verifikasi</p>
                        <p id="stat-menunggu" class="text-3xl font-extrabold text-amber-600 mt-1">{{ $counts['menunggu'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-amber-50 rounded-xl text-amber-600 flex items-center justify-center text-xl shadow-xs">
                        <i class="fa-solid fa-hourglass-half"></i>
                    </div>
                </div>

                <!-- Sedang Diproses -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200/80 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Sedang Diproses</p>
                        <p id="stat-proses" class="text-3xl font-extrabold text-blue-600 mt-1">{{ $counts['proses'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-50 rounded-xl text-blue-600 flex items-center justify-center text-xl shadow-xs">
                        <i class="fa-solid fa-spinner animate-spin"></i>
                    </div>
                </div>

                <!-- Laporan Selesai -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200/80 flex items-center justify-between">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Laporan Selesai</p>
                        <p id="stat-selesai" class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $counts['selesai'] }}</p>
                    </div>
                    <div class="w-12 h-12 bg-emerald-50 rounded-xl text-emerald-600 flex items-center justify-center text-xl shadow-xs">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                </div>
            </div>

            <!-- Bagian Chart/Grafik Visualisasi -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Grafik Pie Kategori -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200/80">
                    <h3 class="text-sm font-bold text-gray-800 mb-4 tracking-wider uppercase border-b pb-3 flex items-center justify-between">
                        <span>Aduan Per Kategori</span>
                        <i class="fa-solid fa-chart-pie text-gray-400"></i>
                    </h3>
                    <div class="max-h-64 flex justify-center">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>

                <!-- Grafik Bar Tren Bulanan -->
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200/80">
                    <h3 class="text-sm font-bold text-gray-800 mb-4 tracking-wider uppercase border-b pb-3 flex items-center justify-between">
                        <span>Tren Laporan Masuk</span>
                        <i class="fa-solid fa-chart-column text-gray-400"></i>
                    </h3>
                    <div class="max-h-64">
                        <canvas id="monthlyChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Script Chart.js, Live Clock & Realtime Polling -->
    <script>
        // ==========================================
        // 1. JAM & TANGGAL REALTIME (WIB)
        // ==========================================
        function startLiveClock() {
            const clockElement = document.getElementById('live-clock');
            
            function updateClock() {
                const now = new Date();
                
                // Konfigurasi Tanggal format Indonesia (Contoh: 16 Juli 2026)
                const dateOptions = { 
                    day: '2-digit', 
                    month: 'long', 
                    year: 'numeric' 
                };
                
                // Konfigurasi Waktu 24 Jam (Contoh: 13:45:10)
                const timeOptions = { 
                    hour: '2-digit', 
                    minute: '2-digit', 
                    second: '2-digit', 
                    hour12: false 
                };

                const formatterDate = new Intl.DateTimeFormat('id-ID', dateOptions).format(now);
                const formatterTime = new Intl.DateTimeFormat('id-ID', timeOptions).format(now);

                if (clockElement) {
                    clockElement.innerHTML = `
                        <i class="fa-solid fa-calendar-days text-emerald-600"></i>
                        <span>${formatterDate} - ${formatterTime} WIB</span>
                    `;
                }
            }

            updateClock(); // Jalankan instan saat pertama kali dimuat
            setInterval(updateClock, 1000); // Perbarui setiap 1 detik (1000ms)
        }

        // Panggil fungsi jam berjalan
        startLiveClock();


        // ==========================================
        // 2. INISIALISASI GRAFIK KATEGORI (DOUGHNUT)
        // ==========================================
        let categoryChart;
        const catCtx = document.getElementById('categoryChart').getContext('2d');
        
        function initCategoryChart(labels, data) {
            categoryChart = new Chart(catCtx, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: data,
                        backgroundColor: ['#f59e0b', '#10b981', '#3b82f6', '#6366f1', '#ec4899'],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: { 
                    responsive: true, 
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 12, padding: 15, font: { size: 11 } }
                        }
                    }
                }
            });
        }

        // Jalankan render grafik kategori pertama kali
        initCategoryChart(
            {!! json_encode($categoryData->pluck('category')) !!}, 
            {!! json_encode($categoryData->pluck('total')) !!}
        );


        // ==========================================
        // 3. RENDER GRAFIK TREN BULANAN (BAR)
        // ==========================================
        const monthCtx = document.getElementById('monthlyChart').getContext('2d');
        new Chart(monthCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($monthlyData->pluck('month')) !!},
                datasets: [{
                    label: 'Jumlah Laporan',
                    data: {!! json_encode($monthlyData->pluck('total')) !!},
                    backgroundColor: '#10b981',
                    borderRadius: 6
                }]
            },
            options: { 
                responsive: true, 
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f3f4f6' } },
                    x: { grid: { display: false } }
                }
            }
        });


        // ==========================================
        // 4. FUNGSI REALTIME POLLING (Setiap 3 Detik)
        // ==========================================
        setInterval(function() {
            fetch('/admin/api/realtime-stats')
                .then(response => response.json())
                .then(data => {
                    // Update Angka Ringkasan Statistik secara langsung di Card Utama
                    document.getElementById('stat-total').innerText = data.counts.total;
                    document.getElementById('stat-menunggu').innerText = data.counts.menunggu;
                    document.getElementById('stat-proses').innerText = data.counts.proses;
                    document.getElementById('stat-selesai').innerText = data.counts.selesai;

                    // Update Grafik Kategori secara Dinamis tanpa merusak canvas
                    if (categoryChart && data.categoryData) {
                        categoryChart.data.labels = data.categoryData.map(item => item.category);
                        categoryChart.data.datasets[0].data = data.categoryData.map(item => item.total);
                        categoryChart.update();
                    }
                })
                .catch(error => console.error('Error fetching realtime data:', error));
        }, 3000); 
    </script>
</body>
</html>