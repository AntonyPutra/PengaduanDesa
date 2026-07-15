<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengaduan Warga</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center py-12 px-4">
    <div class="max-w-2xl w-full bg-white p-8 rounded-2xl shadow-xl">
        <h2 class="text-2xl font-bold text-emerald-800 mb-2">Form Formulir Pengaduan</h2>
        <p class="text-gray-500 mb-6 text-sm">Mohon isi data di bawah dengan benar untuk mempermudah petugas merespon aduan.</p>

        @if(session('success'))
            <div class="mb-4 p-4 bg-emerald-100 text-emerald-800 rounded-lg text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('complaint.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Pelapor</label>
                    <input type="text" name="name" required class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-2 focus:ring-emerald-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nomor HP/WhatsApp</label>
                    <input type="text" name="phone" required class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-2 focus:ring-emerald-500 outline-none">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Kategori Pengaduan</label>
                <select name="category" required class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-2 focus:ring-emerald-500 outline-none">
                    <option value="Infrastruktur">Infrastruktur</option>
                    <option value="Kebersihan">Kebersihan</option>
                    <option value="Keamanan">Keamanan</option>
                    <option value="Pelayanan Desa">Pelayanan Desa</option>
                    <option value="Fasilitas Umum">Fasilitas Umum</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Judul Pengaduan</label>
                <input type="text" name="title" required class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-2 focus:ring-emerald-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Isi Detail Laporan</label>
                <textarea name="description" rows="4" required class="mt-1 w-full border border-gray-300 rounded-md p-2 focus:ring-2 focus:ring-emerald-500 outline-none"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Foto Bukti Kejadian</label>
                <input type="file" name="photo" accept="image/*" class="mt-1 w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
            </div>

            <div class="flex justify-between items-center pt-4">
                <a href="{{ route('landing') }}" class="text-sm text-gray-500 hover:underline">Kembali</a>
                <button type="submit" class="bg-emerald-700 hover:bg-emerald-800 text-white font-bold py-2 px-6 rounded-lg shadow">Kirim Aduan</button>
            </div>
        </form>
    </div>
</body>
</html>