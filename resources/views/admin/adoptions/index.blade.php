@extends('layouts.app')

@section('content')
@php
$pendingCount = $adoptions->whereIn('status', ['Menunggu Verifikasi', 'Pending'])->count();
$approvedCount = $adoptions->where('status', 'Disetujui')->count();
$rejectedCount = $adoptions->where('status', 'Ditolak')->count();
@endphp

<!-- 1. Header Halaman -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <span class="inline-flex items-center gap-1.5 text-[11px] font-extrabold uppercase tracking-wider text-amber-700 bg-amber-100/80 px-3 py-1 rounded-full mb-1.5">
            <i data-lucide="clipboard-check" class="w-3.5 h-3.5"></i> Seleksi & Kelayakan Pengadopsi
        </span>
        <h1 class="text-2xl font-extrabold text-stone-900">Verifikasi Pengajuan Adopsi</h1>
        <p class="text-xs text-stone-500 mt-0.5">Periksa berkas komitmen calon pengadopsi secara menyeluruh sebelum menyetujui atau menjadwalkan penjemputan.</p>
    </div>
</div>

<!-- 2. Kartu Statistik Ringkas -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
    <div class="bg-white p-5 rounded-2xl border border-amber-200/80 shadow-xs flex items-center justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Belum Diverifikasi</p>
            <p class="text-3xl font-extrabold text-amber-600 mt-1">{{ $pendingCount }}</p>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
            <i data-lucide="clock" class="w-6 h-6"></i>
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-emerald-200/80 shadow-xs flex items-center justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Sudah Disetujui (ACC)</p>
            <p class="text-3xl font-extrabold text-emerald-600 mt-1">{{ $approvedCount }}</p>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
            <i data-lucide="check-circle-2" class="w-6 h-6"></i>
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-stone-200/90 shadow-xs flex items-center justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-stone-400">Ditolak</p>
            <p class="text-3xl font-extrabold text-stone-700 mt-1">{{ $rejectedCount }}</p>
        </div>
        <div class="w-11 h-11 rounded-2xl bg-red-50 text-red-500 flex items-center justify-center">
            <i data-lucide="x-circle" class="w-6 h-6"></i>
        </div>
    </div>
</div>

<!-- 3. Bilah Tab Status & Jendela Tinjau Berkas (Alpine.js) -->
<div x-data="{
        activeTab: 'pending',
        search: '',
        reviewModal: false,
        dossier: {
            action: '',
            code: '',
            date: '',
            userName: '',
            userEmail: '',
            phone: '',
            wa: '',
            address: '',
            petName: '',
            petCat: '',
            petBreed: '',
            petFee: '',
            petImg: '',
            reason: '',
            status: '',
            note: ''
        },
        openReview(el) {
            this.dossier = {
                action: el.dataset.action,
                code: el.dataset.code,
                date: el.dataset.date,
                userName: el.dataset.userName,
                userEmail: el.dataset.userEmail,
                phone: el.dataset.phone,
                wa: el.dataset.wa,
                address: el.dataset.address,
                petName: el.dataset.petName,
                petCat: el.dataset.petCat,
                petBreed: el.dataset.petBreed,
                petFee: el.dataset.petFee,
                petImg: el.dataset.petImg,
                reason: el.dataset.reason,
                status: el.dataset.status,
                note: el.dataset.note
            };
            this.reviewModal = true;
        },
        matchesFilter(rowStatus, searchText) {
            const tabOk =
                this.activeTab === 'all' ||
                (this.activeTab === 'pending' && (rowStatus === 'Menunggu Verifikasi' || rowStatus === 'Pending')) ||
                (this.activeTab === 'approved' && rowStatus === 'Disetujui') ||
                (this.activeTab === 'rejected' && rowStatus === 'Ditolak');

            const searchOk =
                this.search.trim() === '' ||
                searchText.includes(this.search.toLowerCase());

            return tabOk && searchOk;
        }
     }">

    <!-- Bar Navigasi Bilah Status & Pencarian -->
    <div class="bg-white p-4 rounded-2xl border border-stone-200/90 shadow-xs mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <!-- Bilah Tab Pemisah -->
        <div class="flex flex-wrap gap-2">
            <button type="button" @click="activeTab = 'pending'"
                :class="activeTab === 'pending' ? 'bg-amber-600 text-white shadow-xs' : 'bg-stone-100 text-stone-600 hover:bg-stone-200'"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition">
                <span>Belum Diverifikasi</span>
                <span :class="activeTab === 'pending' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800'"
                    class="px-2 py-0.5 rounded-full text-[11px] font-extrabold">
                    {{ $pendingCount }}
                </span>
            </button>

            <button type="button" @click="activeTab = 'approved'"
                :class="activeTab === 'approved' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-stone-100 text-stone-600 hover:bg-stone-200'"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition">
                <span>Sudah Disetujui (ACC)</span>
                <span :class="activeTab === 'approved' ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800'"
                    class="px-2 py-0.5 rounded-full text-[11px] font-extrabold">
                    {{ $approvedCount }}
                </span>
            </button>

            <button type="button" @click="activeTab = 'rejected'"
                :class="activeTab === 'rejected' ? 'bg-red-600 text-white shadow-xs' : 'bg-stone-100 text-stone-600 hover:bg-stone-200'"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition">
                <span>Ditolak</span>
                <span :class="activeTab === 'rejected' ? 'bg-white/20 text-white' : 'bg-red-100 text-red-700'"
                    class="px-2 py-0.5 rounded-full text-[11px] font-extrabold">
                    {{ $rejectedCount }}
                </span>
            </button>

            <button type="button" @click="activeTab = 'all'"
                :class="activeTab === 'all' ? 'bg-stone-800 text-white shadow-xs' : 'bg-stone-100 text-stone-600 hover:bg-stone-200'"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition">
                <span>Semua ({{ $adoptions->count() }})</span>
            </button>
        </div>

        <!-- Pencarian Cepat -->
        <div class="w-full lg:w-64">
            <input type="text" x-model="search" placeholder="Cari kode, nama pemohon, hewan..."
                class="w-full text-xs">
        </div>
    </div>

    <!-- Tabel Daftar Pengajuan -->
    <div class="bg-white rounded-2xl shadow-xs border border-stone-200/90 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left border-collapse">
                <thead class="bg-stone-50/90 border-b border-stone-200 text-stone-500 uppercase text-[11px] tracking-wider">
                    <tr>
                        <th class="px-5 py-3.5 font-bold">Kode & Waktu</th>
                        <th class="px-5 py-3.5 font-bold">Calon Pengadopsi</th>
                        <th class="px-5 py-3.5 font-bold">Hewan Diajukan</th>
                        <th class="px-5 py-3.5 font-bold">Ringkasan Alasan</th>
                        <th class="px-5 py-3.5 font-bold">Status & Keterangan Shelter</th>
                        <th class="px-5 py-3.5 font-bold text-right">Pemeriksaan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($adoptions as $item)
                    @php
                    $cleanPhone = preg_replace('/[^0-9]/', '', $item->phone ?? '');
                    if (str_starts_with($cleanPhone, '0')) {
                    $cleanPhone = '62' . substr($cleanPhone, 1);
                    }
                    $petFeeLabel = ($item->pet->adoption_fee ?? 0) > 0
                    ? 'Biaya Perawatan: Rp ' . number_format($item->pet->adoption_fee, 0, ',', '.')
                    : 'Gratis Bersyarat (Rp 0)';
                    $petImgUrl = $item->pet->image
                    ? asset('storage/' . $item->pet->image)
                    : 'https://placehold.co/120x120/f5f5f4/78716c?text=' . urlencode($item->pet->name);
                    $searchKeywords = strtolower($item->adoption_code . ' ' . $item->user->name . ' ' . $item->pet->name . ' ' . $item->pet->category->name);
                    @endphp
                    <tr data-status="{{ $item->status }}"
                        data-search="{{ $searchKeywords }}"
                        x-show="matchesFilter($el.dataset.status, $el.dataset.search)"
                        class="hover:bg-amber-50/30 transition align-top">

                        <!-- Kode & Tanggal -->
                        <td class="px-5 py-4 whitespace-nowrap">
                            <span class="font-mono font-extrabold text-amber-700 bg-amber-50 border border-amber-200/70 px-2.5 py-1 rounded-lg inline-block">
                                {{ $item->adoption_code }}
                            </span>
                            <span class="block text-[11px] text-stone-400 mt-1.5">
                                {{ $item->created_at->format('d M Y, H:i') }}
                            </span>
                        </td>

                        <!-- Calon Pengadopsi -->
                        <td class="px-5 py-4">
                            <p class="font-extrabold text-stone-900 text-sm">{{ $item->user->name }}</p>
                            <p class="text-xs text-stone-600 font-medium mt-0.5">{{ $item->phone }}</p>
                            <p class="text-[11px] text-stone-400 mt-0.5 max-w-[210px] line-clamp-2">{{ $item->address }}</p>
                        </td>

                        <!-- Hewan -->
                        <td class="px-5 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-2.5">
                                <img src="{{ $petImgUrl }}" alt="{{ $item->pet->name }}"
                                    class="w-10 h-10 rounded-xl object-cover border border-stone-200 shrink-0">
                                <div>
                                    <a href="{{ route('pets.show', $item->pet->slug) }}" target="_blank"
                                        class="font-extrabold text-stone-900 hover:text-amber-600 text-sm">
                                        {{ $item->pet->name }}
                                    </a>
                                    <span class="block text-[11px] text-stone-500">{{ $item->pet->category->name }} • {{ $item->pet->breed }}</span>
                                </div>
                            </div>
                        </td>

                        <!-- Ringkasan Alasan -->
                        <td class="px-5 py-4 max-w-xs">
                            <p class="text-xs text-stone-700 line-clamp-2 leading-relaxed">{{ $item->reason }}</p>
                            <span class="inline-flex items-center gap-1 mt-1.5 text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md">
                                ✓ 4 Komitmen Screening Dicentang
                            </span>
                        </td>

                        <!-- Status & Keterangan Keputusan -->
                        <td class="px-5 py-4 max-w-[240px]">
                            @if($item->status === 'Disetujui')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-emerald-100 text-emerald-800">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                Disetujui (ACC)
                            </span>
                            <p class="text-[11px] text-emerald-800 bg-emerald-50/80 border border-emerald-200/80 rounded-lg px-2.5 py-1.5 mt-2 leading-relaxed">
                                <strong>Jadwal / Catatan:</strong> {{ $item->admin_note ?: 'Silakan jemput hewan sesuai jam operasional shelter.' }}
                            </p>
                            @elseif($item->status === 'Ditolak')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-red-100 text-red-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                                Ditolak
                            </span>
                            @if($item->admin_note)
                            <p class="text-[11px] text-red-700 bg-red-50/80 border border-red-200/80 rounded-lg px-2.5 py-1.5 mt-2 leading-relaxed">
                                <strong>Alasan Penolakan:</strong> {{ $item->admin_note }}
                            </p>
                            @endif
                            @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold bg-amber-100 text-amber-800">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                Menunggu Verifikasi
                            </span>
                            <p class="text-[11px] text-stone-400 mt-1.5">Belum ada keputusan admin</p>
                            @endif
                        </td>

                        <!-- Tombol Buka Jendela Tinjau Berkas -->
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            <button type="button"
                                data-action="{{ route('admin.adoptions.updateStatus', $item->id) }}"
                                data-code="{{ $item->adoption_code }}"
                                data-date="{{ $item->created_at->format('d M Y, H:i') }}"
                                data-user-name="{{ $item->user->name }}"
                                data-user-email="{{ $item->user->email ?? '-' }}"
                                data-phone="{{ $item->phone }}"
                                data-wa="{{ $cleanPhone }}"
                                data-address="{{ $item->address }}"
                                data-pet-name="{{ $item->pet->name }}"
                                data-pet-cat="{{ $item->pet->category->name }}"
                                data-pet-breed="{{ $item->pet->breed }} ({{ $item->pet->age }})"
                                data-pet-fee="{{ $petFeeLabel }}"
                                data-pet-img="{{ $petImgUrl }}"
                                data-reason="{{ $item->reason }}"
                                data-status="{{ $item->status }}"
                                data-note="{{ $item->admin_note ?? '' }}"
                                @click="openReview($el)"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold transition shadow-2xs
                                            {{ in_array($item->status, ['Menunggu Verifikasi', 'Pending'])
                                                ? 'bg-amber-600 hover:bg-amber-700 text-white'
                                                : 'bg-stone-100 hover:bg-stone-200 text-stone-800' }}">
                                <i data-lucide="file-search" class="w-4 h-4"></i>
                                <span>{{ in_array($item->status, ['Menunggu Verifikasi', 'Pending']) ? 'Tinjau Berkas' : 'Detail & Ubah' }}</span>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-stone-500 text-xs">
                            Belum ada pengajuan adopsi yang masuk.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 4. Modal Tinjau Berkas Lengkap Calon Pengadopsi -->
    <div x-show="reviewModal" x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-stone-900/60 backdrop-blur-xs p-4 overflow-y-auto">
        <div @click.outside="reviewModal = false"
            class="bg-white rounded-3xl border border-stone-200 shadow-2xl max-w-3xl w-full overflow-hidden my-8">

            <!-- Header Modal -->
            <div class="px-6 py-4 bg-stone-900 text-white flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-xl bg-amber-500 text-stone-950 flex items-center justify-center font-extrabold">
                        <i data-lucide="file-check-2" class="w-5 h-5"></i>
                    </span>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-base font-extrabold">Berkas Pengajuan Adopsi</h3>
                            <span x-text="dossier.code" class="font-mono text-xs bg-amber-500/20 text-amber-300 border border-amber-400/30 px-2 py-0.5 rounded-md font-bold"></span>
                        </div>
                        <p class="text-[11px] text-stone-400">Diajukan pada <span x-text="dossier.date"></span></p>
                    </div>
                </div>
                <button type="button" @click="reviewModal = false" class="text-stone-400 hover:text-white p-1">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Isi Berkas -->
            <div class="p-6 space-y-5 max-h-[80vh] overflow-y-auto text-xs">

                <!-- Grid Profil Pemohon & Profil Hewan -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Kartu Pemohon -->
                    <div class="bg-stone-50 p-4 rounded-2xl border border-stone-200/80 space-y-2.5">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-stone-400">Identitas Calon Pengadopsi</span>
                            <a x-show="dossier.wa"
                                :href="'https://wa.me/' + dossier.wa + '?text=' + encodeURIComponent('Halo ' + dossier.userName + ', kami dari pengurus Shelter PawHome ingin mengonfirmasi pengajuan adopsi (' + dossier.code + ') untuk ' + dossier.petName + '.')"
                                target="_blank"
                                class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold transition">
                                <span>Chat WhatsApp</span>
                            </a>
                        </div>
                        <div>
                            <p x-text="dossier.userName" class="text-base font-extrabold text-stone-900"></p>
                            <p x-text="dossier.userEmail" class="text-[11px] text-stone-500"></p>
                        </div>
                        <div class="pt-1 border-t border-stone-200/70 space-y-1 text-stone-700">
                            <p><strong>No. HP / WA:</strong> <span x-text="dossier.phone"></span></p>
                            <p><strong>Alamat Tempat Tinggal:</strong> <span x-text="dossier.address"></span></p>
                        </div>
                    </div>

                    <!-- Kartu Hewan -->
                    <div class="bg-amber-50/60 p-4 rounded-2xl border border-amber-200/80 flex items-center gap-4">
                        <img :src="dossier.petImg" :alt="dossier.petName"
                            class="w-20 h-20 rounded-2xl object-cover border-2 border-white shadow-xs shrink-0">
                        <div class="space-y-1">
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-amber-700">Hewan yang Diajukan</span>
                            <p x-text="dossier.petName" class="text-base font-extrabold text-stone-900"></p>
                            <p class="text-stone-600 font-semibold">
                                <span x-text="dossier.petCat"></span> • <span x-text="dossier.petBreed"></span>
                            </p>
                            <span x-text="dossier.petFee"
                                class="inline-block px-2.5 py-0.5 rounded-md bg-white border border-amber-200 text-[11px] font-bold text-amber-800"></span>
                        </div>
                    </div>
                </div>

                <!-- Alasan Lengkap yang Diisi Pemohon -->
                <div class="bg-white p-4 rounded-2xl border border-stone-200 space-y-2">
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-stone-500 block">
                        Alasan Mengadopsi & Rencana Perawatan dari Pemohon
                    </span>
                    <div x-text="dossier.reason"
                        class="p-3.5 rounded-xl bg-stone-50 border border-stone-200/80 text-stone-800 leading-relaxed whitespace-pre-line font-medium"></div>
                </div>

                <!-- Rincian 4 Poin Komitmen Screening yang Dicentang Pemohon -->
                <div class="bg-emerald-50/60 p-4 rounded-2xl border border-emerald-200/80 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-800">
                            Pernyataan Komitmen Wajib (Telah Disetujui & Dicentang Pemohon)
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-600 text-white text-[10px] font-extrabold">4 / 4 Terpenuhi</span>
                    </div>
                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[11px] text-emerald-950">
                        <li class="flex items-start gap-2 bg-white/90 p-2.5 rounded-xl border border-emerald-200/60">
                            <span class="text-emerald-600 font-extrabold mt-0.5">✓</span>
                            <span><strong>Kesiapan Finansial:</strong> Sanggup menanggung biaya pakan berkualitas, vaksin rutin, dan dokter hewan.</span>
                        </li>
                        <li class="flex items-start gap-2 bg-white/90 p-2.5 rounded-xl border border-emerald-200/60">
                            <span class="text-emerald-600 font-extrabold mt-0.5">✓</span>
                            <span><strong>Kelayakan Lingkungan:</strong> Tempat tinggal aman dan bersedia disurvei oleh pengurus shelter.</span>
                        </li>
                        <li class="flex items-start gap-2 bg-white/90 p-2.5 rounded-xl border border-emerald-200/60">
                            <span class="text-emerald-600 font-extrabold mt-0.5">✓</span>
                            <span><strong>Perjanjian Anti-Eksploitasi:</strong> Berkomitmen tidak menelantarkan atau memperjualbelikan hewan kembali.</span>
                        </li>
                        <li class="flex items-start gap-2 bg-white/90 p-2.5 rounded-xl border border-emerald-200/60">
                            <span class="text-emerald-600 font-extrabold mt-0.5">✓</span>
                            <span><strong>Laporan Pasca-Adopsi:</strong> Bersedia mengirim foto dan kabar perkembangan hewan secara berkala.</span>
                        </li>
                    </ul>
                </div>

                <!-- Form Keputusan Admin Shelter -->
                <form :action="dossier.action" method="POST" class="bg-stone-50 p-4 rounded-2xl border border-stone-200 space-y-3">
                    @csrf
                    @method('PATCH')

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <label class="block text-xs font-extrabold text-stone-800">
                            Catatan Resmi Shelter / Jadwal Penjemputan
                        </label>
                        <div class="flex flex-wrap gap-1.5">
                            <button type="button"
                                @click="dossier.note = 'Berkas disetujui (ACC). Silakan jemput hewan di shelter pada hari Sabtu pukul 10.00 - 15.00 WITA dengan membawa KTP & pet cargo.'"
                                class="text-[10px] font-bold px-2.5 py-1 rounded-lg bg-emerald-100 hover:bg-emerald-200 text-emerald-800 transition">
                                + Template Jadwal Jemput
                            </button>
                            <button type="button"
                                @click="dossier.note = 'Mohon maaf, pengajuan belum dapat disetujui karena kondisi lingkungan tempat tinggal belum sesuai dengan kebutuhan hewan ini.'"
                                class="text-[10px] font-bold px-2.5 py-1 rounded-lg bg-red-100 hover:bg-red-200 text-red-700 transition">
                                + Template Alasan Tolak
                            </button>
                        </div>
                    </div>

                    <textarea name="admin_note" rows="2" x-model="dossier.note"
                        placeholder="Tulis jadwal penjemputan, syarat yang harus dibawa, atau alasan penolakan untuk dibaca pemohon..."
                        class="w-full text-xs"></textarea>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-end gap-2.5 pt-1">
                        <button type="button" @click="reviewModal = false"
                            class="px-4 py-2.5 rounded-xl text-xs font-bold bg-white border border-stone-300 text-stone-600 hover:bg-stone-100 transition">
                            Tutup
                        </button>
                        <button type="submit" name="status" value="Ditolak"
                            class="px-5 py-2.5 rounded-xl text-xs font-bold bg-red-600 hover:bg-red-700 text-white shadow-xs transition">
                            ✕ Tolak Pengajuan
                        </button>
                        <button type="submit" name="status" value="Disetujui"
                            class="px-6 py-2.5 rounded-xl text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs transition">
                            ✓ Setujui Pengajuan (ACC)
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection