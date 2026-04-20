@extends('components.user')

@section('content')
    <div class="min-h-screen bg-gray-50 py-10">
        <div class="mx-auto max-w-3xl rounded-xl bg-white p-8 shadow">
            <h1 class="text-2xl font-semibold mb-4">Hasil Ujian</h1>

            @if(!$hasilUjian)
                <div class="rounded-lg border border-yellow-200 bg-yellow-50 p-5 text-yellow-700">
                    Belum ada hasil ujian. Silakan kerjakan ujian terlebih dahulu.
                </div>
            @else
                <div class="space-y-4">
                    <div class="rounded-lg border bg-gray-50 p-5">
                        <p class="text-sm text-gray-600">Nilai PU: <strong>{{ $hasilUjian->nilai_pu ?? 'Belum' }}</strong></p>
                        <p class="text-sm text-gray-600">Nilai PK: <strong>{{ $hasilUjian->nilai_pk ?? 'Belum' }}</strong></p>
                        <p class="text-sm text-gray-600">Nilai LBING: <strong>{{ $hasilUjian->nilai_lbing ?? 'Belum' }}</strong></p>
                        <p class="text-sm text-gray-600">Nilai Akhir: <strong>{{ $hasilUjian->nilai_akhir ?? 'Belum' }}</strong></p>
                        <p class="text-sm text-gray-600">Status Pendaftaran: <strong>{{ $registrationStatus->value }}</strong></p>
                    </div>

                    @if($registrationStatus->value === 'lolos')
                        <div class="rounded-xl border border-green-200 bg-green-50 p-5 text-green-700">
                            Selamat! Anda dinyatakan <strong>Lolos</strong>. Silakan lanjut ke tahap verifikasi data.
                        </div>
                    @elseif($registrationStatus->value === 'tidak_lolos')
                        <div class="rounded-xl border border-red-200 bg-red-50 p-5 text-red-700">
                            Maaf, Anda dinyatakan <strong>Tidak Lolos</strong>.
                        </div>
                    @elseif($registrationStatus->value === 'sedang_dikerjakan')
                        <div class="rounded-xl border border-blue-200 bg-blue-50 p-5 text-blue-700">
                            Ujian sedang dalam proses. Silakan selesaikan ujian untuk melihat hasil lengkap.
                        </div>
                    @else
                        <div class="rounded-xl border border-gray-200 bg-gray-50 p-5 text-gray-700">
                            Belum ada nilai ujian. Silakan kerjakan ujian terlebih dahulu.
                        </div>
                    @endif
                </div>
            @endif

            <div class="mt-6 flex justify-between">
                <a href="{{ route('users.registration.stepper') }}" class="rounded border border-gray-300 px-4 py-2 text-gray-700">Kembali</a>
                <a href="{{ route('users.registration.verification') }}" class="rounded bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">Lanjut Verifikasi</a>
            </div>
        </div>
    </div>
@endsection
