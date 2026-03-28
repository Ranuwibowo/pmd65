@extends('components.user')

@section('content')
    <div id="stepper" class="grid md:grid-cols-3 gap-4 mt-100">

        {{-- STEP 1: Verifikasi Data --}}
        <div class="step-card p-4 rounded-base border bg-white shadow-sm flex items-start gap-3 {{ $status['step1_completed'] ? 'opacity-50 pointer-events-none' : '' }}">
            <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold {{ $status['step1_completed'] ? 'bg-green-100 text-green-600' : 'ring-2 ring-green-500' }}">1</div>
            <div class="flex-1">
                <h3 class="font-semibold">Verifikasi Data</h3>
                <p class="text-sm text-neutral-500">Proses verifikasi identitas.</p>
            </div>
            @if(!$status['step1_completed'])
                <a href="{{ route('users.isidata') }}" class="bg-green-600 text-white px-3 py-1 rounded text-sm">Jalankan</a>
            @else
                <span class="text-green-600 text-sm p-3">Selesai</span>
            @endif
        </div>

    {{-- STEP 2 --}}
<div class="step-card rounded-base border bg-white shadow-sm overflow-hidden">

    <div class="p-4 flex items-start gap-3 {{ $status['step2_completed'] ? 'opacity-50 pointer-events-none' : '' }}">
        <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold {{ $status['step2_completed'] ? 'bg-green-100 text-green-600' : 'ring-2 ring-green-500' }}">2</div>
        <div class="flex-1">
            <h3 class="font-semibold">Ujian</h3>
            <p class="text-sm text-neutral-500">harap diikuti dengan baik.</p>
        </div>
        <div class="flex items-center gap-2">
            @if($status['step1_completed'])
            <div class="px-4 py-2 border-b bg-neutral-50">
    <p class="text-sm font-medium text-neutral-600">Nomor Ujian : {{ $noUjian }}</p>
</div>
                <a href="{{ route('users.ujian.login') }}" class="bg-green-600 text-white px-3 py-1 rounded text-sm">Jalankan</a>
            @else
                <span class="text-red-600 text-sm p-3">Terkunci</span>
            @endif
        </div>
    </div>
</div>


    {{-- STEP 3 --}}
    <div class="step-card p-4 rounded-base border bg-white shadow-sm flex items-start gap-3 cursor-pointer opacity-50 pointer-events-none" data-step="2" data-state="pending">
        <div class="w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold border">3</div>
        <div class="flex-1">
        <h3 class="font-semibold">Selesai</h3>
        <p class="text-sm text-neutral-500">Langkah final.</p>
        </div>
        <div class="flex items-center gap-2">
        <button class="start-btn hidden bg-green-600 text-white px-3 py-1 rounded text-sm">Jalankan</button>
        <span class="status text-sm text-neutral-500"></span>
        </div>
    </div>
    </div>
@endsection
