@extends('components.layout')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col items-center justify-center px-4 py-12">
    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-sm border border-gray-100 p-8">

        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Buat Akun</h1>
            <p class="mt-2 text-sm text-gray-500">Lengkapi data di bawah untuk memulai pendaftaran di Henker Univ.</p>
        </div>

        <form method="POST" action="{{ route('register.process') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="username" class="block text-sm font-semibold text-gray-700">Username</label>
                    <input id="username" type="text" name="username" value="{{ old('username') }}" required
                        placeholder="user123"
                        class="mt-1.5 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-900 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none" />
                    @error('username')<p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="nama_lengkap" class="block text-sm font-semibold text-gray-700">Nama Lengkap</label>
                    <input id="nama_lengkap" type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required
                        placeholder="Nama Sesuai Ijazah"
                        class="mt-1.5 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-900 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none" />
                    @error('nama_lengkap')<p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700">Alamat Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                    placeholder="nama@email.com"
                    class="mt-1.5 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-900 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none" />
                @error('email')<p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700">Password</label>
                    <input id="password" type="password" name="password" required
                        placeholder="••••••••"
                        class="mt-1.5 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-900 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none" />
                    @error('password')<p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-gray-700">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        placeholder="••••••••"
                        class="mt-1.5 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-900 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none" />
                </div>
            </div>

            <button type="submit" class="w-full rounded-xl bg-blue-600 px-4 py-3 text-sm font-bold text-white hover:bg-blue-700 transform transition-active active:scale-[0.98] shadow-lg shadow-blue-200 mt-4">
                Daftar Sekarang
            </button> 
        </form>

        <div class="mt-8 pt-6 border-t border-gray-100 text-center">
            <p class="text-sm text-gray-600">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-blue-600 font-bold hover:text-blue-700 hover:underline decoration-2 underline-offset-4">
                    Masuk di sini
                </a>
            </p>
        </div>
    </div>

    <p class="mt-8 text-xs text-gray-400 text-center">
        &copy; 2026 Henker University. Proses pendaftaran aman dan terenkripsi.
    </p>
</div>
@endsection
