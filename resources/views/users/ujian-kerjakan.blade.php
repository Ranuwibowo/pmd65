@extends('components.user')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4">
        <div class="bg-white rounded-xl shadow-lg p-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">{{ $kategori->nama_kategori }}</h1>
                <div class="text-right">
                    <div id="timer" class="text-xl font-mono text-red-600" data-kategori-id="{{ $kategori->id }}" data-kategori-nama="{{ $kategori->nama_kategori }}" data-durasi="{{ $kategori->durasi_menit }}"></div>
                    <div class="text-sm text-gray-500">Waktu tersisa</div>
                </div>
            </div>

            <form id="ujianForm" method="POST" action="{{ route('users.ujian.submit') }}">
                @csrf
                <div class="space-y-6">
                    @foreach($soals as $index => $soal)
                        <div class="border-b pb-6">
                            <h3 class="text-lg font-semibold mb-4">{{ $index + 1 }}. {{ $soal->soal }}</h3>
                            <div class="space-y-2 ml-4">
                                <label class="flex items-center">
                                    <input type="radio" name="soal_{{ $soal->id }}" value="a" class="mr-3">
                                    <span>A. {{ $soal->jawaban_a }}</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="soal_{{ $soal->id }}" value="b" class="mr-3">
                                    <span>B. {{ $soal->jawaban_b }}</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="soal_{{ $soal->id }}" value="c" class="mr-3">
                                    <span>C. {{ $soal->jawaban_c }}</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="soal_{{ $soal->id }}" value="d" class="mr-3">
                                    <span>D. {{ $soal->jawaban_d }}</span>
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8 flex justify-between">
                    <button type="submit" id="submitBtn" class="bg-green-600 text-white py-3 px-6 rounded-lg hover:bg-green-700 transition-colors">
                        Selesai & Simpan Hasil
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection
