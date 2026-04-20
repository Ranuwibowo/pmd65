@extends('components.admin')

@section('CRUD')
<div class="ml-64 p-6">
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-3xl font-bold text-gray-800">Verifikasi Mahasiswa Baru</h1>
        @if(session('success'))
            <div class="rounded bg-blue-100 px-4 py-3 text-blue-800">{{ session('success') }}</div>
        @endif
    </div>

    <div class="overflow-x-auto rounded-xl border bg-white shadow-sm">
        <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
            <thead class="bg-gray-50 text-gray-700">
                <tr>
                    <th class="px-6 py-3 font-medium">Nama</th>
                    <th class="px-6 py-3 font-medium">Email</th>
                    <th class="px-6 py-3 font-medium">Asal Sekolah</th>
                    <th class="px-6 py-3 font-medium">Status</th>
                    <th class="px-6 py-3 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($verifications as $verification)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">{{ $verification->user->nama_lengkap }}</td>
                        <td class="px-6 py-4">{{ $verification->user->email }}</td>
                        <td class="px-6 py-4">{{ optional($verification->user->mahasiswa)->asal_sekolah ?? '-' }}</td>
                        <td class="px-6 py-4 capitalize">{{ $verification->status }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.verifications.show', $verification->id) }}" class="inline-flex items-center gap-2 rounded bg-orange-500 px-4 py-2 text-white hover:bg-orange-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1012 19.5a7.5 7.5 0 004.65-1.85z" />
                                </svg>
                                Lihat
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-gray-500">Tidak ada pendaftar pending saat ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
