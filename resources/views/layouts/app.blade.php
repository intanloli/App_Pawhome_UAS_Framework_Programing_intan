<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PawHome — Pusat Adopsi Hewan Peliharaan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f4eedf;
            color: #292325;
        }

        h1,
        h2,
        h3,
        .font-display {
            font-family: 'Fredoka', 'Plus Jakarta Sans', sans-serif;
            letter-spacing: 0.01em;
        }

        [x-cloak] {
            display: none !important;
        }

        /* Lapisan background gradasi lembut Strawberry Pink -> Vanilla Cream -> Matcha Green */
        .pawhome-bg-layer {
            position: fixed;
            inset: 0;
            z-index: -10;
            pointer-events: none;
            background: linear-gradient(180deg,
                    #f2a7be 0%,
                    #f6c7d5 24%,
                    #f5eedc 52%,
                    #d4e4a9 78%,
                    #b8d37e 100%);
        }

        /* Kartu gading hangat agar kontras jelas dengan latar tanpa silau putih */
        .paw-card {
            background-color: #fffdf9;
            border-color: #ead5dc;
        }

        /* Palet Segar: Strawberry Rose & Matcha Pistachio */
        .paw-btn-rose {
            background-color: #df5880;
            color: #ffffff;
        }

        .paw-btn-rose:hover {
            background-color: #c9446c;
        }

        .paw-btn-matcha {
            background-color: #5b944b;
            color: #ffffff;
        }

        .paw-btn-matcha:hover {
            background-color: #497b3b;
        }

        /* Banner gradasi halus Pink -> Cream -> Hijau Matcha (bebas warna keruh) */
        .paw-hero-ombre {
            background: linear-gradient(125deg,
                    #f5aec4 0%,
                    #f8ead6 48%,
                    #c3df97 100%);
        }

        .paw-badge-rose {
            background-color: #fdebf0;
            color: #b5385e;
            border-color: #f4c6d4;
        }

        .paw-badge-matcha {
            background-color: #edf6e8;
            color: #3a6b2e;
            border-color: #c5e0b8;
        }

        /* Kontras teks tetap tegas dan nyaman dibaca */
        .text-stone-400 {
            color: #665d60 !important;
        }

        .text-stone-500 {
            color: #50474a !important;
        }

        .text-stone-600 {
            color: #3a3235 !important;
        }

        /* Harmonisasi otomatis seluruh halaman admin & form ke palet Matcha & Strawberry Rose */
        .bg-amber-600 {
            background-color: #5b944b !important;
        }

        .hover\:bg-amber-700:hover {
            background-color: #497b3b !important;
        }

        .bg-amber-500 {
            background-color: #df5880 !important;
        }

        .bg-amber-50,
        .bg-amber-50\/80,
        .bg-amber-50\/60 {
            background-color: #fdebf0 !important;
        }

        .bg-amber-100,
        .bg-amber-100\/80 {
            background-color: #fbd7e2 !important;
        }

        .text-amber-600,
        .text-amber-700,
        .text-amber-800 {
            color: #b5385e !important;
        }

        .border-amber-200,
        .border-amber-200\/80,
        .border-amber-300 {
            border-color: #f4c6d4 !important;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        select,
        textarea {
            border: 1.5px solid #e2cdd4 !important;
            padding: 0.625rem 0.875rem !important;
            border-radius: 0.75rem !important;
            background-color: #ffffff;
            color: #1c1917;
            transition: all 0.2s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none !important;
            border-color: #df5880 !important;
            box-shadow: 0 0 0 3px rgba(223, 88, 128, 0.16) !important;
        }
    </style>
</head>

<body class="text-stone-800 flex flex-col min-h-screen relative">

    <!-- Lapisan Background Gradasi Pink -> Cream -> Hijau Matcha -->
    <div class="pawhome-bg-layer"></div>

    <!-- Navbar Modern -->
    <nav class="bg-[#fffdf9]/95 backdrop-blur-md border-b border-[#edd6dd] sticky top-0 z-40 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-display font-bold text-2xl">
                    <span class="paw-btn-rose p-2 rounded-xl flex items-center justify-center shadow-xs">
                        <i data-lucide="paw-print" class="w-5 h-5"></i>
                    </span>
                    <span class="text-[#c9446c]">Paw<span class="text-[#5b944b]">Home</span></span>
                    @auth
                    @role('admin')
                    <span class="hidden sm:inline-flex items-center px-2.5 py-0.5 rounded-md font-sans text-[10px] font-extrabold uppercase tracking-wider paw-badge-matcha border">
                        Admin Panel
                    </span>
                    @endrole
                    @endauth
                </a>

                <div class="flex items-center gap-1.5 sm:gap-2 text-xs sm:text-sm font-semibold">
                    <a href="{{ route('home') }}"
                        class="px-3.5 py-2 rounded-xl transition {{ request()->routeIs('home') ? 'paw-badge-rose border font-bold' : 'text-stone-700 hover:bg-[#fdebf0]/60' }}">
                        Katalog Hewan
                    </a>

                    @auth
                    @role('admin')
                    <a href="{{ route('admin.pets.index') }}"
                        class="px-3.5 py-2 rounded-xl transition {{ request()->routeIs('admin.pets.*') ? 'paw-badge-rose border font-bold' : 'text-stone-700 hover:bg-[#fdebf0]/60' }}">
                        Kelola Hewan
                    </a>
                    <a href="{{ route('admin.categories.index') }}"
                        class="px-3.5 py-2 rounded-xl transition {{ request()->routeIs('admin.categories.*') ? 'paw-badge-rose border font-bold' : 'text-stone-700 hover:bg-[#fdebf0]/60' }}">
                        Kategori
                    </a>
                    <a href="{{ route('admin.adoptions.index') }}"
                        class="px-3.5 py-2 rounded-xl transition {{ request()->routeIs('admin.adoptions.*') ? 'paw-badge-rose border font-bold' : 'text-stone-700 hover:bg-[#fdebf0]/60' }}">
                        Verifikasi Adopsi
                    </a>
                    @else
                    <a href="{{ route('adoptions.my') }}"
                        class="px-3.5 py-2 rounded-xl transition {{ request()->routeIs('adoptions.my') ? 'paw-badge-rose border font-bold' : 'text-stone-700 hover:bg-[#fdebf0]/60' }}">
                        Pengajuan Saya
                    </a>
                    <!-- TAMBAHAN MENU PENGATURAN AKUN USER -->
                    <a href="{{ route('profile.edit') }}"
                        class="px-3.5 py-2 rounded-xl transition {{ request()->routeIs('profile.*') ? 'paw-badge-rose border font-bold' : 'text-stone-700 hover:bg-[#fdebf0]/60' }}">
                        Pengaturan Akun
                    </a>
                    @endrole

                    <div class="flex items-center gap-2.5 pl-3 ml-1 border-l border-[#edd6dd]">
                        <!-- LENCANA NAMA USER YANG BISA DIKLIK KE PENGATURAN AKUN -->
                        <a href="{{ route('profile.edit') }}"
                            title="Kelola Profil & Verifikasi Akun"
                            class="hidden md:inline-flex items-center gap-1.5 text-xs paw-badge-matcha border px-3 py-1.5 rounded-full font-bold hover:opacity-90 transition">
                            <span class="w-2 h-2 rounded-full {{ Auth::user()->is_verified_adopter ? 'bg-[#5b944b]' : 'bg-amber-500' }}"></span>
                            <span>{{ Auth::user()->name }}</span>
                            @if(Auth::user()->is_verified_adopter)
                            <span class="text-[10px] bg-[#5b944b] text-white px-1.5 rounded-full">✓</span>
                            @endif
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-2.5 py-1.5 rounded-lg text-[#b5385e] hover:bg-[#fdebf0] text-xs font-bold transition">
                                Logout
                            </button>
                        </form>
                    </div>
                    @else
                    <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-xl text-stone-700 hover:bg-[#fdebf0]/60 transition">
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="paw-btn-matcha px-4 py-2 rounded-xl shadow-xs transition">
                        Daftar
                    </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Notifikasi Flash Message -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if(session('success'))
        <div class="bg-[#edf6e8] border border-[#b9d9ab] text-[#2b5221] px-4 py-3 rounded-xl text-sm font-semibold flex items-center gap-2 shadow-2xs">
            <i data-lucide="check-circle-2" class="w-5 h-5 text-[#5b944b] shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
        @endif
        @if(session('error'))
        <div class="bg-[#fdebf0] border border-[#f2bccb] text-[#9c2b4e] px-4 py-3 rounded-xl text-sm font-semibold flex items-center gap-2 shadow-2xs">
            <i data-lucide="alert-triangle" class="w-5 h-5 text-[#df5880] shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
        @endif
    </div>

    <!-- Konten Utama -->
    <main class="flex-grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full">
        @yield('content')
    </main>

    <!-- Footer Shelter 3 Kolom -->
    <footer class="bg-[#292325] text-stone-300 mt-16 border-t-4 border-[#e57c9b]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 text-xs">
                <div class="md:col-span-5 space-y-3">
                    <div class="flex items-center gap-2.5 font-display text-xl font-bold text-white">
                        <span class="w-8 h-8 rounded-xl paw-btn-rose flex items-center justify-center">
                            <i data-lucide="paw-print" class="w-5 h-5"></i>
                        </span>
                        <span>PawHome Shelter</span>
                    </div>
                    <p class="text-stone-300 leading-relaxed max-w-md text-[13px]">
                        Sistem informasi penampungan dan adopsi hewan peliharaan terverifikasi. Kami berkomitmen menyelamatkan, merawat, dan mencarikan keluarga baru yang bertanggung jawab tanpa praktik eksploitasi maupun jual-beli ilegal.
                    </p>
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-stone-800 border border-stone-700 text-[11px] text-[#bce09b] font-semibold">
                        <i data-lucide="shield-check" class="w-4 h-4"></i>
                        <span>Terdaftar & Diawasi Komunitas Pecinta Satwa</span>
                    </div>
                </div>

                <div class="md:col-span-3 space-y-2.5">
                    <h4 class="font-extrabold text-white uppercase tracking-wider text-[11px]">Navigasi Utama</h4>
                    <ul class="space-y-2 text-stone-300 text-[13px]">
                        <li><a href="{{ route('home') }}" class="hover:text-[#f5aec4] transition">Beranda Utama</a></li>
                        <li><a href="{{ route('home') }}#katalog" class="hover:text-[#f5aec4] transition">Katalog Hewan Tersedia</a></li>
                        @auth
                        @role('admin')
                        <li><a href="{{ route('admin.pets.index') }}" class="hover:text-[#f5aec4] transition">Panel Kelola Hewan</a></li>
                        <li><a href="{{ route('admin.adoptions.index') }}" class="hover:text-[#f5aec4] transition">Verifikasi Pengajuan</a></li>
                        @else
                        <li><a href="{{ route('adoptions.my') }}" class="hover:text-[#f5aec4] transition">Riwayat Pengajuan Saya</a></li>
                        <li><a href="{{ route('profile.edit') }}" class="hover:text-[#f5aec4] transition">Pengaturan & Verifikasi Akun</a></li>
                        @endrole
                        @else
                        <li><a href="{{ route('login') }}" class="hover:text-[#f5aec4] transition">Login Pengadopsi</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-[#f5aec4] transition">Daftar Akun Baru</a></li>
                        @endauth
                    </ul>
                </div>

                <div class="md:col-span-4 space-y-2.5">
                    <h4 class="font-extrabold text-white uppercase tracking-wider text-[11px]">Operasional & Kunjungan Shelter</h4>
                    <ul class="space-y-2.5 text-stone-300 text-[13px]">
                        <li class="flex items-start gap-2">
                            <i data-lucide="clock" class="w-4 h-4 text-[#f5aec4] shrink-0 mt-0.5"></i>
                            <span><strong class="text-white">Jam Kunjungan:</strong> Senin – Sabtu, 09.00 – 17.00 WITA (Minggu khusus janji temu serah terima).</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i data-lucide="clipboard-check" class="w-4 h-4 text-[#bce09b] shrink-0 mt-0.5"></i>
                            <span><strong class="text-white">Ketentuan Adopsi:</strong> Wajib membawa kartu identitas & kandang angkut (<em>pet cargo</em>) saat penjemputan.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-stone-800 mt-10 pt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-stone-400">
                <span>&copy; {{ date('Y') }} PawHome Pet Adoption Center. Seluruh hak cipta dilindungi.</span>
                <span>Adopsi Bertanggung Jawab • Stop Penelantaran Hewan</span>
            </div>
        </div>
    </footer>

    <!-- Lucide Vector Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
</body>

</html>