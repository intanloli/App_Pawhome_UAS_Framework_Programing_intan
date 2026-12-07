@extends('layouts.app')

@section('content')
<!-- 1. Header Halaman -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <span class="inline-flex items-center gap-1.5 text-xs font-extrabold uppercase tracking-wider paw-badge-rose border px-3.5 py-1 rounded-full mb-2">
            <i data-lucide="shield-check" class="w-3.5 h-3.5"></i> Verifikasi Akun & Kelayakan Hunian
        </span>
        <h1 class="font-display text-2xl sm:text-3xl font-bold text-stone-900">Pengaturan & Verifikasi Akun</h1>
        <p class="text-xs sm:text-sm text-stone-700 mt-1">
            Lengkapi kontak aktif, akun media sosial, dan foto area tempat tinggal untuk membuktikan keseriusan adopsi tanpa perlu mengunggah dokumen sensitif.
        </p>
    </div>
    <a href="{{ route('home') }}"
        class="inline-flex items-center gap-2 paw-card hover:bg-white text-stone-800 border-2 font-bold px-4 py-2.5 rounded-xl text-xs shadow-xs transition">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        <span>Kembali ke Katalog</span>
    </a>
</div>

<!-- 2. Banner Status Kepercayaan & Kelengkapan Akun -->
<div class="paw-card rounded-3xl border-2 p-6 shadow-md shadow-stone-900/5 mb-8">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="flex items-start gap-4">
            <div class="w-14 h-14 rounded-2xl flex items-center justify-center shrink-0 shadow-xs
                {{ $user->is_verified_adopter ? 'paw-btn-matcha' : 'paw-btn-rose' }}">
                <i data-lucide="{{ $user->is_verified_adopter ? 'badge-check' : 'user-check' }}" class="w-7 h-7"></i>
            </div>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="font-display text-xl font-bold text-stone-900">
                        {{ $user->is_verified_adopter ? 'Akun Pengadopsi Terverifikasi Asli' : 'Profil Verifikasi Belum Lengkap' }}
                    </h2>
                    @if($user->is_verified_adopter)
                    <span class="px-3 py-0.5 rounded-full text-xs font-extrabold paw-badge-matcha border">
                        ✓ Terpercaya (Anti-Scam)
                    </span>
                    @else
                    <span class="px-3 py-0.5 rounded-full text-xs font-extrabold paw-badge-rose border">
                        Wajib Dilengkapi
                    </span>
                    @endif
                </div>
                <p class="text-[13px] text-stone-700 mt-1 leading-relaxed max-w-2xl">
                    @if($user->is_verified_adopter)
                    Akun media sosial aktif, kontak WhatsApp, dan foto area tempat tinggal Anda sudah tersimpan. Pengurus shelter dapat memprioritaskan pengajuan adopsi Anda.
                    @else
                    Demi mencegah akun palsu dan memastikan hewan mendapat tempat tinggal yang aman, lengkapi data diri, media sosial aktif, dan foto area rumah/kandang di bawah ini.
                    @endif
                </p>
            </div>
        </div>

        <!-- Skor Kelengkapan -->
        <div class="w-full lg:w-64 bg-[#f6f1e9] p-4 rounded-2xl border border-[#e0d6c8]">
            <div class="flex items-center justify-between text-xs font-extrabold mb-1.5">
                <span class="text-stone-700">Kelengkapan Berkas</span>
                <span class="{{ $score === 100 ? 'text-[#3a6b2e]' : 'text-[#b5385e]' }}">{{ $score }}%</span>
            </div>
            <div class="w-full h-2.5 bg-white rounded-full overflow-hidden border border-[#e0d6c8]">
                <div class="h-full bg-gradient-to-r from-[#df5880] to-[#5b944b] rounded-full transition-all duration-500"
                    data-score="{{ $score }}"
                    x-init="$el.style.width = $el.dataset.score + '%'"></div>
            </div>
            <p class="text-[11px] text-stone-600 mt-1.5 font-medium">
                {{ $score === 100 ? 'Seluruh syarat verifikasi terpenuhi.' : 'Lengkapi data untuk mencapai 100%.' }}
            </p>
        </div>
    </div>
</div>

<!-- 3. Grid 2 Kolom: Kartu Akun & Password (Kiri) + Form Identitas & Hunian (Kanan) -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

    <!-- Kolom Kiri -->
    <div class="lg:col-span-4 space-y-6">
        <!-- Ringkasan Profil -->
        <div class="paw-card rounded-2xl border-2 p-6 shadow-md shadow-stone-900/5 text-center">
            <div class="w-24 h-24 mx-auto rounded-full overflow-hidden border-4 border-[#f2c6d4] shadow-sm bg-[#fdebf0] flex items-center justify-center">
                @if($user->avatar)
                <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                @else
                <span class="font-display text-3xl font-bold text-[#b5385e]">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </span>
                @endif
            </div>

            <h3 class="font-display text-xl font-bold text-stone-900 mt-3">{{ $user->name }}</h3>
            <p class="text-xs font-semibold text-stone-600">{{ $user->email }}</p>
            <p class="text-[11px] text-stone-500 mt-1">Bergabung sejak {{ $user->created_at->format('d M Y') }}</p>

            <div class="mt-4 pt-4 border-t border-[#ead5dc] text-left space-y-2 text-xs">
                <div class="flex items-center justify-between">
                    <span class="text-stone-600">No. WhatsApp</span>
                    <span class="font-bold text-stone-900">{{ $user->phone ?: 'Belum diisi' }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-stone-600">Media Sosial</span>
                    <span class="font-bold text-stone-900">{{ $user->nik ?: 'Belum diisi' }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-stone-600">Foto Area Rumah</span>
                    <span class="font-bold {{ $user->ktp_image ? 'text-[#3a6b2e]' : 'text-[#b5385e]' }}">
                        {{ $user->ktp_image ? '✓ Terunggah' : 'Belum diunggah' }}
                    </span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-stone-600">Jenis Hunian</span>
                    <span class="font-bold text-stone-900 truncate max-w-[150px]">{{ $user->housing_type ?: 'Belum diisi' }}</span>
                </div>
            </div>
        </div>

        <!-- Form Ubah Password -->
        <div class="paw-card rounded-2xl border-2 p-6 shadow-md shadow-stone-900/5">
            <div class="flex items-center gap-2.5 mb-4">
                <span class="w-9 h-9 rounded-xl paw-badge-rose border flex items-center justify-center">
                    <i data-lucide="lock" class="w-4 h-4"></i>
                </span>
                <div>
                    <h3 class="font-display text-base font-bold text-stone-900">Keamanan Password</h3>
                    <p class="text-[11px] text-stone-600">Ganti kata sandi akun secara berkala</p>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.password') }}" class="space-y-3.5 text-xs">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-bold text-stone-800 mb-1">Password Saat Ini</label>
                    <input type="password" name="current_password" required class="w-full text-xs">
                    @error('current_password')
                    <p class="text-rose-700 font-bold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-bold text-stone-800 mb-1">Password Baru (Min. 6 karakter)</label>
                    <input type="password" name="password" required class="w-full text-xs">
                    @error('password')
                    <p class="text-rose-700 font-bold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-bold text-stone-800 mb-1">Ulangi Password Baru</label>
                    <input type="password" name="password_confirmation" required class="w-full text-xs">
                </div>

                <button type="submit" class="w-full paw-btn-rose font-bold py-2.5 px-4 rounded-xl text-xs shadow-xs transition">
                    Perbarui Password
                </button>
            </form>
        </div>
    </div>

    <!-- Kolom Kanan: Formulir Data Diri & Kelayakan Hunian -->
    <div class="lg:col-span-8 paw-card rounded-2xl border-2 p-6 sm:p-8 shadow-md shadow-stone-900/5">
        <div class="flex items-center gap-3 pb-4 mb-6 border-b border-[#ead5dc]">
            <span class="w-10 h-10 rounded-xl paw-btn-matcha flex items-center justify-center shadow-2xs">
                <i data-lucide="home" class="w-5 h-5"></i>
            </span>
            <div>
                <h2 class="font-display text-xl font-bold text-stone-900">Data Diri & Kelayakan Calon Pengadopsi</h2>
                <p class="text-xs text-stone-600">Digunakan pengurus shelter untuk memastikan akun asli dan lingkungan rumah aman bagi hewan.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5 text-xs">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-stone-800 mb-1.5">Nama Lengkap <span class="text-rose-600">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full text-xs font-semibold">
                    @error('name')
                    <p class="text-rose-700 font-bold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-bold text-stone-800 mb-1.5">Username Media Sosial Aktif (IG / TikTok) <span class="text-rose-600">*</span></label>
                    <input type="text" name="nik" maxlength="20" value="{{ old('nik', $user->nik) }}"
                        placeholder="Contoh: @intanjelita" required class="w-full text-xs font-semibold">
                    @error('nik')
                    <p class="text-rose-700 font-bold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-bold text-stone-800 mb-1.5">Nomor WhatsApp Aktif <span class="text-rose-600">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                        placeholder="Contoh: 081234567890" required class="w-full text-xs font-semibold">
                    @error('phone')
                    <p class="text-rose-700 font-bold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-bold text-stone-800 mb-1.5">Pekerjaan / Sumber Penghasilan <span class="text-rose-600">*</span></label>
                    <input type="text" name="occupation" value="{{ old('occupation', $user->occupation) }}"
                        placeholder="Contoh: Karyawan Swasta, Wirausaha, Mahasiswa..." required class="w-full text-xs font-semibold">
                    @error('occupation')
                    <p class="text-rose-700 font-bold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-bold text-stone-800 mb-1.5">Status & Jenis Tempat Tinggal <span class="text-rose-600">*</span></label>
                    <select name="housing_type" required class="w-full text-xs font-semibold">
                        <option value="">-- Pilih Kondisi Hunian --</option>
                        @foreach([
                        'Rumah Pribadi (Berpagar / Aman)',
                        'Rumah Keluarga (Disetujui Penghuni Rumah)',
                        'Rumah Kontrakan (Pemilik Mengizinkan Hewan)',
                        'Kost / Apartemen Ramah Hewan (Pet-Friendly)'
                        ] as $house)
                        <option value="{{ $house }}" {{ old('housing_type', $user->housing_type) === $house ? 'selected' : '' }}>
                            {{ $house }}
                        </option>
                        @endforeach
                    </select>
                    @error('housing_type')
                    <p class="text-rose-700 font-bold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block font-bold text-stone-800 mb-1.5">Pengalaman Memelihara Hewan <span class="text-rose-600">*</span></label>
                    <select name="pet_experience" required class="w-full text-xs font-semibold">
                        <option value="">-- Pilih Pengalaman --</option>
                        @foreach([
                        'Sudah Berpengalaman (Pernah / Sedang Memelihara)',
                        'Pemula (Sudah Mempelajari Perawatan Dasar)',
                        'Pernah Merawat Hewan Keluarga'
                        ] as $exp)
                        <option value="{{ $exp }}" {{ old('pet_experience', $user->pet_experience) === $exp ? 'selected' : '' }}>
                            {{ $exp }}
                        </option>
                        @endforeach
                    </select>
                    @error('pet_experience')
                    <p class="text-rose-700 font-bold mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label class="block font-bold text-stone-800 mb-1.5">Alamat Domisili Lengkap (Untuk Survei / Serah Terima) <span class="text-rose-600">*</span></label>
                <textarea name="address" rows="3" required
                    placeholder="Tulis nama jalan, nomor rumah, kelurahan/desa, kecamatan, dan kota..."
                    class="w-full text-xs font-medium">{{ old('address', $user->address) }}</textarea>
                @error('address')
                <p class="text-rose-700 font-bold mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Upload Foto Profil & Foto Area Rumah -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div class="bg-[#fdf2f5] p-4 rounded-2xl border border-[#f2d0da] space-y-2">
                    <label class="block font-bold text-stone-800">Foto Profil Diri (Opsional)</label>
                    <input type="file" name="avatar" accept="image/*" class="w-full text-xs bg-white p-2 rounded-xl border border-[#e2cdd4]">
                    <p class="text-[11px] text-stone-600">Format JPG/PNG/WEBP maksimal 2 MB.</p>
                    @error('avatar')
                    <p class="text-rose-700 font-bold">{{ $message }}</p>
                    @enderror
                </div>

                <div class="bg-[#edf6e8] p-4 rounded-2xl border border-[#c5e0b8] space-y-2">
                    <label class="block font-bold text-stone-800">
                        Foto Area Rumah / Halaman / Kandang <span class="text-rose-600">{{ $user->ktp_image ? '' : '*' }}</span>
                    </label>
                    <input type="file" name="ktp_image" accept="image/*" class="w-full text-xs bg-white p-2 rounded-xl border border-[#c5e0b8]">
                    @if($user->ktp_image)
                    <div class="flex items-center justify-between pt-1">
                        <span class="text-[11px] font-bold text-[#3a6b2e]">✓ Foto area rumah sudah tersimpan</span>
                        <a href="{{ asset('storage/' . $user->ktp_image) }}" target="_blank"
                            class="text-[11px] font-extrabold underline text-[#3a6b2e]">
                            Lihat Foto
                        </a>
                    </div>
                    @else
                    <p class="text-[11px] text-stone-600">Unggah foto teras, halaman, atau area kandang sebagai bukti kesiapan hunian.</p>
                    @endif
                    @error('ktp_image')
                    <p class="text-rose-700 font-bold">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-3 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-[#ead5dc]">
                <p class="text-[11px] text-stone-600 flex items-center gap-1.5">
                    <i data-lucide="shield" class="w-4 h-4 text-[#5b944b] shrink-0"></i>
                    <span>Privasi terjaga tanpa unggah KTP online; identitas fisik cukup ditunjukkan saat penjemputan di shelter.</span>
                </p>
                <button type="submit"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 paw-btn-matcha font-extrabold px-6 py-3 rounded-xl text-xs shadow-sm transition">
                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                    <span>Simpan & Verifikasi Profil</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection