@extends('components.admin')

@section('content')
<div class="ml-64">
    <div class="p-6 bg-gray-50 min-h-screen font-sans">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800">Henker University</h1>
            <h2 class="text-xl text-gray-600">Manajemen Soal</h2>
        </div>

        {{-- Grid Card Statistik dengan Logo Dinamis --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
{{-- PU --}}
                <div class="bg-white p-10 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition relative overflow-hidden">
                    <div class="flex items-center">
                        <div class="p-3 bg-red-100 rounded-xl mr-4">
                            <svg class="w-10 h-10 " fill="none" stroke="red" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.674a1 1 0 00.951-.682l1.397-4.657A1 1 0 0015.735 10H14V5.414a1 1 0 00-1.707-.707l-7 7A1 1 0 006 13h2v4.337a1 1 0 00.19.547l2.25 3.125a1 1 0 001.64 0l2.25-3.125a1 1 0 00.19-.547V17z" /></svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Penalaran Umum</p>
                            <div class="flex items-baseline gap-2">
                                <h3 class="text-3xl font-black text-gray-800">{{ $kategoris->where('nama_kategori','PU')->first()->soals_count ?? '0'}}</h3>
                                <span class="text-sm font-medium text-gray-500 text-red-600">Butir Soal</span>
                            </div>
                        </div>
                    </div>
                    <div class="absolute bottom-0 left-0 w-full h-1 bg-red-500"></div>
                </div>
{{-- PK --}}
                <div class="bg-white p-10 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition relative overflow-hidden">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-100 rounded-xl mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Pengetahuan Kuantitatif</p>
                            <div class="flex items-baseline gap-2">
                                <h3 class="text-3xl font-black text-gray-800">{{$kategoris->where('nama_kategori', 'PK')->first()->soals_count ?? '0' }}</h3>
                                <span class="text-sm font-medium text-blue-600">Butir Soal</span>
                            </div>
                        </div>
                    </div>
                    <div class="absolute bottom-0 left-0 w-full h-1 bg-blue-500"></div>
                </div>
{{-- LBing --}}
                <div class="bg-white p-10 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition relative overflow-hidden">
                    <div class="flex items-center">
                        <div class="p-3 bg-orange-100 rounded-xl mr-4">
                            <svg class="w-4 h-4" fill="none" stroke="orange" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Literasi B. Inggris</p>
                            <div class="flex items-baseline gap-2">
                                <h3 class="text-3xl font-black text-gray-800">{{ $kategoris->where('nama_kategori', 'LBing' )->first()->soals_count ?? '0'}}</h3>
                                <span class="text-sm font-medium text-orange-600">Butir Soal</span>
                            </div>
                        </div>
                    </div>
                    <div class="absolute bottom-0 left-0 w-full h-1 bg-orange-500"></div>
                </div>

            </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-bold text-xl text-gray-800">Daftar Soal Terbaru</h3>
                <a href="{{ route('admin.soal.create') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition shadow-md">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Buat Soal Baru
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-gray-400 uppercase text-xs font-semibold border-b">
                        <tr>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Pertanyaan</th>
                            <th class="px-4 py-3">Jawaban Benar</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse ($soals as $item)
                            <tr class="hover:bg-gray-50 transition border-b">
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-2">
                                        {{-- Icon Kecil di Tabel --}}
                                        <div class="p-1 rounded {{ $item->kategori->nama_kategori == 'PK' ? 'bg-blue-100 text-blue-600' : ($item->kategori->nama_kategori == 'PU' ? 'bg-red-100 text-red-600' : 'bg-orange-100 text-orange-600') }}">
                                            @if($item->kategori->nama_kategori == 'PK')
                                                <svg class="w-6 h-6 wwtext-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                            @elseif($item->kategori->nama_kategori == 'PU')
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.674a1 1 0 00.951-.682l1.397-4.657A1 1 0 0015.735 10H14V5.414a1 1 0 00-1.707-.707l-7 7A1 1 0 006 13h2v4.337a1 1 0 00.19.547l2.25 3.125a1 1 0 001.64 0l2.25-3.125a1 1 0 00.19-.547V17z" /></svg>
                                            @else
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                                            @endif
                                        </div>
                                        <span class="font-bold text-gray-700">{{ $item->kategori->nama_kategori }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-gray-700 font-medium truncate max-w-xs">
                                    {{ $item->soal }}
                                </td>
                                <td class="px-4 py-4">
                                    <span class="w-8 h-8 flex items-center justify-center bg-green-100 text-green-700 rounded-full font-bold uppercase border border-green-200 shadow-sm">
                                        {{ $item->jawaban_benar }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <div class="flex justify-center gap-3">
                                        {{-- Tombol Detail/Show --}}
                                        <a href="{{ route('admin.soal.show', $item->id) }}" class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                                            </svg>
                                        </a>

                                        {{-- Tombol Edit --}}
                                        <a href="{{ route('admin.soal.edit', $item->id) }}" class="p-2 text-gray-400 hover:text-amber-500 hover:bg-amber-50 rounded-lg transition">
                                            <svg class="size-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </a>

                                        {{-- Tombol Delete --}}
                                        <form action="{{route('admin.soal.destroy', $item->id)}}" method="POST" onsubmit="return confirm('Hapus soal ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-10 text-gray-400 italic">Belum ada soal yang dibuat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
