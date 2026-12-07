@extends('layouts.app')

@section('content')
@php
$totalPets = $categories->sum('pets_count');
$topCategory = $categories->sortByDesc('pets_count')->first();
@endphp

<!-- 1. Header Halaman -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <span class="inline-flex items-center gap-1.5 text-[11px] font-extrabold uppercase tracking-wider text-amber-700 bg-amber-100/80 px-3 py-1 rounded-full mb-1.5">
            <i data-lucide="layers" class="w-3.5 h-3.5"></i> Master Data Shelter
        </span>
        <h1 class="text-2xl font-extrabold text-stone-900">Kelola Kategori Hewan</h1>
        <p class="text-xs text-stone-500 mt-0.5">Atur penggolongan jenis hewan untuk katalog publik dan form pendataan shelter.</p>
    </div>
    <a href="{{ route('admin.pets.index') }}"
        class="inline-flex items-center gap-2 bg-white hover:bg-stone-50 text-stone-700 border border-stone-200 font-bold px-4 py-2.5 rounded-xl text-xs shadow-2xs transition">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        <span>Ke Kelola Hewan</span>
    </a>
</div>

<!-- 2. Kartu Statistik Ringkas -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
    <div class="bg-white p-5 rounded-2xl border border-stone-200/90 shadow-xs flex items-center justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Total Jenis Kategori</p>
            <p class="text-3xl font-extrabold text-stone-900 mt-1">{{ $categories->count() }}</p>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
            <i data-lucide="folder-heart" class="w-6 h-6"></i>
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-stone-200/90 shadow-xs flex items-center justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Total Populasi Terdaftar</p>
            <p class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $totalPets }} <span class="text-sm font-bold text-stone-400">Ekor</span></p>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
            <i data-lucide="paw-print" class="w-6 h-6"></i>
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-stone-200/90 shadow-xs flex items-center justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Populasi Terbanyak</p>
            <p class="text-xl font-extrabold text-amber-600 mt-1.5">
                {{ $topCategory && $topCategory->pets_count > 0 ? $topCategory->name . ' (' . $topCategory->pets_count . ')' : 'Belum Ada' }}
            </p>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-orange-50 text-orange-600 flex items-center justify-center">
            <i data-lucide="award" class="w-6 h-6"></i>
        </div>
    </div>
</div>

<!-- 3. Layout 2 Kolom: Form Tambah (Kiri) & Tabel Interaktif (Kanan) -->
<div data-old-name="{{ old('name') }}"
    x-data="{
        newName: '',
        searchQuery: '',
        editModal: false,
        editId: null,
        editName: '',
        editAction: '',
        init() {
            this.newName = this.$el.dataset.oldName || '';
        },
        openEdit(id, name, actionUrl) {
            this.editId = id;
            this.editName = name;
            this.editAction = actionUrl;
            this.editModal = true;
        }
     }"
    class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

    <!-- Kolom Kiri: Form Tambah Kategori -->
    <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-stone-200/90 shadow-xs">
        <div class="flex items-center gap-2.5 mb-4">
            <span class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center">
                <i data-lucide="plus-circle" class="w-5 h-5"></i>
            </span>
            <div>
                <h2 class="text-base font-extrabold text-stone-900">Tambah Kategori Baru</h2>
                <p class="text-[11px] text-stone-500">Slug URL dibuat otomatis oleh sistem</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-stone-700 mb-1.5">Nama Jenis Hewan</label>
                <input type="text" name="name" x-model="newName" required
                    placeholder="Contoh: Kura-kura, Sugar Glider..."
                    class="w-full text-xs font-semibold">
                @error('name')
                <p class="text-red-600 text-[11px] font-semibold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Saran Cepat -->
            <div>
                <p class="text-[11px] font-bold text-stone-400 mb-1.5">Saran Cepat (Klik untuk mengisi):</p>
                <div class="flex flex-wrap gap-1.5">
                    @foreach(['Kura-kura', 'Sugar Glider', 'Ikan Hias', 'Iguana', 'Landak Mini'] as $preset)
                    <button type="button"
                        data-preset="{{ $preset }}"
                        @click="newName = $el.dataset.preset"
                        class="text-[11px] font-semibold px-2.5 py-1 rounded-lg bg-stone-100 hover:bg-amber-100 text-stone-600 hover:text-amber-800 transition">
                        + {{ $preset }}
                    </button>
                    @endforeach
                </div>
            </div>

            <button type="submit"
                class="w-full inline-flex items-center justify-center gap-1.5 bg-amber-600 hover:bg-amber-700 text-white font-bold py-2.5 px-4 rounded-xl text-xs shadow-xs transition">
                <i data-lucide="save" class="w-4 h-4"></i>
                <span>Simpan Kategori</span>
            </button>
        </form>

        <div class="mt-5 pt-4 border-t border-stone-100 flex items-start gap-2 text-[11px] text-stone-500">
            <i data-lucide="info" class="w-4 h-4 text-amber-600 shrink-0 mt-0.5"></i>
            <span>Kategori yang masih memiliki profil hewan terdaftar tidak dapat dihapus demi menjaga integritas data.</span>
        </div>
    </div>

    <!-- Kolom Kanan: Daftar Kategori -->
    <div class="lg:col-span-8 bg-white rounded-2xl border border-stone-200/90 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-stone-50/60">
            <div>
                <h2 class="text-base font-extrabold text-stone-900">Daftar Kategori Terdaftar</h2>
                <p class="text-[11px] text-stone-500">Distribusi populasi hewan di shelter berdasarkan kategori</p>
            </div>
            <div class="relative w-full sm:w-56">
                <input type="text" x-model="searchQuery" placeholder="Cari kategori..."
                    class="w-full text-xs pl-3 pr-8 py-2">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-stone-50 text-stone-400 uppercase text-[11px] tracking-wider border-b border-stone-200">
                        <th class="py-3.5 px-5 font-bold">Kategori & Slug</th>
                        <th class="py-3.5 px-5 font-bold">Proporsi Populasi</th>
                        <th class="py-3.5 px-5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($categories as $category)
                    @php
                    $percent = $totalPets > 0 ? round(($category->pets_count / $totalPets) * 100) : 0;
                    @endphp
                    <tr data-search-name="{{ strtolower($category->name) }}"
                        x-show="searchQuery === '' || $el.dataset.searchName.includes(searchQuery.toLowerCase())"
                        class="hover:bg-amber-50/30 transition">
                        <td class="py-4 px-5">
                            <div class="flex items-center gap-3">
                                <span class="w-9 h-9 rounded-xl bg-amber-100/80 text-amber-700 font-extrabold flex items-center justify-center text-sm shrink-0">
                                    {{ strtoupper(substr($category->name, 0, 1)) }}
                                </span>
                                <div>
                                    <p class="font-extrabold text-stone-900 text-sm">{{ $category->name }}</p>
                                    <span class="text-[11px] text-stone-400 font-mono">/{{ $category->slug }}</span>
                                </div>
                            </div>
                        </td>

                        <td class="py-4 px-5 w-56">
                            <div class="flex items-center justify-between text-[11px] font-bold mb-1">
                                <span class="text-stone-700">{{ $category->pets_count }} Ekor</span>
                                <span class="text-stone-400">{{ $percent }}%</span>
                            </div>
                            <div class="w-full h-2 bg-stone-100 rounded-full overflow-hidden">
                                <div class="h-full bg-amber-500 rounded-full"
                                    data-percent="{{ $percent }}"
                                    :style="'width: ' + $el.dataset.percent + '%'"></div>
                            </div>
                        </td>

                        <td class="py-4 px-5 text-right">
                            <div class="inline-flex items-center justify-end gap-1.5 font-bold">
                                <a href="{{ route('admin.pets.index', ['category' => $category->slug]) }}"
                                    class="px-2.5 py-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-700 text-[11px] transition">
                                    Lihat Hewan
                                </a>

                                @if(\Illuminate\Support\Facades\Route::has('admin.categories.update'))
                                <button type="button"
                                    data-id="{{ $category->id }}"
                                    data-name="{{ $category->name }}"
                                    data-url="{{ route('admin.categories.update', $category->id) }}"
                                    @click="openEdit($el.dataset.id, $el.dataset.name, $el.dataset.url)"
                                    class="px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-[11px] transition">
                                    Edit
                                </button>
                                @endif

                                @if($category->pets_count > 0)
                                <span title="Tidak dapat dihapus karena masih memiliki {{ $category->pets_count }} hewan"
                                    class="px-2.5 py-1.5 rounded-lg bg-stone-100 text-stone-400 text-[11px] cursor-not-allowed">
                                    Terkunci
                                </span>
                                @else
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Yakin ingin menghapus kategori {{ $category->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-2.5 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 text-[11px] transition">
                                        Hapus
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="p-10 text-center text-xs text-stone-400">
                            Belum ada kategori hewan yang terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Edit Kategori -->
    <div x-show="editModal" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/50 backdrop-blur-xs p-4">
        <div @click.outside="editModal = false"
            class="bg-white rounded-2xl border border-stone-200 shadow-xl max-w-md w-full p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-extrabold text-stone-900">Edit Nama Kategori</h3>
                <button type="button" @click="editModal = false" class="text-stone-400 hover:text-stone-700">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form :action="editAction" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-stone-700 mb-1">Nama Kategori</label>
                    <input type="text" name="name" x-model="editName" required class="w-full text-sm">
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="editModal = false"
                        class="px-4 py-2 rounded-xl text-xs font-bold bg-stone-100 text-stone-600 hover:bg-stone-200">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-5 py-2 rounded-xl text-xs font-bold bg-amber-600 text-white hover:bg-amber-700">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection