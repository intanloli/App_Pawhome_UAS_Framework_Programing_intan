@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 md:p-8 rounded-2xl border border-stone-200 shadow-sm">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-xl font-extrabold text-stone-900">Edit Profil: {{ $pet->name }}</h1>
        <a href="{{ route('admin.pets.index') }}" class="text-xs font-bold text-stone-500 hover:text-amber-600">&larr; Kembali</a>
    </div>

    <form method="POST" action="{{ route('admin.pets.update', $pet->id) }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-bold text-stone-700 mb-1">Jenis Hewan</label>
            <select name="category_id" class="w-full text-sm">
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ $pet->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-stone-700 mb-1">Nama Hewan</label>
                <input type="text" name="name" value="{{ old('name', $pet->name) }}" required class="w-full text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-stone-700 mb-1">Ras</label>
                <input type="text" name="breed" value="{{ old('breed', $pet->breed) }}" required class="w-full text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-stone-700 mb-1">Usia</label>
                <input type="text" name="age" value="{{ old('age', $pet->age) }}" required class="w-full text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-stone-700 mb-1">Jenis Kelamin</label>
                <select name="gender" class="w-full text-sm">
                    <option value="Jantan" {{ $pet->gender === 'Jantan' ? 'selected' : '' }}>Jantan</option>
                    <option value="Betina" {{ $pet->gender === 'Betina' ? 'selected' : '' }}>Betina</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-stone-700 mb-1">Status Adopsi</label>
                <select name="status" class="w-full text-sm">
                    <option value="Tersedia" {{ $pet->status === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="Sudah Diadopsi" {{ $pet->status === 'Sudah Diadopsi' ? 'selected' : '' }}>Sudah Diadopsi</option>
                </select>
            </div>
        </div>

        <!-- Biaya Ganti Perawatan & Lokasi -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-amber-50/60 p-4 rounded-xl border border-amber-200/80">
            <div>
                <label class="block text-xs font-bold text-stone-700 mb-1">Biaya Ganti Perawatan (Rp)</label>
                <input type="number" name="adoption_fee" value="{{ old('adoption_fee', $pet->adoption_fee ?? 0) }}" min="0" step="10000"
                    placeholder="Isi 0 jika Gratis" class="w-full text-sm">
                <span class="text-[11px] text-stone-500">Isi <strong>0</strong> untuk Gratis Bersyarat, atau nominal (misal: <code>250000</code>).</span>
            </div>
            <div>
                <label class="block text-xs font-bold text-stone-700 mb-1">Lokasi Shelter / Kota</label>
                <input type="text" name="location" value="{{ old('location', $pet->location ?? 'Shelter PawHome') }}"
                    placeholder="Contoh: Manado / Shelter Pusat" class="w-full text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-stone-700 mb-1">Status Vaksinasi</label>
                <input type="text" name="vaccine_status" value="{{ old('vaccine_status', $pet->vaccine_status) }}" required class="w-full text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-stone-700 mb-1">Info Kesehatan Tambahan</label>
                <input type="text" name="health_info" value="{{ old('health_info', $pet->health_info ?? '') }}"
                    placeholder="Contoh: Sudah Steril & Obat Cacing" class="w-full text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-stone-700 mb-1">No. WhatsApp Pengurus Shelter</label>
            <input type="text" name="whatsapp" value="{{ old('whatsapp', $pet->whatsapp ?? '') }}"
                placeholder="Contoh: 6281234567890" class="w-full text-sm">
        </div>

        <div>
            <label class="block text-xs font-bold text-stone-700 mb-1">Deskripsi Sifat & Kesehatan</label>
            <textarea name="description" rows="3" required class="w-full text-sm">{{ old('description', $pet->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold text-stone-700 mb-1">Ganti Foto Hewan (Opsional)</label>
            <input type="file" name="image" accept="image/*" class="w-full text-sm">
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_featured" id="is_featured" {{ $pet->is_featured ? 'checked' : '' }} class="rounded text-amber-600">
            <label for="is_featured" class="text-sm font-medium text-stone-700">Tampilkan di Slider Beranda (Prioritas)</label>
        </div>

        <button type="submit" class="bg-amber-600 text-white px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-amber-700 transition">
            Perbarui Data Hewan
        </button>
    </form>
</div>
@endsection