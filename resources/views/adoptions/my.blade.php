@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row justify-between md:items-center gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-stone-900">Dashboard Pengajuan Adopsi</h1>
        <p class="text-xs text-stone-500 mt-1">Kelola pengajuan adopsi, pantau verifikasi shelter, cetak bukti, dan kirim kabar hewan.</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('home') }}" class="bg-amber-600 text-white px-4 py-2.5 rounded-xl text-xs font-bold hover:bg-amber-700 shadow-sm">
            + Ajukan Adopsi Baru
        </a>
    </div>
</div>

<!-- 3 Kartu Statistik User -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-stone-500">Total Pengajuan</p>
            <p class="text-2xl font-extrabold text-stone-900 mt-1">{{ $stats['total'] }}</p>
        </div>
        <span class="bg-stone-100 p-3 rounded-xl text-lg"><i data-lucide="clipboard-list" class="w-5 h-5 text-stone-600"></i></span>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-stone-500">Menunggu Verifikasi</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $stats['pending'] }}</p>
        </div>
        <span class="bg-amber-50 p-3 rounded-xl text-lg"><i data-lucide="clock" class="w-5 h-5 text-amber-600"></i></span>
    </div>
    <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-stone-500">Adopsi Disetujui</p>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $stats['approved'] }}</p>
        </div>
        <span class="bg-emerald-50 p-3 rounded-xl text-lg"><i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600"></i></span>
    </div>
</div>

<!-- Tab Filter Status -->
<div class="flex flex-wrap gap-2 mb-4">
    @foreach(['' => 'Semua', 'Menunggu Verifikasi' => 'Menunggu Verifikasi', 'Disetujui' => 'Disetujui', 'Ditolak' => 'Ditolak'] as $val => $label)
    <a href="{{ route('adoptions.my', $val ? ['status' => $val] : []) }}"
        class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ request('status', '') === $val ? 'bg-amber-600 text-white' : 'bg-white border border-stone-200 text-stone-600 hover:bg-stone-100' }}">
        {{ $label }}
    </a>
    @endforeach
</div>

<!-- Tabel Pengajuan dengan Modal Detail -->
<div class="bg-white rounded-2xl shadow-sm border border-stone-200 overflow-x-auto" x-data="{ selected: null }">
    <table class="w-full text-sm text-left">
        <thead class="bg-stone-50 border-b border-stone-200 text-stone-600 uppercase text-xs">
            <tr>
                <th class="px-6 py-3.5">Kode Adopsi</th>
                <th class="px-6 py-3.5">Hewan</th>
                <th class="px-6 py-3.5">Tanggal</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5">Catatan Shelter</th>
                <th class="px-6 py-3.5 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-200">
            @forelse($adoptions as $item)
            <tr class="hover:bg-stone-50/70">
                <td class="px-6 py-4 font-mono font-bold text-amber-600">{{ $item->adoption_code }}</td>
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        <img src="{{ $item->pet->image ? asset('storage/'.$item->pet->image) : 'https://placehold.co/100x100/f5f5f4/78716c?text='.$item->pet->name }}"
                            class="w-10 h-10 rounded-lg object-cover border">
                        <div>
                            <a href="{{ route('pets.show', $item->pet->slug) }}" class="font-bold text-stone-900 hover:text-amber-600">
                                {{ $item->pet->name }}
                            </a>
                            <span class="block text-xs text-stone-500">{{ $item->pet->category->name }}</span>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 text-xs text-stone-500">{{ $item->created_at->format('d M Y') }}</td>
                <td class="px-6 py-4">
                    <span class="px-3 py-1 rounded-full text-xs font-bold
                        {{ $item->status === 'Disetujui' ? 'bg-emerald-100 text-emerald-700' : ($item->status === 'Ditolak' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                        {{ $item->status }}
                    </span>
                </td>
                <td class="px-6 py-4 text-xs text-stone-600 max-w-xs">{{ $item->admin_note ?? '-' }}</td>
                <td class="px-6 py-4 text-right space-x-2 whitespace-nowrap">
                    <button type="button"
                        @click="selected = {{ Js::from([
                                'code' => $item->adoption_code,
                                'pet' => $item->pet->name,
                                'phone' => $item->phone,
                                'address' => $item->address,
                                'reason' => $item->reason,
                                'status' => $item->status,
                                'note' => $item->admin_note ?? 'Belum ada catatan dari pengurus shelter.'
                            ]) }}"
                        class="text-xs font-bold text-blue-600 hover:underline">
                        Detail
                    </button>

                    @if($item->status === 'Disetujui')
                    <a href="{{ route('adoptions.updates.create', $item->id) }}"
                        class="text-xs font-bold text-amber-600 hover:underline">
                        <i data-lucide="camera" class="w-3.5 h-3.5 inline"></i> Kirim Kabar
                    </a>
                    <a href="{{ route('adoptions.receipt', $item->id) }}" target="_blank"
                        class="text-xs font-bold text-emerald-600 hover:underline">
                        <i data-lucide="printer" class="w-3.5 h-3.5 inline"></i> Cetak Bukti
                    </a>
                    @elseif($item->status === 'Menunggu Verifikasi')
                    <form method="POST" action="{{ route('adoptions.destroy', $item->id) }}" class="inline" onsubmit="return confirm('Batalkan pengajuan adopsi ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs text-red-600 hover:underline font-bold">Batalkan</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-stone-500 text-sm">
                    Belum ada data pengajuan adopsi pada kategori ini.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Modal Detail Pengajuan (Alpine.js) -->
    <div x-show="selected" x-cloak class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
        <div @click.away="selected = null" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl space-y-4">
            <div class="flex justify-between items-center border-b pb-3">
                <h3 class="font-extrabold text-stone-900">Detail Pengajuan <span class="text-amber-600 font-mono" x-text="selected?.code"></span></h3>
                <button @click="selected = null" class="text-stone-400 hover:text-stone-700 font-bold">&times;</button>
            </div>
            <div class="text-xs space-y-2.5 text-stone-700">
                <p><strong>Hewan Diajukan:</strong> <span x-text="selected?.pet"></span></p>
                <p><strong>WhatsApp Pemohon:</strong> <span x-text="selected?.phone"></span></p>
                <p><strong>Alamat Rumah:</strong> <span x-text="selected?.address"></span></p>
                <div class="bg-stone-50 p-3 rounded-xl border">
                    <strong class="block mb-1">Alasan & Kesiapan:</strong>
                    <p x-text="selected?.reason"></p>
                </div>
                <div class="bg-amber-50 p-3 rounded-xl border border-amber-200">
                    <strong class="block mb-1 text-amber-800">Catatan Shelter:</strong>
                    <p x-text="selected?.note"></p>
                </div>
            </div>
            <button @click="selected = null" class="w-full bg-stone-800 text-white py-2 rounded-xl text-xs font-bold">Tutup</button>
        </div>
    </div>
</div>
<p class="whitespace-pre-line leading-relaxed" x-text="selected?.reason"></p>
@endsection