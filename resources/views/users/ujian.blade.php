@extends('components.user')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-lg p-8 max-w-4xl w-full">
        <h1 class="text-3xl font-bold mb-4">Pilih Kategori Ujian</h1>
        <p class="text-gray-600 mb-6">Pilih kategori ujian yang ingin Anda kerjakan. Setiap kategori memiliki waktu pengerjaan yang berbeda.</p>

        @if(session('success'))
            <div class="mb-4 text-green-700 bg-green-100 p-3 rounded">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="mb-4 text-red-700 bg-red-100 p-3 rounded">{{ session('error') }}</div>
        @endif

        <div class="grid md:grid-cols-3 gap-6">
            @foreach($kategoris as $kategori)
                @php $done = in_array($kategori->id,  $doneKategori ?? []); @endphp
                <div class="border rounded-lg p-6 hover:shadow-md transition-shadow">
                    <h3 class="text-xl font-semibold mb-2">{{ $kategori->nama_kategori }}</h3>
                    <p class="text-gray-600 mb-4">{{ $kategori->deskripsi }}</p>
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm text-gray-500">Durasi: {{ $kategori->durasi_menit }} menit</span>
                        <span class="text-sm text-gray-500">{{ $kategori->soals->count() }} soal</span>
                    </div>

                    @if ($done)
                        <button type="button" class="w-full bg-gray-400 text-white py-2 px-4 rounded cursor-not-allowed" disabled>
                            Sudah Dikerjakan
                        </button>
                    {{-- @elseif () --}}
                    @else
                        <form method="POST" action="{{ route('users.ujian.start') }}">
                            @csrf
                            <input type="hidden" name="kategori_id" value="{{ $kategori->id }}">
                            <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 transition-colors">
                                Mulai Ujian
                            </button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

