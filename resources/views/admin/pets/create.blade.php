@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl border shadow-sm">
    <h1 class="text-xl font-bold mb-6">Tambah Profil Hewan Baru</h1>

    <form method="POST" action="{{ route('admin.pets.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-medium">Jenis Hewan</label>
            <select name="category_id" class="mt-1 w-full rounded-lg border-gray-300 text-sm">
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium">Nama Hewan</label>
                <input type="text" name="name" required class="mt-1 w-full rounded-lg border-gray-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium">Ras</label>
                <input type="text" name="breed" required class="mt-1 w-full rounded-lg border-gray-300 text-sm">
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium">Usia</label>
                <input type="text" name="age" required placeholder="Contoh: 6 Bulan" class="mt-1 w-full rounded-lg border-gray-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium">Jenis Kelamin</label>
                <select name="gender" class="mt-1 w-full rounded-lg border-gray-300 text-sm">
                    <option value="Jantan">Jantan</option>
                    <option value="Betina">Betina</option>
                </select>
            </div>
        </div>
        <div>
            <label class="block text-xs font-medium">Status Vaksinasi</label>
            <input type="text" name="vaccine_status" required placeholder="Contoh: Sudah Vaksin Lengkap" class="mt-1 w-full rounded-lg border-gray-300 text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium">Deskripsi Sifat & Kesehatan</label>
            <textarea name="description" rows="3" required class="mt-1 w-full rounded-lg border-gray-300 text-sm"></textarea>
        </div>
        <div>
            <label class="block text-xs font-medium">Foto Hewan</label>
            <input type="file" name="image" accept="image/*" class="mt-1 w-full text-sm">
        </div>
        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_featured" id="is_featured" class="rounded text-amber-600">
            <label for="is_featured" class="text-sm">Tampilkan di Slider Beranda (Prioritas)</label>
        </div>
        <button type="submit" class="bg-amber-600 text-white px-6 py-2.5 rounded-lg text-sm font-semibold hover:bg-amber-700">
            Simpan Data Hewan
        </button>
    </form>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-xs font-bold text-stone-700 mb-1">Biaya Adopsi / Ganti Perawatan (Rp)</label>
        <input type="number" name="adoption_fee" value="{{ old('adoption_fee', $pet->adoption_fee ?? 0) }}" min="0"
            placeholder="Isi 0 jika Gratis" class="w-full text-sm">
        <span class="text-[11px] text-stone-400">Isi 0 untuk Adopsi Gratis, atau masukkan nominal (contoh: 500000).</span>
    </div>
    <div>
        <label class="block text-xs font-bold text-stone-700 mb-1">Lokasi Kota</label>
        <input type="text" name="location" value="{{ old('location', $pet->location ?? 'Shelter PawHome') }}"
            placeholder="Contoh: Manado / Surabaya" class="w-full text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-stone-700 mb-1">Status Kesehatan / Vaksin</label>
        <input type="text" name="health_info" value="{{ old('health_info', $pet->health_info ?? '') }}"
            placeholder="Contoh: Sudah Vaksin & Obat Cacing" class="w-full text-sm">
    </div>
    <div>
        <label class="block text-xs font-bold text-stone-700 mb-1">No. WhatsApp Pengurus / Pemilik</label>
        <input type="text" name="whatsapp" value="{{ old('whatsapp', $pet->whatsapp ?? '') }}"
            placeholder="Contoh: 6281234567890" class="w-full text-sm">
    </div>
</div>
@endsection