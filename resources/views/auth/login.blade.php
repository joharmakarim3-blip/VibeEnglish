@extends('layouts.app')

@section('title', 'Masuk — VibeEnglish')

@section('content')
<div class="max-w-sm mx-auto bg-white p-6 sm:p-7 rounded-xl border border-[#e6e1d6] mt-6">
    <h1 class="text-xl font-bold text-[#14283f]">Masuk</h1>
    <p class="text-sm text-slate-500 mt-1 mb-5">Gunakan akun Admin atau Siswa VibeEnglish Anda.</p>

    <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
        @csrf
        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
        </div>
        <div>
            <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
            <input id="password" type="password" name="password" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
        </div>
        <button type="submit" class="w-full py-2.5 rounded-lg bg-[#14283f] text-white text-sm font-semibold hover:bg-[#1e3a59] transition">
            Masuk
        </button>
    </form>

    <p class="text-xs text-slate-500 text-center mt-5">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-[#14283f] hover:underline">Daftar di sini</a>
    </p>
</div>
@endsection
