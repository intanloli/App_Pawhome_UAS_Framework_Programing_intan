@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-2xl border border-stone-200 shadow-sm">
    <h1 class="text-2xl font-extrabold text-center text-stone-900 mb-2">Login ke PawHome</h1>
    <p class="text-xs text-center text-stone-500 mb-6">Masuk untuk mengelola pengajuan adopsi sahabat baru Anda.</p>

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

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-xs font-semibold text-stone-700 mb-1.5">Email</label>
            <input type="email" name="email"
                value="{{ old('email', session('registered_email')) }}"
                placeholder="Masukkan email Anda"
                required autofocus class="w-full text-sm">
        </div>

        <!-- Password dengan Ikon Mata & Tautan Lupa Sandi -->
        <div x-data="{ show: false }">
            <div class="flex items-center justify-between mb-1.5">
                <label class="block text-xs font-semibold text-stone-700">Password</label>
                <a href="{{ route('password.request') }}" class="text-xs font-semibold text-rose-500 hover:text-rose-600 hover:underline">
                    Lupa sandi?
                </a>
            </div>
            <div class="relative">
                <input :type="show ? 'text' : 'password'" name="password"
                    placeholder="Masukkan password Anda"
                    required style="padding-right: 2.75rem !important;"
                    class="w-full text-sm">
                <button type="button" @click="show = !show" title="Lihat/Sembunyikan Password"
                    class="absolute inset-y-0 right-0 px-3 flex items-center text-stone-400 hover:text-stone-700">
                    <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <svg x-show="show" x-cloak xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                </button>
            </div>
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full bg-amber-600 text-white font-bold py-3 rounded-xl hover:bg-amber-700 text-sm transition shadow-sm">
                Masuk Sekarang
            </button>
        </div>
    </form>

    <div class="mt-6 pt-5 border-t border-stone-100 text-center">
        <p class="text-xs text-stone-500">
            Belum punya akun pengadopsi?
            <a href="{{ route('register') }}" class="text-amber-600 font-bold hover:underline">Daftar di sini</a>
        </p>
    </div>
</div>
@endsection