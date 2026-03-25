@extends('components.admin')

@section('content')
<div class="max-w-4xl mx-auto mt-10 p-8 bg-white shadow-lg rounded-lg border border-gray-200">
        <div class="flex justify-between items-center mb-6 border-b pb-4">
        <h2 class="text-2xl font-bold text-gray-800">Tambah soal baru</h2>
        <a href="{{ route('admin.soal.index') }}" class="text-sm text-blue-600 hover:underline">← Kembali ke Daftar</a>
    </div>
    <form action="{{route('admin.soal.store')}}" method="POST" class="space-y-6">
        @csrf

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori Ujian</label>
            <select name="soal_kategori_id" class="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}">{{ $kategori->nama_kategori }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Pertanyaan (Teks Soal)</label>
            <textarea name="soal" rows="3" class="w-full p-2.5 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="Masukkan pertanyaan..."></textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-600">Opsi A</label>
                <input type="text" name="jawaban_a" class="w-full mt-1 p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">Opsi B</label>
                <input type="text" name="jawaban_b" class="w-full mt-1 p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">Opsi C</label>
                <input type="text" name="jawaban_c" class="w-full mt-1 p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-600">Opsi D</label>
                <input type="text" name="jawaban_d" class="w-full mt-1 p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-blue-500">
            </div>
        </div>

        <div class="w-full md:w-1/3">
            <label class="block text-sm font-semibold text-gray-700 mb-2">Kunci Jawaban</label>
            <select name="jawaban_benar" class="w-full p-2.5 bg-green-50 border border-green-300 text-green-900 rounded-lg focus:ring-green-500 focus:border-green-500">
                <option value="a">Opsi A</option>
                <option value="b">Opsi B</option>
                <option value="c">Opsi C</option>
                <option value="d">Opsi D</option>
            </select>
        </div>

        <div class="flex justify-end pt-4">
            <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition duration-200">
                Simpan Soal
            </button>
        </div>
    </form>
</div>
@endsection
