@extends('layouts.app')

@section('content')
<!-- 1. Kartu Statistik Ringkas -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
    <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Hewan Tersedia</p>
            <p class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $stats['available'] }}</p>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Sudah Diadopsi</p>
            <p class="text-3xl font-extrabold text-stone-800 mt-1">{{ $stats['adopted'] }}</p>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-stone-100 text-stone-700 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
            </svg>
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Menunggu Verifikasi</p>
            <p class="text-3xl font-extrabold text-amber-600 mt-1">{{ $stats['pending'] }}</p>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
    </div>
</div>

<!-- 2. Header & Tombol Tambah -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
    <div>
        <h1 class="text-2xl font-extrabold text-stone-900">Daftar Profil Hewan</h1>
        <p class="text-xs text-stone-500 mt-0.5">Kelompok profil hewan berdasarkan jenis kategori yang tersedia di shelter.</p>
    </div>
    <a href="{{ route('admin.pets.create') }}"
        class="inline-flex items-center justify-center gap-1.5 bg-amber-600 hover:bg-amber-700 text-white font-bold px-5 py-2.5 rounded-xl text-xs shadow-sm transition">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor" class="w-4 h-4">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        <span>Tambah Hewan Baru</span>
    </a>
</div>

<!-- 3. Pilihan Dropdown Kategori & Pencarian -->
<div class="bg-white p-4 rounded-2xl border border-stone-200 shadow-sm mb-6">
    <form method="GET" action="{{ route('admin.pets.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
        <!-- Pilihan Jenis Hewan -->
        <div>
            <label class="block text-[11px] font-bold text-stone-500 mb-1">Pilih Jenis Hewan</label>
            <select name="category" onchange="this.form.submit()" class="w-full text-xs font-semibold text-stone-800">
                <option value="">Semua Jenis Hewan ({{ $categoriesList->count() }} Kategori)</option>
                @foreach($categoriesList as $catOption)
                <option value="{{ $catOption->slug }}" {{ request('category') === $catOption->slug ? 'selected' : '' }}>
                    {{ $catOption->name }}
                </option>
                @endforeach
            </select>
        </div>

        <!-- Filter Status -->
        <div>
            <label class="block text-[11px] font-bold text-stone-500 mb-1">Status Adopsi</label>
            <select name="status" onchange="this.form.submit()" class="w-full text-xs font-semibold text-stone-800">
                <option value="">Semua Status</option>
                <option value="Tersedia" {{ request('status') === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="Sudah Diadopsi" {{ request('status') === 'Sudah Diadopsi' ? 'selected' : '' }}>Sudah Diadopsi</option>
            </select>
        </div>

        <!-- Cari Nama / Ras -->
        <div class="sm:col-span-2">
            <label class="block text-[11px] font-bold text-stone-500 mb-1">Cari Nama atau Ras</label>
            <div class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Ketik nama hewan atau ras..." class="w-full text-xs">
                <button type="submit" class="bg-stone-800 hover:bg-stone-900 text-white font-bold px-4 py-2 rounded-xl text-xs transition shrink-0">
                    Filter
                </button>
                @if(request()->hasAny(['category', 'status', 'search']))
                <a href="{{ route('admin.pets.index') }}"
                    class="bg-stone-100 hover:bg-stone-200 text-stone-600 font-bold px-3 py-2 rounded-xl text-xs flex items-center shrink-0">
                    Reset
                </a>
                @endif
            </div>
        </div>
    </form>
</div>

<!-- 4. Pengelompokan Accordion dengan Kontrol Buka/Tutup Semua & Memori Sesi -->
<div x-data="{
        openSlugs: [],
        allSlugs: {{ \Illuminate\Support\Js::from($groupedCategories->pluck('slug')->values()) }},
        hasActiveFilter: {{ request()->filled('category') || request()->filled('search') || request()->filled('status') ? 'true' : 'false' }},
        init() {
            if (this.hasActiveFilter) {
                this.openSlugs = [...this.allSlugs];
            } else {
                try {
                    const saved = JSON.parse(sessionStorage.getItem('pawhome_open_cats') || '[]');
                    this.openSlugs = Array.isArray(saved) ? saved : [];
                } catch (e) {
                    this.openSlugs = [];
                }
            }
        },
        isOpen(slug) {
            return this.openSlugs.includes(slug);
        },
        toggle(slug) {
            if (this.isOpen(slug)) {
                this.openSlugs = this.openSlugs.filter(s => s !== slug);
            } else {
                this.openSlugs.push(slug);
            }
            this.save();
        },
        expandAll() {
            this.openSlugs = [...this.allSlugs];
            this.save();
        },
        collapseAll() {
            this.openSlugs = [];
            this.save();
        },
        save() {
            if (!this.hasActiveFilter) {
                sessionStorage.setItem('pawhome_open_cats', JSON.stringify(this.openSlugs));
            }
        }
    }">

    <!-- Bar Kontrol Cepat Buka / Tutup Semua -->
    @if($groupedCategories->count() > 1)
    <div class="flex items-center justify-between mb-3 px-1">
        <span class="text-[11px] font-semibold text-stone-500">
            Menampilkan <strong class="text-stone-700">{{ $groupedCategories->count() }}</strong> kategori hewan
        </span>
        <div class="flex items-center gap-2">
            <button type="button" @click="expandAll()"
                class="text-[11px] font-bold text-stone-600 hover:text-amber-700 bg-white hover:bg-amber-50 border border-stone-200 px-3 py-1.5 rounded-lg transition">
                Buka Semua
            </button>
            <button type="button" @click="collapseAll()"
                class="text-[11px] font-bold text-stone-600 hover:text-stone-900 bg-white hover:bg-stone-100 border border-stone-200 px-3 py-1.5 rounded-lg transition">
                Tutup Semua
            </button>
        </div>
    </div>
    @endif

    <!-- Daftar Kelompok Kategori -->
    <div class="space-y-4">
        @forelse($groupedCategories as $category)
        @php
        $availableInCat = $category->pets->where('status', 'Tersedia')->count();
        @endphp
        <div class="bg-white rounded-2xl border border-stone-200 shadow-sm overflow-hidden transition"
            :class="isOpen('{{ $category->slug }}') ? 'ring-1 ring-amber-400/50 border-amber-300' : ''">

            <!-- Bar Kepala Kategori (Klik untuk Buka/Tutup ke Bawah) -->
            <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 bg-stone-50/80 hover:bg-amber-50/50 transition cursor-pointer select-none"
                @click="toggle('{{ $category->slug }}')">
                <div class="flex items-center gap-3">
                    <!-- Ikon Panah Bawah -->
                    <span class="w-8 h-8 rounded-xl bg-white border border-stone-200 flex items-center justify-center text-stone-600 transition-transform duration-200 shadow-2xs"
                        :class="isOpen('{{ $category->slug }}') ? 'rotate-180 text-amber-600 border-amber-300 bg-amber-50' : ''">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                        </svg>
                    </span>

                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-base font-extrabold text-stone-900">{{ $category->name }}</h2>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">
                                {{ $category->pets->count() }} Hewan
                            </span>
                            @if($availableInCat > 0)
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-700">
                                {{ $availableInCat }} Tersedia
                            </span>
                            @endif
                        </div>
                        <p class="text-[11px] text-stone-500 mt-0.5">
                            <span x-show="!isOpen('{{ $category->slug }}')">Klik untuk membuka daftar {{ strtolower($category->name) }}</span>
                            <span x-show="isOpen('{{ $category->slug }}')" x-cloak>Klik untuk menyembunyikan daftar {{ strtolower($category->name) }}</span>
                        </p>
                    </div>
                </div>

                <!-- Tombol Pintas Tambah Khusus Kategori Ini -->
                <a href="{{ route('admin.pets.create', ['category_id' => $category->id]) }}"
                    @click.stop
                    class="inline-flex items-center gap-1 text-xs font-bold text-amber-700 bg-amber-50 hover:bg-amber-100 border border-amber-200 px-3.5 py-2 rounded-xl transition">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor" class="w-3.5 h-3.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Tambah {{ $category->name }}</span>
                </a>
            </div>

            <!-- Isi Uraian Tabel Hewan di Dalam Kategori -->
            <div x-show="isOpen('{{ $category->slug }}')" x-cloak x-transition class="border-t border-stone-200 overflow-x-auto">
                @if($category->pets->count() > 0)
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-stone-50/70 text-stone-400 uppercase text-[11px] tracking-wider border-b border-stone-200">
                            <th class="py-3 px-5 font-bold">Nama Hewan</th>
                            <th class="py-3 px-5 font-bold">Ras & Usia</th>
                            <th class="py-3 px-5 font-bold">Biaya / Keterangan</th>
                            <th class="py-3 px-5 font-bold">Status</th>
                            <th class="py-3 px-5 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach($category->pets as $pet)
                        <tr class="hover:bg-amber-50/30 transition">
                            <td class="py-3.5 px-5 font-extrabold text-stone-900">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $pet->image ? asset('storage/'.$pet->image) : 'https://placehold.co/80x80/f5f5f4/78716c?text='.$pet->name }}"
                                        alt="{{ $pet->name }}" class="w-10 h-10 rounded-xl object-cover border border-stone-200 shrink-0">
                                    <div>
                                        <div class="flex items-center gap-1">
                                            <span>{{ $pet->name }}</span>
                                            @if($pet->is_featured)
                                            <span title="Tampil di Slider Utama" class="inline-flex items-center px-1.5 py-0.2 rounded bg-amber-100 text-amber-700 text-[10px] font-bold">
                                                ★ Slider
                                            </span>
                                            @endif
                                        </div>
                                        <span class="block text-[11px] font-normal text-stone-400">{{ $pet->gender }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-5 text-stone-700 font-medium">
                                {{ $pet->breed }} <span class="text-stone-400">({{ $pet->age }})</span>
                            </td>
                            <td class="py-3.5 px-5 text-stone-600 font-semibold">
                                {{ ($pet->adoption_fee ?? 0) > 0 ? 'Rp ' . number_format($pet->adoption_fee, 0, ',', '.') : 'Gratis Adopsi' }}
                            </td>
                            <td class="py-3.5 px-5">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold
                                                {{ $pet->status === 'Tersedia' ? 'bg-emerald-100 text-emerald-700' : 'bg-stone-100 text-stone-600' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $pet->status === 'Tersedia' ? 'bg-emerald-500' : 'bg-stone-400' }}"></span>
                                    {{ $pet->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                <div class="inline-flex items-center justify-end gap-1.5 font-bold">
                                    <a href="{{ route('pets.show', $pet->slug) }}" target="_blank" title="Lihat tampilan publik"
                                        class="px-2.5 py-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-700 text-[11px] transition">
                                        Lihat
                                    </a>
                                    <a href="{{ route('admin.pets.edit', $pet->id) }}"
                                        class="px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-[11px] transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.pets.destroy', $pet->id) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Yakin ingin menghapus profil {{ $pet->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-2.5 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 text-[11px] transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <div class="p-8 text-center text-xs text-stone-400">
                    Belum ada data hewan pada kategori <strong>{{ $category->name }}</strong>.
                </div>
                @endif
            </div>
        </div>
        @empty
        <div class="bg-white rounded-2xl border border-stone-200 p-10 text-center text-xs text-stone-500">
            Belum ada kategori hewan yang dibuat. Silakan tambahkan kategori terlebih dahulu di menu <strong>Kategori</strong>.
        </div>
        @endforelse
    </div>
</div>
@endsection