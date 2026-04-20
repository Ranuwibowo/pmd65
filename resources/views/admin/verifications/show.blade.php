@extends('components.admin')

@section('CRUD')
<div class="ml-64 p-6">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Detail Verifikasi</h1>
            <p class="text-sm text-gray-500">Lihat informasi lengkap dan kelola status verifikasi.</p>
        </div>
        <a href="{{ route('admin.verifications.index') }}" class="rounded bg-gray-200 px-4 py-2 text-gray-700 hover:bg-gray-300">Kembali</a>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-xl border bg-white p-6 shadow-sm">
            <h2 class="text-xl font-semibold mb-4">Informasi Pendaftar</h2>
            <div class="space-y-3 text-sm text-gray-700">
                <div>
                    <span class="font-semibold">NIK:</span> {{ $verification->nik }}
                </div>
                <div>
                    <span class="font-semibold">Nama:</span> {{ $verification->user->nama_lengkap }}</div>
                <div>
                    <span class="font-semibold">Email:</span> {{ $verification->user->email }}</div>
                <div>
                    <span class="font-semibold">Asal Sekolah:</span> {{ optional($verification->user->mahasiswa)->asal_sekolah ?? '-' }}</div>
                <div>
                    <span class="font-semibold">Nilai Akhir:</span> {{ optional($verification->user->hasilUjian)->nilai_akhir ?? 'Belum tersedia' }}</div>
                <div>
                    <span class="font-semibold">Status Verifikasi:</span> <span class="capitalize">{{ $verification->status }}</span>
                </div>
            </div>
        </div>

        <div class="rounded-xl border bg-white p-6 shadow-sm">
            <h2 class="text-xl font-semibold mb-4">Bukti Dokumen</h2>
            <div class="space-y-6">
                <div>
                    <p class="font-semibold text-gray-700 mb-2">Foto KK</p>
                    <img src="{{ asset('storage/' . $verification->kk_path) }}" alt="Foto KK" class="h-48 w-full rounded object-cover border" />
                </div>
                <div>
                    <p class="font-semibold text-gray-700 mb-2">Foto Ijazah</p>
                    <img src="{{ asset('storage/' . $verification->ijazah_path) }}" alt="Foto Ijazah" class="h-48 w-full rounded object-cover border" />
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 rounded-xl border bg-white p-6 shadow-sm">
        <h2 class="text-xl font-semibold mb-4">Aksi Admin</h2>
        <div class="flex flex-col gap-3 sm:flex-row">
            <form method="POST" action="{{ route('admin.verifications.approve', $verification->id) }}" class="flex-1">
                @csrf
                <button type="submit" class="w-full rounded bg-green-600 px-4 py-3 text-white hover:bg-green-700">Approve</button>
            </form>
            <form method="POST" action="{{ route('admin.verifications.reject', $verification->id) }}" class="flex-1">
                @csrf
                <button type="submit" class="w-full rounded bg-red-600 px-4 py-3 text-white hover:bg-red-700">Reject</button>
            </form>
        </div>
    </div>
</div>
@endsection
