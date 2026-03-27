@extends('components.user')

@section('content')

    <form action="{{ route('users.isidata.store') }}" method="POST" enctype="multipart/form-data" class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-md">
        @csrf
        <div class="flex justify-between">
            <h2 class="text-2xl font-semibold mb-4">Form Isian Data Mahasiswa</h2>
            <u><a href="{{route('users.mahasiswa')}}"> <-balik sono</a></u>
        </div>

        <div class="mb-4">
            <label for="asal_sekolah" class="block text-gray-700 font-medium mb-2">Asal Sekolah </label>
            <input type="text" placeholder="{{old('asal_sekolah')}}" name="asal_sekolah" id="asal_sekolah" class="w-full border border-gray-300 p-2 rounded" required>
        </div>
        <div class="mb-4">
            <label for="nomor_hp" class="block text-gray-700 font-medium mb-2">Nomor Hp</label>
            <input type="text" name="nomor_hp" id="nomor_hp" class="w-full border border-gray-300 p-2 rounded"
            placeholder="08123******" required>
        </div>
        <div class="mb-4">
            <label for="tanggal_lahir" class="block text-gray-700 font-medium mb-2">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="2007-01-01" class="w-full border border-gray-300 p-2 rounded" required>
        </div>
        <div class="mb-4">
            <label for="alamat" class="block text-gray-700 font-medium mb-2">Alamat</label>
            <textarea name="alamat" id="alamat" rows="3" class="w-full border border-gray-300 p-2 rounded" required
            placeholder="Jl. Merdeka No. 12, Jakarta Selatan"></textarea>
        </div>
        <div class="form-group mb-12">
            <label for="jurusan">Jurusan:</label>
            <select name="jurusan" id="jurusan" class="form-control" required>
                <option value="" disabled selected>-- Pilih Jurusan --</option>
                <option value="Informatika">Informatika</option>
                <option value="Sistem Informasi">Sistem Informasi</option>
                <option value="Teknologi Informasi">Teknologi Informasi</option>
                <option value="Teknik Komputer">Teknik Komputer</option>
            </select>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Submit</button>
@endsection
