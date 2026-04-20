@extends('components.layout')

@section('content')
<div class="min-h-screen bg-slate-50 flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-2xl rounded-3xl bg-white p-8 shadow-xl">
        <h1 class="text-3xl font-semibold text-slate-900">Selamat datang</h1>
        <p class="mt-2 text-slate-600">Halo, {{ $user->nama_lengkap }}. Anda berhasil masuk sebagai mahasiswa baru.</p>
        <a href="{{route('logout')}}">Logout</a>
        <div class="mt-8 rounded-3xl border border-slate-200 bg-slate-50 p-6">
            <h2 class="text-xl font-semibold text-slate-900">Ringkasan Akun</h2>
            <div class="mt-4 space-y-3 text-slate-700">
                <div class="flex flex-col gap-1 rounded-xl bg-white p-4 shadow-sm">
                    <span class="text-sm font-medium text-slate-500">Nama</span>
                    <span class="text-slate-900">{{ $user->nama_lengkap }}</span>
                </div>
                <div class="flex flex-col gap-1 rounded-xl bg-white p-4 shadow-sm">
                    <span class="text-sm font-medium text-slate-500">Email</span>
                    <span class="text-slate-900">{{ $user->email }}</span>
                </div>
                @if($user->mahasiswa?->nim)
                    <div class="flex flex-col gap-1 rounded-xl bg-white p-4 shadow-sm">
                        <span class="text-sm font-medium text-slate-500">NIM</span>
                        <span class="text-slate-900">{{ $user->mahasiswa->nim }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
