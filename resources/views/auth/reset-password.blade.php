@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-2xl border border-stone-200 shadow-sm">
    <h1 class="text-2xl font-extrabold text-center text-stone-900 mb-2">Buat Sandi Baru</h1>
    <p class="text-xs text-center text-stone-500 mb-6">
        Silakan masukkan kata sandi baru untuk mengamankan akun PawHome Anda.
    </p>

    @if (session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs font-semibold mb-4 flex items-center gap-2">
        <span>✅</span>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if ($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs mb-4">
        <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1.5">Email Akun</label>
            <input type="email" name="email" value="{{ old('email', $email) }}" readonly
                class="w-full text-sm bg-stone-100 text-stone-500 cursor-not-allowed">
        </div>

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1.5">Password Baru</label>
            <input type="password" name="password" placeholder="Minimal 6 karakter"
                required autofocus class="w-full text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1.5">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" placeholder="Ulangi password baru"
                required class="w-full text-sm">
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full bg-amber-600 text-white font-bold py-3 rounded-xl hover:bg-amber-700 text-sm transition shadow-sm">
                Simpan Password Baru
            </button>
        </div>
    </form>
</div>
@endsection
