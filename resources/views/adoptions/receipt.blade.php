<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti ACC Adopsi - PawHome</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: #ffffff !important;
            }
        }
    </style>
</head>

<body class="bg-[#FFF9F5] text-stone-800 antialiased py-8 px-4">
    <div class="max-w-2xl mx-auto">
        <!-- Tombol Aksi (Sembunyi saat dicetak) -->
        <div class="no-print flex items-center justify-between mb-6">
            <a href="{{ url('/my-adoptions') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-rose-200 text-stone-700 hover:bg-rose-50 text-sm font-medium shadow-sm">
                &larr; Kembali ke Pengajuan Saya
            </a>
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#4E7A5B] hover:bg-[#3f644a] text-white text-sm font-semibold shadow-sm cursor-pointer">
                Cetak / Simpan PDF
            </button>
        </div>

        <!-- Lembar Bukti Resmi -->
        <div class="bg-white rounded-3xl border-2 border-rose-200 shadow-lg overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-[#F9D5DC] via-[#FFF3E6] to-[#DCECE0] px-8 py-6 border-b border-rose-100 flex items-center justify-between">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full bg-white/80 text-[#4E7A5B] text-xs font-bold tracking-wide uppercase mb-2">
                        Dokumen Resmi Penjemputan
                    </span>
                    <h1 class="text-2xl font-extrabold text-stone-800">PawHome Animal Shelter</h1>
                    <p class="text-xs text-stone-600 mt-0.5">Sistem Informasi Penampungan & Adopsi Hewan Terverifikasi</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-stone-500">Kode Registrasi</p>
                    <p class="text-lg font-extrabold text-rose-600">
                        {{ $adoption->code ?? 'PAW-' . str_pad($adoption->id, 5, '0', STR_PAD_LEFT) }}
                    </p>
                    <span class="inline-block mt-1 px-3 py-0.5 rounded-full bg-[#4E7A5B] text-white text-xs font-semibold">
                        {{ $adoption->status }}
                    </span>
                </div>
            </div>

            <!-- Isi Bukti -->
            <div class="p-8 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Data Pengadopsi -->
                    <div class="bg-[#FFF9F5] p-4 rounded-2xl border border-rose-100">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-rose-500 mb-3">Data Pengadopsi Terverifikasi</h2>
                        <div class="space-y-1.5 text-sm">
                            <p><span class="text-stone-500">Nama:</span> <strong>{{ $adoption->user->name }}</strong></p>
                            <p><span class="text-stone-500">Email:</span> {{ $adoption->user->email }}</p>
                            <p><span class="text-stone-500">WhatsApp:</span> {{ $adoption->phone ?? $adoption->user->phone ?? '-' }}</p>
                            <p><span class="text-stone-500">Media Sosial:</span> {{ $adoption->user->nik ?? '-' }}</p>
                            <p><span class="text-stone-500">Alamat:</span> {{ $adoption->address ?? $adoption->user->address ?? '-' }}</p>
                        </div>
                    </div>

                    <!-- Data Hewan -->
                    <div class="bg-[#F4FAF6] p-4 rounded-2xl border border-emerald-100">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-[#4E7A5B] mb-3">Data Satwa Diadopsi</h2>
                        <div class="space-y-1.5 text-sm">
                            <p><span class="text-stone-500">Nama Hewan:</span> <strong>{{ $adoption->pet->name }}</strong></p>
                            <p><span class="text-stone-500">Kategori:</span> {{ $adoption->pet->category->name ?? '-' }}</p>
                            <p><span class="text-stone-500">Ras / Jenis:</span> {{ $adoption->pet->breed ?? '-' }}</p>
                            <p><span class="text-stone-500">Kelamin / Usia:</span> {{ $adoption->pet->gender ?? '-' }} &bull; {{ $adoption->pet->age ?? '-' }}</p>
                            <p><span class="text-stone-500">Keterangan Biaya:</span>
                                <strong>
                                    @if(($adoption->pet->adoption_fee ?? 0) > 0)
                                    Rp {{ number_format($adoption->pet->adoption_fee, 0, ',', '.') }} (Ganti Perawatan)
                                    @else
                                    Gratis Bersyarat
                                    @endif
                                </strong>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Jadwal & Catatan Admin -->
                <div class="bg-amber-50/70 border border-amber-200 rounded-2xl p-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-amber-800 mb-1">Jadwal Penjemputan & Catatan Shelter</h3>
                    <p class="text-sm text-stone-700 leading-relaxed">
                        {{ $adoption->admin_notes ?? $adoption->notes ?? 'Pengajuan adopsi telah disetujui. Silakan tunjukkan bukti ACC ini kepada petugas shelter saat penjemputan hewan.' }}
                    </p>
                </div>

                <!-- Pernyataan Komitmen -->
                <div class="text-xs text-stone-500 border-t border-stone-100 pt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <p>Tanggal Persetujuan: <strong class="text-stone-700">{{ $adoption->updated_at->format('d M Y, H:i') }} WITA</strong></p>
                    <p class="italic text-[#4E7A5B] font-medium">&#10003; Terverifikasi oleh Admin PawHome</p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>