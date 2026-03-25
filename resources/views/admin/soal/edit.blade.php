{{-- Menggunakan layout yang sama --}}
@extends('components.admin')

@section('content')
<div class="max-w-4xl mx-auto mt-10 p-8 bg-white shadow-lg rounded-lg border border-gray-200">
    {{-- Tombol Kembali --}}
    <div class="flex justify-between items-center mb-6 border-b pb-4">
        <h2 class="text-2xl font-bold text-gray-800">Edit Soal</h2>
        <a href="{{ route('admin.soal.index') }}" class="text-sm text-blue-600 hover:underline">← Kembali ke Daftar</a>
    </div>

    {{-- Action mengarah ke update, jangan lupa kirimkan $soal->id --}}
    <form action="{{ route('admin.soal.update', $soal->id) }}" method="POST" class="space-y-6">
        @csrf
        {{-- WAJIB: Gunakan method PUT untuk update data --}}
        @method('PUT')

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori Ujian</label>
            <select name="soal_kategori_id" class="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" {{ $soal->soal_kategori_id == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Pertanyaan (Teks Soal)</label>
            {{-- Textarea tidak pakai atribut value, datanya ditaruh di antara tag --}}
            <textarea name="soal" rows="3" class="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan pertanyaan...">{{ old('soal', $soal->soal) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-600">Opsi A</label>
                <input type="text" name="jawaban_a" value="{{ old('jawaban_a', $soal->jawaban_a) }}" class="w-full mt-1 p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">Opsi B</label>
                <input type="text" name="jawaban_b" value="{{ old('jawaban_b', $soal->jawaban_b) }}" class="w-full mt-1 p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">Opsi C</label>
                <input type="text" name="jawaban_c" value="{{ old('jawaban_c', $soal->jawaban_c) }}" class="w-full mt-1 p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">Opsi D</label>
                <input type="text" name="jawaban_d" value="{{ old('jawaban_d', $soal->jawaban_d) }}" class="w-full mt-1 p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>
        </div>

        <div class="w-full md:w-1/3">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Kunci Jawaban</label>
            <select name="jawaban_benar" class="w-full p-2.5 bg-green-50 border border-green-300 text-green-900 rounded-lg focus:ring-green-500 focus:border-green-500">
                <option value="a" {{ $soal->jawaban_benar == 'a' ? 'selected' : '' }}>Opsi A</option>
                <option value="b" {{ $soal->jawaban_benar == 'b' ? 'selected' : '' }}>Opsi B</option>
                <option value="c" {{ $soal->jawaban_benar == 'c' ? 'selected' : '' }}>Opsi C</option>
                <option value="d" {{ $soal->jawaban_benar == 'd' ? 'selected' : '' }}>Opsi D</option>
            </select>
        </div>

        <div class="flex justify-end pt-4 gap-3">
            <a href="{{ route('admin.soal.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 font-medium rounded-lg hover:bg-gray-200 transition">Batal</a>
            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition duration-200">
                Update Soal
            </button>
        </div>
    </form>
</div>
@endsection
