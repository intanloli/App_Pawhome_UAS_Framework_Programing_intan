@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-2xl border border-stone-200 shadow-sm">
    <h1 class="text-2xl font-extrabold text-center text-stone-900 mb-2">Lupa Sandi?</h1>
    <p class="text-xs text-center text-stone-500 mb-6">
        Masukkan alamat email yang terdaftar untuk memverifikasi akun dan membuat kata sandi baru.
    </p>

    @if (session('reset_link'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 p-4 rounded-2xl text-xs mb-5 space-y-3">
        <div class="flex items-start gap-2 font-semibold">
            <span>✅</span>
            <span>{{ session('success') }}</span>
        </div>
        <div class="bg-white border border-emerald-200/80 rounded-xl p-3 space-y-2">
            <p class="text-[11px] text-stone-500">
                Akun terverifikasi: <strong class="text-stone-800">{{ session('target_email') }}</strong>
            </p>
            <a href="{{ session('reset_link') }}"
                class="block w-full text-center bg-emerald-700 hover:bg-emerald-800 text-white font-bold py-2.5 px-4 rounded-xl transition shadow-sm">
                Verifikasi & Buat Password Baru →
            </a>
        </div>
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

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1.5">Email Terdaftar</label>
            <input type="email" name="email" value="{{ old('email') }}"
                placeholder="Masukkan email akun Anda"
                required autofocus class="w-full text-sm">
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-bold py-3 rounded-xl text-sm transition shadow-sm">
                Verifikasi Email Akun
            </button>
        </div>
    </form>

    <div class="mt-6 pt-5 border-t border-stone-100 text-center">
        <p class="text-xs text-stone-500">
            Ingat kata sandi Anda?
            <a href="{{ route('login') }}" class="text-rose-600 font-bold hover:underline">Kembali ke Login</a>
        </p>
    </div>
</div>
@endsection