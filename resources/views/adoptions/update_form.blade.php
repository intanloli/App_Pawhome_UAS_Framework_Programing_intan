@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-xl font-extrabold text-stone-900">Kabar Pasca-Adopsi: {{ $adoption->pet->name }}</h1>
            <p class="text-xs text-stone-500 mt-1">Bagikan kondisi terbaru dan foto {{ $adoption->pet->name }} di rumah barunya.</p>
        </div>
        <a href="{{ route('adoptions.my') }}" class="text-xs font-bold text-stone-500 hover:text-amber-600">&larr; Kembali</a>
    </div>

    <!-- Form Kirim Kabar Baru -->
    <div class="bg-white p-6 rounded-2xl border border-stone-200 shadow-sm">
        <form method="POST" action="{{ route('adoptions.updates.store', $adoption->id) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-stone-700 mb-1">Judul Kabar</label>
                <input type="text" name="title" required placeholder="Contoh: Minggu Pertama di Rumah Baru!" class="w-full text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-stone-700 mb-1">Cerita Perkembangan & Kondisi Kesehatan</label>
                <textarea name="story" rows="4" required placeholder="Ceritakan nafsu makan, adaptasi lingkungan, atau kebiasaan barunya..." class="w-full text-sm"></textarea>
            </div>
            <div>
                <label class="block text-xs font-bold text-stone-700 mb-1">Unggah Foto Terbaru (Opsional)</label>
                <input type="file" name="photo" accept="image/*" class="w-full text-sm">
            </div>
            <button type="submit" class="bg-amber-600 text-white px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-amber-700">
                Publikasikan Kabar
            </button>
        </form>
    </div>

    <!-- Riwayat Kabar yang Sudah Dikirim -->
    @if($adoption->updates->count() > 0)
    <div class="space-y-4">
        <h2 class="text-sm font-extrabold text-stone-800">Riwayat Kabar Sebelumnya</h2>
        @foreach($adoption->updates as $upd)
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-sm space-y-2">
            <div class="flex justify-between items-center">
                <h3 class="font-bold text-stone-900 text-sm">{{ $upd->title }}</h3>
                <span class="text-[11px] text-stone-400">{{ $upd->created_at->format('d M Y') }}</span>
            </div>
            <p class="text-xs text-stone-600 leading-relaxed">{{ $upd->story }}</p>
            @if($upd->photo)
            <img src="{{ asset('storage/'.$upd->photo) }}" class="rounded-xl max-h-60 object-cover border mt-2">
            @endif
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection