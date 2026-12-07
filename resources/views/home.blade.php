@extends('layouts.app')

@section('content')
<!-- 1. Hero Slider Interaktif (Soft Strawberry Pink -> Cream -> Matcha Ombre) -->
@if($featuredPets->count() > 0)
<div data-total="{{ $featuredPets->count() }}"
    x-data="{
        active: 0,
        total: 0,
        timer: null,
        start() {
            this.total = Number(this.$el.dataset.total || 0);
            this.stop();
            if (this.total > 1) {
                this.timer = setInterval(() => { this.next(); }, 5000);
            }
        },
        stop() {
            if (this.timer) clearInterval(this.timer);
        },
        next() {
            this.active = (this.active + 1) % this.total;
        },
        prev() {
            this.active = (this.active - 1 + this.total) % this.total;
        },
        goTo(index) {
            this.active = Number(index);
        }
    }"
    x-init="start()"
    @mouseenter="stop()"
    @mouseleave="start()"
    class="relative paw-hero-ombre rounded-3xl overflow-hidden shadow-lg shadow-stone-900/10 mb-10 text-[#292124] select-none border-2 border-white/70">

    <!-- Dekorasi Cahaya Pastel Lembut -->
    <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 bg-white/35 rounded-full blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 -left-24 w-80 h-80 bg-[#fdebf0]/40 rounded-full blur-3xl"></div>

    <!-- Container Bertumpuk (Grid Stack) -->
    <div class="grid">
        @foreach($featuredPets as $index => $fPet)
        <div data-slide="{{ $index }}"
            x-show="active === Number($el.dataset.slide)"
            x-transition:enter="transition-all ease-out duration-500"
            x-transition:enter-start="opacity-0 translate-x-6"
            x-transition:enter-end="opacity-100 translate-x-0"
            x-transition:leave="transition-all ease-in duration-300"
            x-transition:leave-start="opacity-100 translate-x-0"
            x-transition:leave-end="opacity-0 -translate-x-6"
            class="col-start-1 row-start-1 grid md:grid-cols-2 items-center p-8 pb-20 md:p-12 md:pb-16 gap-8">

            <!-- Kolom Teks -->
            <div class="z-10">
                <span class="inline-flex items-center gap-1.5 bg-white/80 backdrop-blur-md border border-[#f2bccb] text-[#a32f53] text-xs uppercase tracking-wider px-3.5 py-1.5 rounded-full font-extrabold shadow-2xs">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5 inline"></i> Prioritas Adopsi • {{ $fPet->category->name }}
                </span>
                <h1 class="font-display text-3xl md:text-5xl font-bold mt-4 leading-tight text-[#261d20]">
                    Kenalan dengan {{ $fPet->name }}
                </h1>
                <p class="text-[#8f2d4b] mt-2 text-sm font-extrabold">
                    {{ $fPet->breed }} • {{ $fPet->age }} • {{ $fPet->gender }}
                </p>
                <p class="mt-4 text-sm md:text-[15px] text-[#382e31] leading-relaxed line-clamp-3 max-w-lg font-medium">
                    {{ $fPet->description }}
                </p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route('pets.show', $fPet->slug) }}"
                        class="inline-flex items-center gap-2 paw-btn-rose font-bold px-6 py-3 rounded-xl shadow-md hover:shadow-lg text-sm transition-all duration-200">
                        <span>Lihat Profil & Ajukan Adopsi</span>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Kolom Foto Hewan -->
            <div class="flex justify-center md:justify-end z-10">
                <div class="relative w-full max-w-md">
                    <img src="{{ $fPet->image ? asset('storage/'.$fPet->image) : 'https://placehold.co/600x420/fdebf0/b5385e?text='.$fPet->name }}"
                        alt="{{ $fPet->name }}"
                        class="rounded-2xl h-64 md:h-72 w-full object-cover shadow-xl border-4 border-white/80">
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Navigasi Titik & Tombol Chevron -->
    @if($featuredPets->count() > 1)
    <div class="absolute bottom-5 left-8 md:left-12 z-20 flex items-center gap-2">
        @foreach($featuredPets as $index => $fPet)
        <button type="button"
            data-dot="{{ $index }}"
            @click="goTo($el.dataset.dot)"
            aria-label="Slide {{ $index + 1 }}"
            :class="active === Number($el.dataset.dot) ? 'bg-[#df5880] w-8' : 'bg-white/80 hover:bg-white w-2.5'"
            class="h-2.5 rounded-full transition-all duration-300 shadow-2xs"></button>
        @endforeach
    </div>

    <div class="absolute bottom-4 right-8 md:right-12 z-20 flex items-center gap-2.5">
        <button type="button" @click="prev()" aria-label="Sebelumnya"
            class="w-10 h-10 rounded-full bg-white/80 hover:bg-white active:scale-95 backdrop-blur-md border border-white flex items-center justify-center text-[#3a6b2e] shadow-sm transition-all duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
            </svg>
        </button>
        <button type="button" @click="next()" aria-label="Berikutnya"
            class="w-10 h-10 rounded-full bg-white/80 hover:bg-white active:scale-95 backdrop-blur-md border border-white flex items-center justify-center text-[#3a6b2e] shadow-sm transition-all duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
            </svg>
        </button>
    </div>
    @endif
</div>
@endif

<!-- 2. Bar Statistik Shelter Berdimensi -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
    <div class="paw-card p-5 rounded-2xl border-2 shadow-md shadow-stone-900/5 text-center relative overflow-hidden">
        <div class="absolute inset-x-0 top-0 h-1.5 bg-[#df5880]"></div>
        <p class="font-display text-3xl md:text-4xl font-bold text-[#c9446c]">{{ $summary['available'] }}</p>
        <p class="text-[13px] font-bold text-stone-700 mt-1">Hewan Siap Diadopsi</p>
    </div>
    <div class="paw-card p-5 rounded-2xl border-2 shadow-md shadow-stone-900/5 text-center relative overflow-hidden">
        <div class="absolute inset-x-0 top-0 h-1.5 bg-[#5b944b]"></div>
        <p class="font-display text-3xl md:text-4xl font-bold text-[#497b3b]">{{ $summary['adopted'] }}</p>
        <p class="text-[13px] font-bold text-stone-700 mt-1">Berhasil Mendapat Rumah</p>
    </div>
    <div class="paw-card p-5 rounded-2xl border-2 shadow-md shadow-stone-900/5 text-center relative overflow-hidden">
        <div class="absolute inset-x-0 top-0 h-1.5 bg-[#e59866]"></div>
        <p class="font-display text-3xl md:text-4xl font-bold text-[#9c5a32]">{{ $summary['categories'] }}</p>
        <p class="text-[13px] font-bold text-stone-700 mt-1">Kategori Hewan</p>
    </div>
</div>

<!-- 3. Filter Kategori, Status & Pencarian -->
<div id="katalog" class="paw-card p-4 sm:p-5 rounded-2xl border-2 shadow-md shadow-stone-900/5 mb-8 flex flex-col lg:flex-row justify-between items-stretch lg:items-center gap-4">
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('home') }}"
            class="px-4 py-2 rounded-xl text-[13px] font-bold transition {{ !request('category') ? 'paw-btn-rose shadow-xs' : 'bg-[#fdf2f5] text-stone-700 border border-[#f2d0da] hover:bg-[#fbe3ea]' }}">
            Semua
        </a>
        @foreach($categories as $cat)
        <a href="{{ route('home', array_merge(request()->query(), ['category' => $cat->slug])) }}"
            class="px-4 py-2 rounded-xl text-[13px] font-bold transition {{ request('category') === $cat->slug ? 'paw-btn-rose shadow-xs' : 'bg-[#fdf2f5] text-stone-700 border border-[#f2d0da] hover:bg-[#fbe3ea]' }}">
            {{ $cat->name }} ({{ $cat->pets_count }})
        </a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('home') }}" class="flex flex-wrap sm:flex-nowrap w-full lg:w-auto gap-2">
        @if(request('category'))
        <input type="hidden" name="category" value="{{ request('category') }}">
        @endif
        <select name="status" onchange="this.form.submit()" class="text-[13px] font-bold text-stone-800">
            <option value="">Semua Status</option>
            <option value="Tersedia" {{ request('status') === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
            <option value="Sudah Diadopsi" {{ request('status') === 'Sudah Diadopsi' ? 'selected' : '' }}>Sudah Diadopsi</option>
        </select>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau ras..." class="text-[13px] font-medium w-full sm:w-56">
        <button type="submit" class="paw-btn-matcha px-5 py-2 rounded-xl text-[13px] font-bold shadow-xs transition">
            Cari
        </button>
    </form>
</div>

<!-- 4. Grid Katalog Hewan (Kartu Gading Hangat & Kontras Jelas) -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
    @forelse($pets as $pet)
    <div class="paw-card rounded-2xl shadow-md shadow-stone-900/8 border-2 overflow-hidden flex flex-col hover:shadow-xl hover:border-[#df5880] hover:-translate-y-1 transition-all duration-200 group">
        <div class="relative overflow-hidden border-b border-[#edd9df]">
            <img src="{{ $pet->image ? asset('storage/'.$pet->image) : 'https://placehold.co/400x300/fdebf0/b5385e?text='.$pet->name }}"
                alt="{{ $pet->name }}" class="h-52 w-full object-cover group-hover:scale-105 transition duration-300">
            <span class="absolute top-3 right-3 px-3 py-1 rounded-full text-xs font-extrabold shadow-sm
                    {{ $pet->status === 'Tersedia' ? 'bg-[#5b944b] text-white' : 'bg-stone-800 text-white' }}">
                {{ $pet->status }}
            </span>
            <span class="absolute bottom-3 left-3 bg-[#df5880]/95 backdrop-blur px-3 py-1 rounded-lg text-xs font-extrabold text-white shadow-sm">
                {{ $pet->category->name }}
            </span>
        </div>

        <div class="p-5 flex-grow flex flex-col justify-between">
            <div>
                <div class="flex justify-between items-center gap-2">
                    <h2 class="font-display text-xl font-bold text-stone-900 leading-snug">{{ $pet->name }}</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold shrink-0 border
                        {{ $pet->gender === 'Betina' ? 'paw-badge-rose' : 'paw-badge-matcha' }}">
                        {{ $pet->gender }}
                    </span>
                </div>
                <p class="text-[13px] font-bold text-stone-700 mt-1">{{ $pet->breed }} • {{ $pet->age }}</p>

                <!-- Badge Biaya Ganti Perawatan / Gratis Bersyarat -->
                <div class="mt-2.5 flex flex-wrap items-center gap-1.5">
                    @if(($pet->adoption_fee ?? 0) > 0)
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-extrabold paw-badge-rose border">
                        Biaya Perawatan: Rp {{ number_format($pet->adoption_fee, 0, ',', '.') }}
                    </span>
                    @else
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-extrabold paw-badge-matcha border">
                        Gratis Bersyarat
                    </span>
                    @endif
                </div>

                <p class="text-[13.5px] text-stone-700 mt-3 line-clamp-2 leading-relaxed font-medium">{{ $pet->description }}</p>
            </div>

            <a href="{{ route('pets.show', $pet->slug) }}"
                class="mt-5 block text-center w-full py-2.5 rounded-xl text-[13px] font-extrabold transition
                   {{ $pet->status === 'Tersedia' ? 'paw-btn-matcha shadow-xs' : 'bg-[#f1e7ea] text-stone-800 hover:bg-[#e5d5da]' }}">
                {{ $pet->status === 'Tersedia' ? 'Lihat Profil & Adopsi' : 'Lihat Detail' }}
            </a>
        </div>
    </div>
    @empty
    <div class="col-span-4 paw-card rounded-2xl border-2 p-12 text-center text-stone-700 font-semibold text-sm">
        Tidak ada profil hewan yang sesuai dengan filter pencarian.
    </div>
    @endforelse
</div>

<div class="mt-8">{{ $pets->links() }}</div>

<!-- 5. Bagian Alur Adopsi, Transparansi Biaya & Komitmen Shelter -->
<section class="mt-14 mb-8">
    <div class="paw-card rounded-3xl border-2 p-6 sm:p-10 shadow-lg shadow-stone-900/5">
        <div class="max-w-2xl mx-auto text-center mb-9">
            <span class="inline-block px-3.5 py-1 rounded-full paw-badge-rose border text-xs font-extrabold uppercase tracking-wider mb-2">
                Standar Seleksi & Kesejahteraan Hewan
            </span>
            <h2 class="font-display text-2xl sm:text-3xl font-bold text-stone-900">
                Bagaimana Proses Adopsi di PawHome?
            </h2>
            <p class="text-sm text-stone-700 mt-2 leading-relaxed font-medium">
                Kami tidak memperjualbelikan hewan untuk keuntungan komersial. Setiap adopsi melalui proses seleksi ketat demi memastikan sahabat berbulu mendapat keluarga yang bertanggung jawab.
            </p>
        </div>

        <!-- 4 Langkah Alur Adopsi -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Langkah 1 -->
            <div class="bg-[#fdf0f4] rounded-2xl p-5 border border-[#f2cdd8] shadow-2xs hover:shadow-md hover:-translate-y-0.5 transition">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 rounded-xl paw-btn-rose flex items-center justify-center shadow-2xs">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                    </div>
                    <span class="text-xs font-extrabold text-[#b5385e] bg-white/95 border border-[#f2cdd8] px-2.5 py-1 rounded-lg">Langkah 01</span>
                </div>
                <h3 class="font-display font-bold text-stone-900 text-base mb-1.5">Pilih Sahabat Baru</h3>
                <p class="text-[13px] text-stone-700 leading-relaxed">
                    Cek karakter, riwayat vaksin, serta keterangan biaya ganti perawatan (atau gratis bersyarat) pada profil hewan yang berstatus <strong>Tersedia</strong>.
                </p>
            </div>

            <!-- Langkah 2 -->
            <div class="bg-[#fbf5e8] rounded-2xl p-5 border border-[#eadcc0] shadow-2xs hover:shadow-md hover:-translate-y-0.5 transition">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 rounded-xl bg-[#c98449] text-white flex items-center justify-center shadow-2xs">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                        </svg>
                    </div>
                    <span class="text-xs font-extrabold text-[#8f5728] bg-white/95 border border-[#eadcc0] px-2.5 py-1 rounded-lg">Langkah 02</span>
                </div>
                <h3 class="font-display font-bold text-stone-900 text-base mb-1.5">Formulir & Screening</h3>
                <p class="text-[13px] text-stone-700 leading-relaxed">
                    Isi pernyataan kesiapan finansial perawatan rutin (pakan, vaksin, dokter hewan) serta persetujuan survei tempat tinggal.
                </p>
            </div>

            <!-- Langkah 3 -->
            <div class="bg-[#f1f7ea] rounded-2xl p-5 border border-[#d1e3be] shadow-2xs hover:shadow-md hover:-translate-y-0.5 transition">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 rounded-xl paw-btn-matcha flex items-center justify-center shadow-2xs">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                        </svg>
                    </div>
                    <span class="text-xs font-extrabold text-[#3a6b2e] bg-white/95 border border-[#d1e3be] px-2.5 py-1 rounded-lg">Langkah 03</span>
                </div>
                <h3 class="font-display font-bold text-stone-900 text-base mb-1.5">Wawancara & Perjanjian</h3>
                <p class="text-[13px] text-stone-700 leading-relaxed">
                    Pengurus memverifikasi kelayakan dan menerbitkan surat perjanjian adopsi (dilarang menelantarkan atau menjual kembali).
                </p>
            </div>

            <!-- Langkah 4 -->
            <div class="bg-[#eaf4e4] rounded-2xl p-5 border border-[#c3ddb4] shadow-2xs hover:shadow-md hover:-translate-y-0.5 transition">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 rounded-xl bg-[#497b3b] text-white flex items-center justify-center shadow-2xs">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                        </svg>
                    </div>
                    <span class="text-xs font-extrabold text-[#2e5724] bg-white/95 border border-[#c3ddb4] px-2.5 py-1 rounded-lg">Langkah 04</span>
                </div>
                <h3 class="font-display font-bold text-stone-900 text-base mb-1.5">Serah Terima & Update</h3>
                <p class="text-[13px] text-stone-700 leading-relaxed">
                    Cetak bukti ACC resmi untuk penjemputan di shelter, lalu kirimkan kabar foto perkembangan hewan secara berkala.
                </p>
            </div>
        </div>

        <!-- Bar Transparansi Biaya Shelter -->
        <div class="mt-7 pt-6 border-t border-[#ead5dc] flex flex-col md:flex-row items-start md:items-center justify-between gap-4 text-[13px]">
            <div class="flex items-start gap-3">
                <span class="w-9 h-9 rounded-xl paw-btn-matcha flex items-center justify-center shrink-0 mt-0.5 font-extrabold">Rp</span>
                <div>
                    <p class="font-extrabold text-stone-900">Mengapa Ada Biaya Ganti Perawatan pada Beberapa Hewan?</p>
                    <p class="text-stone-700 mt-0.5 leading-relaxed">
                        Nominal yang tertera bukanlah harga jual-beli komersial, melainkan subsidi ganti biaya vaksinasi, sterilisasi, dan pakan selama masa rehabilitasi di shelter.
                    </p>
                </div>
            </div>
            <a href="#katalog" class="shrink-0 paw-btn-matcha font-bold px-5 py-2.5 rounded-xl shadow-xs transition">
                Lihat Katalog Hewan
            </a>
        </div>
    </div>
</section>
@endsection