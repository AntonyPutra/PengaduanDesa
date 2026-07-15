<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Desa Digital Blorok</title>
    <!-- Tailwind CSS v4 & FontAwesome -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 font-sans min-h-screen flex items-center justify-center p-4">

    <!-- Container Utama Split Screen / Card Minimalis -->
    <div class="w-full max-w-4xl bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden grid md:grid-cols-2">
        
        <!-- Sisi Kiri: Visual/Gimmick Brand Desa -->
        <div class="hidden md:flex flex-col justify-between bg-gradient-to-br from-slate-900 via-slate-950 to-emerald-950 p-10 text-white relative overflow-hidden">
            <!-- Ornamen Dekoratif di Background -->
            <div class="absolute -right-10 -bottom-10 w-60 h-60 bg-emerald-500/10 rounded-full blur-3xl"></div>
            <div class="absolute -left-10 -top-10 w-60 h-60 bg-blue-500/10 rounded-full blur-3xl"></div>
            
            <!-- Logo Desa / Kabupaten dari Folder Public (Sisi Kiri Desktop) -->
            <div class="flex items-center space-x-4 relative z-10">
                <div class="w-14 h-14 rounded-2xl bg-white/10 p-2 backdrop-blur-xs flex items-center justify-center border border-white/20 shadow-lg">
                    <!-- Diseragamkan memanggil logo.png dari folder public -->
                    <img src="{{ asset('logo-desa.png') }}" alt="Logo Desa Blorok" class="w-full h-full object-contain filter drop-shadow">
                </div>
                <div>
                    <h1 class="font-extrabold text-sm tracking-wider text-white uppercase">Pengaduan Desa Digital</h1>
                    <p class="text-[11px] text-emerald-400 font-semibold tracking-wide">Desa Blorok</p>
                </div>
            </div>

            <!-- Pesan Tengah -->
            <div class="my-auto py-12 relative z-10">
                <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-widest">
                    Panel Administrasi
                </span>
                <h2 class="text-3xl font-bold mt-4 leading-tight">
                    Sistem Pengaduan <br>
                    <span class="text-emerald-400">Warga Desa Blorok</span>
                </h2>
                <p class="text-slate-400 text-xs mt-3 leading-relaxed">
                    Silakan masuk untuk memantau, merespons, dan mengelola semua aspirasi serta laporan pengaduan masyarakat secara realtime.
                </p>
            </div>

            <!-- Footer Kiri -->
            <div class="text-[10px] text-slate-500 relative z-10 flex items-center gap-1.5">
                <i class="fa-solid fa-copyright text-slate-600"></i>
                <span>Sedayu Aldiyanto KKN PPM 28.</span>
            </div>
        </div>

        <!-- Sisi Kanan: Form Login -->
        <div class="p-8 sm:p-12 flex flex-col justify-between">
            <div>
                <!-- Logo Desa dari Folder Public (Mobile View - Hanya muncul di HP) -->
                <div class="flex items-center space-x-3 mb-8 md:hidden">
                    <div class="w-12 h-12 rounded-xl bg-slate-100 p-2 flex items-center justify-center border border-slate-200 shadow-xs">
                        <img src="{{ asset('logo-desa.png') }}" alt="Logo Desa Blorok" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">Desa Blorok</h2>
                        <p class="text-[10px] text-emerald-600 font-semibold">Panel Pengaduan Realtime</p>
                    </div>
                </div>

                <div class="mb-6">
                    <h3 class="text-xl font-bold text-slate-800">Selamat Datang Kembali</h3>
                    <p class="text-xs text-slate-400 mt-1">Gunakan akun admin terdaftar Anda untuk masuk ke sistem.</p>
                </div>

                <!-- Session Status (Pesan Error/Sukses Laravel) -->
                @if (session('status'))
                    <div class="mb-4 p-3 bg-emerald-50 text-emerald-800 rounded-xl text-xs font-semibold border border-emerald-100">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Validasi Error Umum -->
                @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-50 text-red-800 rounded-xl text-xs font-semibold border border-red-100">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <!-- Input Email -->
                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-600 mb-1.5">Alamat Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400 text-xs">
                                <i class="fa-regular fa-envelope"></i>
                            </span>
                            <input 
                                id="email" 
                                type="email" 
                                name="email" 
                                value="{{ old('email') }}" 
                                required 
                                autofocus 
                                autocomplete="username"
                                placeholder="admin@desablorok.go.id"
                                class="w-full pl-10 pr-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-500/10 transition-all duration-150"
                            />
                        </div>
                    </div>

                    <!-- Input Password -->
                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label for="password" class="block text-xs font-semibold text-slate-600">Kata Sandi</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-[11px] text-emerald-600 hover:text-emerald-700 hover:underline font-medium">
                                    Lupa Password?
                                </a>
                            @endif
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400 text-xs">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input 
                                id="password" 
                                type="password" 
                                name="password" 
                                required 
                                autocomplete="current-password"
                                placeholder="••••••••"
                                class="w-full pl-10 pr-4 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-emerald-500 focus:bg-white focus:ring-2 focus:ring-emerald-500/10 transition-all duration-150"
                            />
                        </div>
                    </div>

                    <!-- Ingat Saya (Remember Me) -->
                    <div class="flex items-center">
                        <input 
                            id="remember_me" 
                            type="checkbox" 
                            name="remember"
                            class="w-4 h-4 text-emerald-600 border-slate-300 rounded-md focus:ring-emerald-500 focus:ring-offset-0 cursor-pointer"
                        />
                        <label for="remember_me" class="ml-2 text-xs text-slate-500 font-medium cursor-pointer select-none">
                            Ingat perangkat ini
                        </label>
                    </div>

                    <!-- Tombol Submit -->
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 px-4 rounded-xl shadow-md shadow-emerald-900/10 hover:shadow-lg transition-all duration-200 text-sm flex items-center justify-center gap-2 cursor-pointer">
                        <span>Masuk Aplikasi</span>
                        <i class="fa-solid fa-right-to-bracket text-xs"></i>
                    </button>
                </form>
            </div>

            <!-- Gimmick copyright mobile -->
            <div class="text-[10px] text-center text-slate-400 mt-8 md:hidden">
                &copy; Sedayu Aldiyanto KKN PPM 28.
            </div>
        </div>

    </div>

</body>
</html>