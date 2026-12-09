@extends('layouts.app')

@section('title', 'Daftar Siswa — VibeEnglish')

@section('content')
<div class="max-w-sm mx-auto bg-white p-6 sm:p-7 rounded-xl border border-[#e6e1d6] mt-6">
    <h1 class="text-xl font-bold text-[#14283f]">Daftar Anggota</h1>
    <p class="text-sm text-slate-500 mt-1 mb-5">Buat akun siswa untuk bergabung di VibeEnglish.</p>

    <form method="POST" action="{{ route('register.post') }}" class="space-y-3.5">
        @csrf
        <div>
            <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
        </div>
        <div>
            <label for="class_name" class="block text-xs font-semibold text-slate-700 mb-1">Kelas</label>
            <input id="class_name" type="text" name="class_name" value="{{ old('class_name') }}" placeholder="Contoh: XI-2" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
        </div>
        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
        </div>
        <div>
            <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
            <input id="password" type="password" name="password" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
        </div>
        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm focus:outline-none focus:border-[#14283f]">
        </div>
        <button type="submit" class="w-full py-2.5 rounded-lg bg-[#14283f] text-white text-sm font-semibold hover:bg-[#1e3a59] transition">
            Daftar
        </button>
    </form>

    <p class="text-xs text-slate-500 text-center mt-5">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-[#14283f] hover:underline">Masuk</a>
    </p>
</div>
@endsection
