<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pengaduan</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-xl shadow-md space-y-6">
        <h2 class="text-xl font-bold border-b pb-4">Detail Pengaduan #{{ $complaint->id }}</h2>

        <div class="grid grid-cols-2 gap-4 text-sm">
            <div><strong>Nama Pelapor:</strong> <p class="text-gray-600">{{ $complaint->name }}</p></div>
            <div><strong>Nomor HP:</strong> <p class="text-gray-600">{{ $complaint->phone }}</p></div>
            <div><strong>Kategori:</strong> <p class="text-gray-600">{{ $complaint->category }}</p></div>
            <div><strong>Tanggal Masuk:</strong> <p class="text-gray-600">{{ $complaint->created_at->format('d-m-Y H:i') }}</p></div>
        </div>

        <div>
            <strong>Isi Laporan:</strong>
            <p class="mt-1 p-4 bg-gray-50 rounded border text-gray-700 text-sm leading-relaxed">{{ $complaint->description }}</p>
        </div>

        @if($complaint->photo)
        <div>
            <strong>Foto Bukti Faktual:</strong>
            <img src="{{ asset('storage/' . $complaint->photo) }}" class="mt-2 max-w-xs rounded-lg shadow-sm border">
        </div>
        @endif

        <!-- Form Update Status Admin -->
        <form action="{{ route('complaints.updateStatus', $complaint->id) }}" method="POST" class="bg-slate-50 p-4 rounded-lg border space-y-3">
            @csrf
            <h4 class="font-bold text-sm text-slate-800">Perbarui Status Pelayanan</h4>
            <div class="grid grid-cols-2 gap-4">
                <select name="status" class="border p-2 rounded text-sm bg-white">
                    <option value="Menunggu" {{ $complaint->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="Diproses" {{ $complaint->status == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="Selesai" {{ $complaint->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
                <input type="text" name="note" placeholder="Catatan perkembangan..." class="border p-2 rounded text-sm bg-white">
            </div>
            <button type="submit" class="bg-emerald-600 text-white text-sm px-4 py-2 rounded shadow hover:bg-emerald-700">Simpan Log Perubahan</button>
        </form>

        <!-- Histori Perubahan Status -->
        <div>
            <h4 class="font-bold text-sm mb-2">Riwayat Progress Laporan:</h4>
            <ul class="space-y-2 text-xs">
                @foreach($complaint->histories as $history)
                    <li class="p-3 bg-white rounded border-l-2 border-emerald-500 shadow-xs">
                        <span class="font-semibold text-emerald-700">[{{ $history->status }}]</span> - {{ $history->created_at->format('d M H:i') }}
                        <p class="text-gray-500 mt-1">{{ $history->description }}</p>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</body>
</html>