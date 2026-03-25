@extends('components.admin')

@section('content')
<div class="ml-64">
    <div class="p-8 bg-gray-50 min-h-screen">
        <div class="flex justify-between items-center mb-6">
            <nav class="text-sm font-medium text-gray-500">
                <a href="{{ route('admin.soal.index') }}" class="hover:text-blue-600">Daftar Soal</a>
                <span class="mx-2">/</span>
                <span class="text-gray-800">Detail Soal #{{ $soal->id }}</span>
            </nav>
            <div class="flex gap-3">
                <a href="{{ route('admin.soal.index') }}" class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition shadow-md flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
                    Back
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                            {{ $soal->kategori->nama_kategori == 'PK' ? 'bg-blue-100 text-blue-700' : ($soal->kategori->nama_kategori == 'PU' ? 'bg-red-100 text-red-700' : 'bg-orange-100 text-orange-700') }}">
                            {{ $soal->kategori->nama_kategori }}
                        </span>
                        <span class="text-gray-400 text-sm italic">Dibuat pada {{ $soal->created_at->format('d M Y') }}</span>
                    </div>

                    <h3 class="text-lg font-semibold text-gray-400 mb-4 uppercase tracking-widest text-xs">Pertanyaan:</h3>
                    <p class="text-xl text-gray-800 leading-relaxed font-medium mb-8">
                        {{ $soal->soal }}
                    </p>

                    <div class="space-y-4">
                        <h3 class="text-lg font-semibold text-gray-400 mb-4 uppercase tracking-widest text-xs">Pilihan Jawaban:</h3>

                        @foreach(['a', 'b', 'c', 'd'] as $opsi)
                            <div class="flex items-center p-4 rounded-xl border-2 transition-all
                                {{ $soal->jawaban_benar == $opsi ? 'border-green-500 bg-green-50' : 'border-gray-100 bg-gray-50' }}">
                                <div class="w-10 h-10 flex items-center justify-center rounded-full font-bold mr-4
                                    {{ $soal->jawaban_benar == $opsi ? 'bg-green-500 text-white' : 'bg-white text-gray-400 border border-gray-200' }}">
                                    {{ strtoupper($opsi) }}
                                </div>
                                <span class="text-lg {{ $soal->jawaban_benar == $opsi ? 'text-green-800 font-bold' : 'text-gray-600' }}">
                                    {{ $soal->{'jawaban_' . $opsi} }}
                                </span>
                                @if($soal->jawaban_benar == $opsi)
                                    <svg class="w-6 h-6 ml-auto text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-gray-800 font-bold mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0 1 18 0z"/></svg>
                        Informasi Soal
                    </h3>
                    <ul class="space-y-4">
                        <li class="flex justify-between text-sm">
                            <span class="text-gray-500">Kategori</span>
                            <span class="font-bold text-gray-800">{{ $soal->kategori->nama_kategori }}</span>
                        </li>
                        <li class="flex justify-between text-sm">
                            <span class="text-gray-500">Durasi Rekomendasi</span>
                            <span class="font-bold text-gray-800">{{ $soal->kategori->durasi_menit ?? '-' }} Menit</span>
                        </li>
                        <li class="flex justify-between text-sm">
                            <span class="text-gray-500">Kunci Jawaban</span>
                            <span class="font-bold text-green-600 uppercase text-lg">Opsi {{ $soal->jawaban_benar }}</span>
                        </li>
                    </ul>
                </div>

                <div class="bg-blue-600 rounded-2xl shadow-lg p-6 text-white">
                    <h3 class="font-bold mb-2 flex items-center gap-2 text-white">
                        <svg class="w-5 h-5 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.674a1 1 0 00.951-.682l1.397-4.657A1 1 0 0015.735 10H14V5.414a1 1 0 00-1.707-.707l-7 7A1 1 0 006 13h2v4.337a1 1 0 00.19.547l2.25 3.125a1 1 0 001.64 0l2.25-3.125a1 1 0 00.19-.547V17z"/></svg>
                        Preview Mode
                    </h3>
                    <p class="text-sm text-blue-100 leading-relaxed">
                        Halaman ini menampilkan tampilan soal yang akan dihadapi siswa. Pastikan tidak ada typo pada pertanyaan maupun pilihan ganda.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
