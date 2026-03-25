@extends('components.admin')

@section('title', 'TAMBAH PENDAFTAR')

@section('CRUD')
<div class="ml mt-10">

    <form class="max-w-sm mx-auto space-y-4" action="{{ route('admin.pendaftar.store') }}" method="POST">
        @csrf

        <div>
            <label for="username" class="block mb-2.5 text-sm font-medium text-heading">Username</label>
            <input type="text" name="username" value="{{ old('username') }}"
                class="bg-neutral-secondary-medium border @error('username') border-red-500 @else border-default-medium @enderror text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                placeholder="Masukkan username">
            @error('username')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block mb-2.5 text-sm font-medium text-heading">Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                class="bg-neutral-secondary-medium border @error('email') border-red-500 @else border-default-medium @enderror text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                placeholder="email@contoh.com">
            @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="nomor_hp" class="block mb-2.5 text-sm font-medium text-heading">Nomor HP</label>
            <input type="text" name="nomor_hp" value="{{ old('nomor_hp') }}"
                class="bg-neutral-secondary-medium border @error('nomor_hp') border-red-500 @else border-default-medium @enderror text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                placeholder="08123456789">
            @error('nomor_hp')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block mb-2.5 text-sm font-medium text-heading">Password</label>
            <input type="password" name="password"
                class="bg-neutral-secondary-medium border @error('password') border-red-500 @else border-default-medium @enderror text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body">
            @error('password')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block mb-2.5 text-sm font-medium text-heading">Konfirmasi Password</label>
            <input type="password" name="password_confirmation"
                class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body">
        </div>

        <hr class="border-default-medium">

        <div class="flex items-center gap-4">
            <button type="submit" class="bg-gradient-to-r from-green-500 to-yellow-500 py-2 px-3 rounded-base cursor-pointer hover:shadow-lg hover:opacity-90 transition font-medium text-white">
                Simpan Data
            </button>
            <a href="{{ route('admin.pendaftar.index') }}" class="text-sm text-gray-500 hover:underline">Batal</a>
        </div>
    </form>

</div>
@endsection
