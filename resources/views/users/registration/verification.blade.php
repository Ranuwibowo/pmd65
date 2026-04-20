@extends('components.user')

@section('content')
    <div class="min-h-screen bg-gray-50 py-10">
        <div class="mx-auto max-w-3xl rounded-xl bg-white p-8 shadow">
            <h1 class="text-2xl font-semibold mb-4">Verifikasi Data</h1>

            @if($verification && $verification->exists)
                <div class="rounded-lg border bg-gray-50 p-5 mb-6">
                    <p class="text-sm text-gray-600">Status saat ini: <strong>{{ ucfirst($verification->status) }}</strong></p>
                    <p class="text-sm text-gray-600">NIK: <strong>{{ $verification->nik }}</strong></p>
                    @if($verification->remarks)
                        <p class="text-sm text-red-600">Catatan: {{ $verification->remarks }}</p>
                    @endif
                </div>
            @endif

            <form method="POST" action="{{ route('users.registration.verification.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="grid gap-4">
                    <label class="block">
                        <span class="text-gray-700">NIK</span>
                        <input type="text" name="nik" value="{{ old('nik', $verification->nik ?? '') }}" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
                    </label>

                    <label class="block">
                        <span class="text-gray-700">Upload Foto Ijazah</span>
                        <input type="file" name="ijazah" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
                    </label>

                    <label class="block">
                        <span class="text-gray-700">Upload Foto KK</span>
                        <input type="file" name="kk" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 block w-full rounded border-gray-300 shadow-sm" required>
                    </label>
                </div>

                <div class="mt-6 flex justify-between">
                    <a href="{{ route('users.registration.stepper') }}" class="rounded border border-gray-300 px-4 py-2 text-gray-700">Kembali</a>
                    <button type="submit" class="rounded bg-blue-600 px-5 py-2 text-white hover:bg-blue-700">Kirim Verifikasi</button>
                </div>
            </form>
        </div>
    </div>
@endsection
