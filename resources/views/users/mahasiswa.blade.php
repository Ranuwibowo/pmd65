@extends('components.user')

@section('content')
    @php
        use App\Enums\RegistrationStatus;
    @endphp

    <div class="max-w-5xl mx-auto py-10 px-4">
        <div class="mb-6">
            <h1 class="text-3xl font-semibold">Pendaftaran Mahasiswa Baru</h1>
            <p class="text-gray-600 mt-2">Ikuti alur pendaftaran dari data diri, hasil ujian, sampai verifikasi final.</p>
        </div>

        <div class="grid gap-4 lg:grid-cols-3">
            <div class="rounded-xl border bg-white p-6 shadow-sm">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 font-semibold">1</div>
                    <div>
                        <h2 class="font-semibold">Data Diri</h2>
                        <p class="text-sm text-gray-500">Lengkapi data pribadi dan dapatkan nomor ujian.</p>
                    </div>
                </div>
                @if($mahasiswa)
                    <p class="text-sm text-green-700">Data sudah disimpan.</p>
                    <p class="mt-3 text-sm text-gray-600">Nomor Ujian: <strong>{{ $mahasiswa->no_ujian }}</strong></p>
                    <div class="mt-4">
                        <a href="{{ route('users.registration.personal-data') }}" class="inline-flex items-center rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Perbarui Data</a>
                    </div>
                @else
                    <a href="{{ route('users.registration.personal-data') }}" class="inline-flex items-center rounded bg-green-600 px-4 py-2 text-white hover:bg-green-700">Isi Data Diri</a>
                @endif
            </div>

            <divz class="rounded-xl border bg-white p-6 shadow-sm">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 font-semibold">2</div>
                    <div>
                        <h2 class="font-semibold">Hasil Ujian</h2>
                        <p class="text-sm text-gray-500">Lihat status pendaftaran dari nilai ujian Anda.</p>
                    </div>
                </div>
                @if($hasilUjian)
                    <p class="text-sm text-gray-800">Nilai Akhir: <strong>{{ $hasilUjian->nilai_akhir ?? 'Belum tersedia' }}</strong></p>
                    <p class="mt-2 text-sm text-gray-600">Status: <strong>{{ $registrationStatus->value }}</strong></p>
                    <div class="mt-4">
                        <a href="{{ route('users.registration.result') }}" class="inline-flex items-center rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Lihat Detail Hasil</a>
                    </div>
                @else
                    <p class="text-sm text-gray-600">Belum ada data hasil ujian.</p>
                    <div class="mt-4">
                        <a href="{{ route('users.ujian.login') }}" class="inline-flex items-center rounded bg-green-600 px-4 py-2 text-white hover:bg-green-700">Mulai Ujian</a>
                    </div>
                @endif
            </divz>

            @if($registrationStatus === RegistrationStatus::LOLOS)
                <div class="rounded-xl border bg-white p-6 shadow-sm">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 font-semibold">3</div>
                        <div>
                            <h2 class="font-semibold">Verifikasi Data</h2>
                            <p class="text-sm text-gray-500">Lengkapi dokumen untuk proses administrasi.</p>
                        </div>
                    </div>
                    @if($verification)
                        <p class="text-sm text-gray-800">Status Verifikasi: <strong>{{ ucfirst($verification->status) }}</strong></p>
                        @if($verification->status === 'pending')
                            <p class="mt-2 text-sm text-gray-600">Dokumen Anda sedang ditinjau oleh admin.</p>
                        @elseif($verification->status === 'approved')
                            <p class="mt-2 text-sm text-green-700">Verifikasi selesai. Anda telah disetujui.</p>
                        @else
                            <p class="mt-2 text-sm text-red-600">Verifikasi ditolak. Silakan perbaiki berkas.</p>
                        @endif
                        <div class="mt-4">
                            <a href="{{ route('users.registration.verification') }}" class="inline-flex items-center rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">Perbarui Verifikasi</a>
                        </div>
                    @else
                        <a href="{{ route('users.registration.verification') }}" class="inline-flex items-center rounded bg-green-600 px-4 py-2 text-white hover:bg-green-700">Unggah Dokumen</a>
                    @endif
                </div>
            @endif
        </div>

        @if($mahasiswa?->nim)
            <div class="mt-8 rounded-xl border border-blue-200 bg-blue-50 p-6 shadow-sm">
                <h2 class="text-xl font-semibold text-slate-900">Selamat! NIM Anda sudah tersedia.</h2>
                <p class="mt-3 text-sm text-slate-700">Karena NIM sudah tercatat, Anda dapat langsung login ke halaman Maba.</p>

                <div class="mt-6 space-y-3 text-sm text-slate-700">
                    <div class="rounded-lg bg-white p-4 shadow-sm">
                        <p class="font-medium text-slate-900">NIM</p>
                        <strong>{{ $mahasiswa->nim }}</strong>
                        <p></p>
                    </div>
                    <div class="rounded-lg bg-white p-4 shadow-sm">
                        <p class="font-medium text-slate-900">Email</p>
                        <p>{{ auth()->user()->email }}</p>
                    </div>
                    <div class="rounded-lg bg-white p-4 shadow-sm">
                        <p class="font-medium text-slate-900">Password</p>
                        <p>Gunakan password yang Anda buat saat mendaftar.</p>
                    </div>
                </div>
                <div class="mt-6">
                    <a href="{{ route('maba.login') }}" class="inline-flex items-center rounded bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">Login ke Halaman Maba</a>
                </div>
            </div>
        @endif
    </div>
@endsection
