{{-- Karena dashboard ada di dalam folder components --}}
@extends('components.admin')

@section('content')
<div class="ml-64">
    <div class="p-8 bg-gray-50 min-h-screen font-sans">
        <div class="mb-8 flex justify-between items-end">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 tracking-tight">Henker University</h1>
                <p class="text-gray-500 font-medium">Welcom.</p>
            </div>
            <div class="text-right">
                <span class="text-sm text-gray-400 block uppercase tracking-widest font-bold">Hari Ini</span>
                <span class="text-gray-700 font-semibold">{{ date('d F Y') }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-2xl shadow-sm p-6 border-b-10 border-blue-500 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-blue-50 rounded-xl text-blue-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <span class="text-xs font-bold text-green-500 bg-green-50 px-2 py-1 rounded-full">+12%</span>
                </div>
                <p class="text-sm text-gray-400 font-bold uppercase tracking-wider">Total User</p>
                <p class="text-3xl font-black text-gray-800">{{ $Tuser }}</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6 border-b-10 border-green-500 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-green-50 rounded-xl text-green-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <span class="text-xs font-bold text-blue-500 bg-blue-50 px-2 py-1 rounded-full">72%</span>
                </div>
                <p class="text-sm text-gray-400 font-bold uppercase tracking-wider">Isi Data</p>
                <p class="text-3xl font-black text-gray-800">{{ $Tisidata }}</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6 border-b-10 border-purple-500 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-purple-50 rounded-xl text-purple-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M6 6.878V6a2.25 2.25 0 0 1 2.25-2.25h7.5A2.25 2.25 0 0 1 18 6v.878m-12 0c.235-.083.487-.128.75-.128h10.5c.263 0 .515.045.75.128m-12 0A2.25 2.25 0 0 0 4.5 9v.878m13.5-3A2.25 2.25 0 0 1 19.5 9v.878m0 0a2.246 2.246 0 0 0-.75-.128H5.25c-.263 0-.515.045-.75.128m15 0A2.25 2.25 0 0 1 21 12v6a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-6c0-.98.626-1.813 1.5-2.122" /></svg>
                    </div>
                    <span class="text-xs font-bold text-yellow-600 bg-yellow-50 px-2 py-1 rounded-full">New</span>
                </div>
                <p class="text-sm text-gray-400 font-bold uppercase tracking-wider">Total Soal</p>
                <p class="text-3xl font-black text-gray-800">{{ $Tsoal }}</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm p-6 border-b-10 border-orange-500 hover:shadow-md transition">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-orange-50 rounded-xl text-orange-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <span class="text-xs font-bold text-red-500 bg-red-50 px-2 py-1 rounded-full">Alert</span>
                </div>
                <p class="text-sm text-gray-400 font-bold uppercase tracking-wider">Verifikasi</p>
                <p class="text-3xl font-black text-gray-800">67</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-white">
                <div>
                    <h3 class="font-bold text-xl text-gray-800">Pendaftar Terbaru</h3>
                    <p class="text-sm text-gray-400">Monitoring data mahasiswa yang baru masuk.</p>
                </div>
                <div class="flex gap-3">
                    <button class="text-sm font-bold text-blue-600 bg-blue-50 px-4 py-2 rounded-xl hover:bg-blue-100 transition">Lihat Semua</button>
                    <button class="text-sm font-bold text-gray-600 bg-gray-50 px-4 py-2 rounded-xl hover:bg-gray-100 transition">Export CSV</button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50/50 text-gray-400 uppercase text-xs font-bold">
                        <tr>
                            <th class="px-6 py-4 text-center">No</th>
                            <th class="px-6 py-4">Informasi Mahasiswa</th>
                            <th class="px-6 py-4">Program Studi</th>
                            <th class="px-6 py-4">Asal Sekolah </th>
                            <th class="px-6 py-4 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        {{-- Contoh Row 1 --}}
                        @foreach ($allUsers as $x)
                        <tr class="hover:bg-gray-50/80 transition">
                            <td class="px-6 py-4 text-center font-bold text-gray-400">{{$loop->iteration}}</td>
                            <td class="px-6 py-4">
                                <div class="flex flex-col">
                                    <span class="font-bold text-gray-800">{{$x->nama_lengkap}}</span>
                                    <span class="text-xs text-gray-400 italic">{{$x->email}}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-medium text-gray-700">{{$x->mahasiswa->jurusan ?? '-'}}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-medium text-gray-700">{{$x->mahasiswa->asal_sekolah ?? '-' }}</span>
                            </td>

                            <td class="px-6 py-4 text-center">
                                @if (!$x->mahasiswa)
                                    <span class="px-3 py-1 rounded-lg text-xs font-black bg-red-100 text-red-700">
                                        Isi Data
                                    </span>

                                @elseif ($x->mahasiswa && !$x->mahasiswa->nilai_ujian)
                                    <span class="px-3 py-1 rounded-lg text-xs font-black bg-yellow-100 text-yellow-700">
                                        Data Lengkap / Siap Ujian
                                    </span>

                                @else
                                    <span class="px-3 py-1 rounded-lg text-xs font-black bg-green-100 text-green-700">
                                        Pengerjaan Ujian
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                        {{-- Contoh Row 2 --}}
                    </tbody>
                </table>
            </div>
            <div class="p-4 bg-gray-50/30 text-center">
                <a href="#" class="text-xs font-bold text-gray-400 hover:text-blue-500 transition uppercase tracking-widest">Klik untuk memuat lebih banyak</a>
            </div>
        </div>
    </div>
</div>
@endsection
