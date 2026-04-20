@extends('components.layout')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col items-center justify-center px-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-gray-100 p-8">

        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Selamat Datang</h1>
            <p class="mt-2 text-sm text-gray-500">Silakan masuk ke akun pendaftar Anda</p>
        </div>

        <form method="POST" action="{{ route('login.process') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700">Alamat Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                    placeholder="nama@email.com"
                    class="mt-1.5 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-900 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none" />
                @error('email')<p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>@enderror
            </div>

            <div>
                <div class="flex justify-between items-center">
                    <label for="password" class="block text-sm font-semibold text-gray-700">Password</label>
                </div>
                <input id="password" type="password" name="password" required
                    placeholder="••••••••"
                    class="mt-1.5 w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-gray-900 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none" />
                @error('password')<p class="mt-1.5 text-xs text-red-600 font-medium">{{ $message }}</p>@enderror
            </div>

            <button type="submit" class="w-full rounded-xl bg-blue-600 px-4 py-3 text-sm font-bold text-white hover:bg-blue-700 transform transition-active active:scale-[0.98] shadow-lg shadow-blue-200">
                Masuk ke Dashboard
            </button>
        </form>

        <div class="mt-8 pt-6 border-t border-gray-100 text-center">
            <p class="text-sm text-gray-600">
                Belum memiliki akun?
                <a href="{{ route('register') }}" class="text-blue-600 font-bold hover:text-blue-700 hover:underline decoration-2 underline-offset-4">
                    Daftar Sekarang
                </a>
            </p>
        </div>
    </div>

    <p class="mt-8 text-xs text-gray-400">
        &copy; 2026 Henker University. Semua Hak Dilindungi.
    </p>
</div>
@endsection
