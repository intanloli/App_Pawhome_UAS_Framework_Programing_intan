@extends('layouts.app')

@section('content')
<!-- Header Banner & Breadcrumb Khas PawHome -->
<div class="bg-gradient-to-r from-amber-600 to-orange-500 rounded-3xl p-6 md:p-8 text-white mb-8 shadow-md">
    <nav class="flex items-center gap-2 text-xs text-amber-100 mb-2">
        <a href="{{ route('home') }}" class="hover:underline">Home</a>
        <span>/</span>
        <a href="{{ route('home', ['category' => $pet->category->slug]) }}" class="hover:underline">{{ $pet->category->name }}</a>
        <span>/</span>
        <span class="text-white font-semibold">{{ $pet->name }}</span>
    </nav>
    <h1 class="text-2xl md:text-3xl font-extrabold">{{ $pet->name }} — {{ $pet->breed }}</h1>
</div>

<!-- Konten Utama 2 Kolom -->
<div class="bg-white rounded-3xl border border-stone-200 shadow-sm p-6 md:p-8 mb-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- Kolom Kiri: Foto Hewan -->
        <div class="lg:col-span-5">
            <div class="relative rounded-2xl overflow-hidden border border-stone-200 bg-stone-100">
                <img src="{{ $pet->image ? asset('storage/'.$pet->image) : 'https://placehold.co/600x500/f5f5f4/78716c?text='.$pet->name }}"
                    alt="{{ $pet->name }}" class="w-full h-80 md:h-96 object-cover">
                <span class="absolute top-3 right-3 px-3.5 py-1 rounded-full text-xs font-bold shadow
                    {{ $pet->status === 'Tersedia' ? 'bg-emerald-500 text-white' : 'bg-stone-700 text-white' }}">
                    {{ $pet->status }}
                </span>
            </div>
        </div>

        <!-- Kolom Kanan: Info Detail, Biaya & Tombol Aksi -->
        <div class="lg:col-span-7 space-y-5">
            <div>
                <div class="flex flex-wrap items-center gap-3 text-xs text-stone-500 mb-2">
                    <span class="inline-flex items-center gap-1 font-semibold text-stone-700">
                        <i data-lucide="map-pin" class="w-4 h-4 inline text-amber-600"></i> {{ $pet->location ?? 'Shelter PawHome' }}
                    </span>
                    <span>•</span>
                    <span><i data-lucide="eye" class="w-4 h-4 inline text-stone-500"></i>Dilihat {{ $pet->views_count ?? 1 }} kali</span>
                    <span>•</span>
                    <span>Diposting {{ $pet->created_at->diffForHumans() }}</span>
                </div>

                <!-- Nominal Biaya Adopsi / Gratis -->
                <div class="mt-3">
                    @if(($pet->adoption_fee ?? 0) > 0)
                    <span class="text-xs uppercase tracking-wider font-bold text-stone-400 block">Biaya Ganti Perawatan & Adopsi</span>
                    <p class="text-3xl font-extrabold text-amber-600 mt-0.5">
                        Rp {{ number_format($pet->adoption_fee, 0, ',', '.') }}
                    </p>
                    @else
                    <span class="inline-block bg-emerald-50 border border-emerald-200 text-emerald-700 px-3.5 py-1.5 rounded-xl text-sm font-extrabold">
                        Gratis • Adopsi Murni (Tanpa Biaya)
                    </span>
                    @endif
                </div>
            </div>

            <!-- Ringkasan Spesifikasi Hewan -->
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 bg-stone-50 p-4 rounded-2xl border border-stone-200/80 text-xs">
                <div>
                    <span class="text-stone-400 block">Kategori</span>
                    <strong class="text-stone-800 text-sm">{{ $pet->category->name }}</strong>
                </div>
                <div>
                    <span class="text-stone-400 block">Ras / Jenis</span>
                    <strong class="text-stone-800 text-sm">{{ $pet->breed }}</strong>
                </div>
                <div>
                    <span class="text-stone-400 block">Usia & Kelamin</span>
                    <strong class="text-stone-800 text-sm">{{ $pet->age }} • {{ $pet->gender }}</strong>
                </div>
                @if($pet->health_info)
                <div class="col-span-2 sm:col-span-3 pt-2 border-t border-stone-200">
                    <span class="text-stone-400 block">Kesehatan & Vaksin</span>
                    <strong class="text-emerald-700 text-sm"><i data-lucide="stethoscope" class="w-4 h-4 inline text-emerald-600"></i>{{ $pet->health_info }}</strong>
                </div>
                @endif
            </div>

            <!-- Deskripsi -->
            <div>
                <h2 class="text-sm font-extrabold text-stone-900 mb-1.5">Deskripsi & Karakter</h2>
                <p class="text-sm text-stone-600 leading-relaxed">{{ $pet->description }}</p>
            </div>

            <!-- BAGIAN YANG DIUBAH: Pembedaan Tampilan Admin vs Pengadopsi -->
            @if(auth()->check() && auth()->user()->hasRole('admin'))
            <div class="mt-6 pt-6 border-t border-stone-200">
                <div class="p-6 rounded-2xl bg-emerald-50/80 border border-emerald-200">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-700 text-white text-[11px] font-bold uppercase tracking-wide">Mode Admin</span>
                        <h3 class="text-base font-extrabold text-stone-900">Panel Kontrol Pengurus Shelter</h3>
                    </div>
                    <p class="text-xs text-stone-600 leading-relaxed mb-4">
                        Anda sedang melihat profil <strong>{{ $pet->name }}</strong> sebagai <strong>Admin PawHome</strong>. Formulir pengajuan adopsi dinonaktifkan untuk akun pengurus shelter.
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('admin.pets.edit', $pet) }}"
                            class="inline-flex items-center gap-1.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold px-4 py-2.5 rounded-xl text-xs shadow-sm transition">
                            <i data-lucide="pencil" class="w-3.5 h-3.5"></i> Edit Data Hewan Ini
                        </a>
                        <a href="{{ route('admin.adoptions.index') }}"
                            class="inline-flex items-center gap-1.5 bg-white border border-stone-200 hover:bg-stone-50 text-stone-700 font-bold px-4 py-2.5 rounded-xl text-xs shadow-sm transition">
                            <i data-lucide="clipboard-check" class="w-3.5 h-3.5"></i> Verifikasi Pengajuan Adopsi
                        </a>
                    </div>
                </div>
            </div>
            @elseif($pet->status === 'Tersedia')
            <!-- Tombol Hubungi WhatsApp + Pengajuan Resmi (Untuk Pengunjung & User) -->
            <div class="pt-2 flex flex-wrap gap-3">
                @auth
                @php
                $waNumber = preg_replace('/[^0-9]/', '', $pet->whatsapp ?? '6281234567890');
                $waMessage = urlencode("Halo PawHome, saya " . Auth::user()->name . " tertarik dengan profil {$pet->name} ({$pet->breed}). Boleh tanya informasi lanjutannya?");
                @endphp
                <a href="https://wa.me/{{ $waNumber }}?text={{ $waMessage }}" target="_blank"
                    class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-5 py-3 rounded-xl text-xs shadow-sm transition">
                    <span><i data-lucide="message-circle" class="w-4 h-4 inline"></i> Hubungi via WhatsApp</span>
                </a>
                @else
                <a href="{{ route('login') }}"
                    class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-5 py-3 rounded-xl text-xs shadow-sm transition">
                    <span><i data-lucide="message-circle" class="w-4 h-4 inline"></i> Login untuk Hubungi WhatsApp</span>
                </a>
                @endauth
            </div>

            <!-- Formulir Pengajuan Adopsi Resmi -->
            <div class="mt-6 pt-6 border-t border-stone-200">
                <h3 class="text-base font-extrabold text-stone-900 mb-1">Ajukan Adopsi Resmi</h3>
                <p class="text-xs text-stone-500 mb-4">Lengkapi data kontak serta pernyataan komitmen di bawah ini untuk tahap screening pengurus shelter.</p>

                @auth
                <form method="POST" action="{{ route('adoptions.store', $pet->id) }}"
                    x-data="{
                              mainReason: 'Ingin menyelamatkan dan merawat hewan terlantar dengan penuh kasih sayang',
                              commitments: [],
                              extraNote: '',
                              errorMsg: '',
                              get compiledReason() {
                                  let text = 'Alasan Utama: ' + this.mainReason + '\n\n';
                                  text += 'Komitmen Screening & Kesiapan:\n';
                                  text += this.commitments.map(item => '✓ ' + item).join('\n');
                                  if (this.extraNote.trim() !== '') {
                                      text += '\n\nCatatan Tambahan Pemohon:\n' + this.extraNote.trim();
                                  }
                                  return text;
                              },
                              validateForm(e) {
                                  if (this.commitments.length < 4) {
                                      e.preventDefault();
                                      this.errorMsg = 'Harap centang seluruh 4 poin komitmen kesiapan & screening adopsi di atas sebelum mengirim pengajuan.';
                                  } else {
                                      this.errorMsg = '';
                                  }
                              }
                          }"
                    @submit="validateForm($event)"
                    class="space-y-4">
                    @csrf

                    <!-- Input Hidden yang Mengirimkan Hasil Gabungan Pilihan ke Controller -->
                    <input type="hidden" name="reason" :value="compiledReason">

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">Nomor WhatsApp Aktif</label>
                            <input type="text" name="phone" required placeholder="0812xxxxxxxx" class="w-full text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">Alamat Domisili Lengkap</label>
                            <input type="text" name="address" required placeholder="Nama jalan, kelurahan, kota" class="w-full text-xs">
                        </div>
                    </div>

                    <!-- 1. Pilihan Alasan Utama -->
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">Alasan Utama Mengadopsi</label>
                        <select x-model="mainReason" class="w-full text-xs font-medium text-stone-800">
                            <option value="Ingin menyelamatkan dan merawat hewan terlantar dengan penuh kasih sayang">
                                Ingin menyelamatkan & merawat hewan terlantar dengan penuh kasih sayang
                            </option>
                            <option value="Mencari sahabat atau teman pendamping di rumah">
                                Mencari sahabat / teman pendamping di rumah
                            </option>
                            <option value="Sudah berpengalaman memelihara hewan sejenis dan siap menambah anggota baru">
                                Sudah berpengalaman memelihara hewan sejenis sebelumnya
                            </option>
                            <option value="Memiliki lingkungan rumah dan waktu luang yang memadai untuk merawat hewan">
                                Memiliki lingkungan rumah & waktu luang yang memadai untuk merawat hewan
                            </option>
                        </select>
                    </div>

                    <!-- 2. Checklist Komitmen Screening, Finansial & Perjanjian Hukum -->
                    <div class="bg-amber-50/70 border border-amber-200/90 rounded-2xl p-4 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-extrabold text-amber-900">Pernyataan Kesiapan & Screening Adopsi (Wajib Disetujui)</span>
                            <span class="text-[11px] font-bold text-amber-700" x-text="commitments.length + '/4 disetujui'"></span>
                        </div>

                        <label class="flex items-start gap-2.5 cursor-pointer text-xs text-stone-700 leading-relaxed">
                            <input type="checkbox" x-model="commitments"
                                value="Kesiapan Finansial Mandiri: Sanggup menanggung biaya rutin pakan berkualitas, vaksinasi tahunan, sterilisasi, serta biaya dokter hewan jika sakit mendadak."
                                class="mt-0.5 rounded border-stone-300 text-amber-600 focus:ring-amber-500">
                            <span>
                                <strong class="text-stone-900">Kesiapan Finansial Perawatan Rutin:</strong> Meskipun tanpa mahar jual-beli, saya mampu menanggung biaya rutin hewan ke depannya (pakan berkualitas, vaksinasi tahunan, sterilisasi, hingga dokter hewan jika sakit mendadak).
                            </span>
                        </label>

                        <label class="flex items-start gap-2.5 cursor-pointer text-xs text-stone-700 leading-relaxed">
                            <input type="checkbox" x-model="commitments"
                                value="Screening Ketat & Survei Rumah: Bersedia mengikuti sesi wawancara singkat serta survei lokasi tempat tinggal oleh pengurus shelter."
                                class="mt-0.5 rounded border-stone-300 text-amber-600 focus:ring-amber-500">
                            <span>
                                <strong class="text-stone-900">Bersedia Mengikuti Screening Ketat:</strong> Saya siap mengikuti proses wawancara dan survei kelayakan rumah oleh pengurus shelter sebelum serah terima hewan.
                            </span>
                        </label>

                        <label class="flex items-start gap-2.5 cursor-pointer text-xs text-stone-700 leading-relaxed">
                            <input type="checkbox" x-model="commitments"
                                value="Perjanjian Moral & Hukum: Berjanji menandatangani surat perjanjian adopsi (dilarang menelantarkan, memperjualbelikan kembali, atau membiakkan sembarangan)."
                                class="mt-0.5 rounded border-stone-300 text-amber-600 focus:ring-amber-500">
                            <span>
                                <strong class="text-stone-900">Surat Perjanjian Moral & Hukum:</strong> Saya bersedia menandatangani surat perjanjian adopsi yang mengikat (dilarang menelantarkan, memperjualbelikan kembali, atau membiakkan hewan secara sembarangan).
                            </span>
                        </label>

                        <label class="flex items-start gap-2.5 cursor-pointer text-xs text-stone-700 leading-relaxed">
                            <input type="checkbox" x-model="commitments"
                                value="Persetujuan Keluarga & Update Berkala: Seluruh penghuni rumah menyetujui adopsi dan siap mengirim kabar foto perkembangan hewan pasca-adopsi."
                                class="mt-0.5 rounded border-stone-300 text-amber-600 focus:ring-amber-500">
                            <span>
                                <strong class="text-stone-900">Persetujuan Keluarga & Kabar Berkala:</strong> Seluruh anggota keluarga di rumah setuju dan saya bersedia mengirimkan kabar perkembangan hewan setelah diadopsi.
                            </span>
                        </label>
                    </div>

                    <!-- 3. Kolom Cerita Sendiri (Opsional di Bagian Paling Akhir) -->
                    <div>
                        <label class="block text-xs font-bold text-stone-700 mb-1">
                            Catatan Tambahan / Pengalaman Memelihara <span class="font-normal text-stone-400">(Opsional — isi jika ingin menambahkan cerita sendiri)</span>
                        </label>
                        <textarea x-model="extraNote" rows="2"
                            placeholder="Contoh: Di rumah sudah ada kandang indoor dan halaman berpagar aman..."
                            class="w-full text-xs"></textarea>
                    </div>

                    <!-- Pesan Peringatan Jika Belum Centang Semua Komitmen -->
                    <div x-show="errorMsg" x-cloak class="bg-red-50 border border-red-200 text-red-700 px-4 py-2.5 rounded-xl text-xs font-semibold" x-text="errorMsg"></div>

                    <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white font-bold px-6 py-3 rounded-xl text-xs shadow-sm transition">
                        Kirim Pengajuan Adopsi
                    </button>
                </form>
                @else
                <div class="bg-amber-50 border border-amber-200 p-4 rounded-2xl text-xs text-amber-900 flex items-center justify-between gap-4">
                    <span>Silakan login atau daftar akun terlebih dahulu untuk mengajukan adopsi resmi.</span>
                    <a href="{{ route('login') }}" class="bg-amber-600 text-white px-4 py-2 rounded-xl font-bold shrink-0">Login Sekarang</a>
                </div>
                @endauth
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Bagian Bawah: Hewan Serupa Lainnya -->
@if(isset($relatedPets) && $relatedPets->count() > 0)
<div class="mb-8">
    <h2 class="text-xl font-extrabold text-stone-900 mb-5">Sahabat {{ $pet->category->name }} Lainnya</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($relatedPets as $rel)
        <a href="{{ route('pets.show', $rel->slug) }}" class="bg-white rounded-2xl border border-stone-200 overflow-hidden hover:shadow-md transition group">
            <img src="{{ $rel->image ? asset('storage/'.$rel->image) : 'https://placehold.co/400x300/f5f5f4/78716c?text='.$rel->name }}"
                alt="{{ $rel->name }}" class="h-44 w-full object-cover group-hover:scale-105 transition duration-300">
            <div class="p-4">
                <h3 class="font-extrabold text-stone-900 text-sm">{{ $rel->name }}</h3>
                <p class="text-xs text-stone-500 mt-0.5"><i data-lucide="map-pin" class="w-4 h-4 inline text-amber-600"></i> {{ $rel->location ?? 'Shelter PawHome' }}</p>
                <p class="text-xs font-extrabold text-amber-600 mt-2">
                    {{ ($rel->adoption_fee ?? 0) > 0 ? 'Rp ' . number_format($rel->adoption_fee, 0, ',', '.') : 'Gratis Adopsi' }}
                </p>
            </div>
        </a>
        @endforeach
    </div>
</div>
@endif
@endsection