@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-2xl border border-stone-200 shadow-sm">
    <h1 class="text-2xl font-extrabold text-center text-stone-900 mb-2">Lupa Sandi?</h1>
    <p class="text-xs text-center text-stone-500 mb-6">
        Masukkan email yang terdaftar untuk mengatur ulang kata sandi akun PawHome Anda.
    </p>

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
            <button type="submit" class="w-full bg-amber-600 text-white font-bold py-3 rounded-xl hover:bg-amber-700 text-sm transition shadow-sm">
                Verifikasi Email & Lanjut Reset
            </button>
        </div>
    </form>

    <div class="mt-6 pt-5 border-t border-stone-100 text-center">
        <p class="text-xs text-stone-500">
            Ingat kata sandi Anda?
            <a href="{{ route('login') }}" class="text-amber-600 font-bold hover:underline">Kembali ke Login</a>
        </p>
    </div>
</div>
@endsection
