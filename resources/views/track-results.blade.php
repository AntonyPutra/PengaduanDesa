<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pelacakan Laporan</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen py-12 px-4">
    <div class="max-w-3xl mx-auto">
        
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Riwayat Pengaduan Anda</h2>
            <a href="{{ route('landing') }}" class="text-sm bg-emerald-100 text-emerald-800 px-4 py-2 rounded-lg font-semibold hover:bg-emerald-200">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Beranda
            </a>
        </div>

        @if($results->isEmpty())
            <div class="bg-white p-8 rounded-xl shadow border border-gray-200 text-center">
                <i class="fa-regular fa-folder-open text-5xl text-gray-300 mb-4"></i>
                <h3 class="text-lg font-bold text-gray-700">Laporan Tidak Ditemukan</h3>
                <p class="text-gray-500 text-sm mt-1">Silakan periksa kembali Nomor HP atau Nomor Tiket yang Anda masukkan.</p>
            </div>
        @else
            <div class="space-y-6">
                @foreach($results as $item)
                    <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100 space-y-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="bg-emerald-50 text-emerald-800 text-xs font-bold px-2.5 py-1 rounded">
                                    {{ $item->ticket_number ?? 'Tiket Lama' }}
                                </span>
                                <h3 class="text-lg font-bold text-gray-800 mt-2">{{ $item->title }}</h3>
                                <p class="text-xs text-gray-400">Kategori: {{ $item->category }} | Dikirim pada {{ $item->created_at->format('d M Y H:i') }}</p>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold 
                                {{ $item->status == 'Menunggu' ? 'bg-amber-100 text-amber-800' : ($item->status == 'Diproses' ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800') }}">
                                {{ $item->status }}
                            </span>
                        </div>

                        <p class="text-gray-600 text-sm leading-relaxed bg-gray-50 p-4 rounded-lg border">
                            {{ $item->description }}
                        </p>

                        <!-- Log Perkembangan Laporan -->
                        <div class="pt-2">
                            <h4 class="text-xs font-bold text-gray-700 mb-2"><i class="fa-solid fa-clock-rotate-left mr-1 text-emerald-600"></i> Riwayat Penanganan Petugas Desa:</h4>
                            <div class="relative border-l border-emerald-200 ml-2.5 pl-4 space-y-3">
                                @forelse($item->histories as $history)
                                    <div class="relative">
                                        <div class="absolute -left-6 top-1.5 bg-emerald-500 w-3.5 h-3.5 rounded-full border-2 border-white"></div>
                                        <p class="text-xs font-semibold text-emerald-800">{{ $history->status }} <span class="text-gray-400 font-normal">({{ $history->created_at->format('d M H:i') }})</span></p>
                                        <p class="text-xs text-gray-500 mt-0.5">{{ $history->description }}</p>
                                    </div>
                                @empty
                                    <p class="text-xs text-gray-400 italic">Belum ada riwayat perubahan status.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</body>
</html>