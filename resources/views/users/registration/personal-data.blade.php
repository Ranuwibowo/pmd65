@extends('components.user')

@section('content')
    <div class="min-h-screen bg-gray-50 py-10">
        <div class="mx-auto max-w-2xl rounded-xl bg-white p-8 shadow">
            <h1 class="text-2xl font-semibold mb-4">Isi Data Diri</h1>
            <form method="POST" action="{{ route('users.registration.personal-data.store') }}">
                @csrf
                <div class="grid gap-4">
                    <label class="block">
                        <span class="text-gray-700">Asal Sekolah</span>
                        <input type="text" name="asal_sekolah"  value="{{ old('asal_sekolah') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
                    </label>

                    <label class="block">
                        <span class="text-gray-700">Tanggal Lahir</span>
                        <input type="date" value="2007-01-01"  name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
                    </label>

                    <label class="block">
                        <span class="text-gray-700">Nomor HP</span>
                        <input type="text" placeholder="08123******" name="nomor_hp" value="{{ old('nomor_hp') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
                    </label>

                    <label class="block">
                        <span class="text-gray-700">Alamat</span>
                        <textarea placeholder="Jl. Merdeka No. 12, Jakarta Selatan" name="alamat" class="mt-1 block w-full rounded border-gray-300 shadow-sm" rows="4" required>{{ old('alamat') }}</textarea>
                    </label>

                    <label class="block">
                        <span class="text-gray-700">Jurusan</span>
                        <select name="jurusan" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
                            <option value="">Pilih jurusan</option>
                            <option value="Informatika" {{ old('jurusan') === 'Informatika' ? 'selected' : '' }}>Informatika</option>
                            <option value="Sistem Informasi" {{ old('jurusan') === 'Sistem Informasi' ? 'selected' : '' }}>Sistem Informasi</option>
                            <option value="Teknologi Informasi" {{ old('jurusan') === 'Teknologi Informasi' ? 'selected' : '' }}>Teknologi Informasi</option>
                            <option value="Teknik Komputer" {{ old('jurusan') === 'Teknik Komputer' ? 'selected' : '' }}>Teknik Komputer</option>
                        </select>
                    </label>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <a href="{{ route('users.registration.stepper') }}" class="rounded border border-gray-300 px-4 py-2 text-gray-700">Kembali</a>
                    <button type="submit" class="rounded bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
@endsection
