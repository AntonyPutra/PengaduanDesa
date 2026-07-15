<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengaduan - Desa Digital</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col justify-between shrink-0 shadow-xl">
        <div class="p-6">
            <!-- Header Sidebar dengan Logo Desa Blorok -->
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
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-slate-800 hover:text-white transition group">
                    <i class="fa-solid fa-chart-pie text-lg text-slate-400 group-hover:text-emerald-400"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('complaints.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl bg-emerald-600 text-white font-medium shadow-md shadow-emerald-900/20 transition">
                    <i class="fa-solid fa-list-check text-lg"></i>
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
        <header class="bg-white border-b border-gray-200 py-4 px-8 flex justify-between items-center">
            <div class="flex items-center space-x-2 text-gray-400 text-sm">
                <span>Panel</span>
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                <span class="text-gray-800 font-semibold">Daftar Pengaduan Warga</span>
            </div>
        </header>

        <div class="p-8 flex-1">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 p-6 overflow-hidden">
                <div class="mb-6 flex justify-between items-center">
                    <div>
                        <h2 class="text-lg font-bold text-gray-800">Semua Laporan Masuk</h2>
                        <p class="text-xs text-gray-400">Kelola dan update berkala perkembangan pengaduan untuk menjaga transparansi pelayanan warga.</p>
                    </div>
                    <!-- Indikator Sinkronisasi Realtime -->
                    <div class="flex items-center gap-2 text-xs font-medium text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-full">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Sinkronisasi Realtime</span>
                    </div>
                </div>

                @if(session('success'))
                    <div class="mb-4 p-4 bg-emerald-100 text-emerald-800 rounded-lg text-sm font-semibold">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="overflow-x-auto rounded-xl border border-gray-100">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-gray-200 text-gray-600 text-xs font-semibold uppercase tracking-wider">
                                <th class="p-4">No</th>
                                <th class="p-4">Tiket</th>
                                <th class="p-4">Nama Warga</th>
                                <th class="p-4">Kategori</th>
                                <th class="p-4">Judul Laporan</th>
                                <th class="p-4">Status</th>
                                <th class="p-4">Tanggal</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="complaints-table-body" class="text-sm divide-y divide-gray-100 text-gray-700">
                            @forelse($complaints as $index => $item)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="p-4 font-semibold text-gray-400">{{ $index + 1 }}</td>
                                <td class="p-4">
                                    <span class="font-mono text-xs bg-slate-100 px-2.5 py-1 rounded-md text-slate-800 border border-slate-200 font-semibold">
                                        {{ $item->ticket_number ?? 'ADU-LAMA' }}
                                    </span>
                                </td>
                                <td class="p-4 font-medium">{{ $item->name }}</td>
                                <td class="p-4">
                                    <span class="bg-emerald-50 text-emerald-700 font-semibold px-2.5 py-0.5 rounded-full text-xs">
                                        {{ $item->category }}
                                    </span>
                                </td>
                                <td class="p-4 truncate max-w-[150px]">{{ $item->title }}</td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold tracking-wider uppercase
                                        {{ $item->status == 'Menunggu' ? 'bg-amber-100 text-amber-800' : ($item->status == 'Diproses' ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800') }}">
                                        {{ $item->status }}
                                    </span>
                                </td>
                                <td class="p-4 text-gray-500 text-xs">{{ $item->created_at->format('d M Y') }}</td>
                                <td class="p-4 flex space-x-2 justify-center">
                                    <a href="{{ route('complaints.show', $item->id) }}" class="bg-slate-800 hover:bg-slate-900 text-white px-3 py-1.5 rounded-lg text-xs font-semibold shadow-xs flex items-center gap-1 transition">
                                        <i class="fa-solid fa-eye text-[10px]"></i> Detail
                                    </a>
                                    <form action="{{ route('complaints.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus laporan ini permanen?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold shadow-xs flex items-center gap-1 transition cursor-pointer">
                                            <i class="fa-solid fa-trash-can text-[10px]"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="p-8 text-center text-gray-400 text-sm">Belum ada pengaduan masuk dari warga.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script>
    setInterval(function() {
        fetch('/admin/api/realtime-stats')
            .then(response => response.json())
            .then(data => {
                const tbody = document.getElementById('complaints-table-body');
                if (!tbody) return;

                tbody.innerHTML = ''; // Bersihkan baris lama

                if(!data.complaints || data.complaints.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="8" class="p-8 text-center text-gray-400 text-sm">Belum ada pengaduan masuk dari warga.</td></tr>`;
                    return;
                }

                data.complaints.forEach((item, index) => {
                    let statusClass = item.status === 'Menunggu' ? 'bg-amber-100 text-amber-800' : (item.status === 'Diproses' ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800');
                    
                    tbody.innerHTML += `
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="p-4 font-semibold text-gray-400">${index + 1}</td>
                            <td class="p-4">
                                <span class="font-mono text-xs bg-slate-100 px-2.5 py-1 rounded-md text-slate-800 border border-slate-200 font-semibold">
                                    ${item.ticket_number}
                                </span>
                            </td>
                            <td class="p-4 font-medium">${item.name}</td>
                            <td class="p-4"><span class="bg-emerald-50 text-emerald-700 font-semibold px-2.5 py-0.5 rounded-full text-xs">${item.category}</span></td>
                            <td class="p-4 truncate max-w-[150px]">${item.title}</td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold tracking-wider uppercase ${statusClass}">
                                    ${item.status}
                                </span>
                            </td>
                            <td class="p-4 text-gray-500 text-xs">${item.date}</td>
                            <td class="p-4 flex space-x-2 justify-center">
                                <a href="${item.show_url}" class="bg-slate-800 hover:bg-slate-900 text-white px-3 py-1.5 rounded-lg text-xs font-semibold shadow-xs flex items-center gap-1 transition">
                                    <i class="fa-solid fa-eye text-[10px]"></i> Detail
                                </a>
                                <form action="${item.delete_url}" method="POST" onsubmit="return confirm('Hapus laporan ini permanen?')">
                                    <input type="hidden" name="_token" value="${item.csrf_token}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold shadow-xs flex items-center gap-1 transition cursor-pointer">
                                        <i class="fa-solid fa-trash-can text-[10px]"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    `;
                });
            })
            .catch(error => console.error("Gagal memuat data pengaduan realtime:", error));
    }, 3000); // Sinkronisasi otomatis setiap 3 detik
    </script>
</body>
</html>