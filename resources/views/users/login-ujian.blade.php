@extends('components.user')
@section('content')
<div class="flex items-center justify-center min-h-[80vh] w-full h-screen bg-gray-100">
        <!-- Card Container -->
    <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-8">

        <!-- Header dengan garis bawah -->
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-800 mb-2">Selamat Datang</h1>
            <p class="text-gray-500 text-sm">Berdoa serta jujur dalam pengerjaan </p>
            <div class="text-blue-700 bg-blue-100 p-3 rounded">Nomor ujian Anda: <strong>{{Auth::user()->mahasiswa->no_ujian }}</strong></div>

        </div>

        <!-- Form Login -->
        <form class="space-y-5" action="{{ route('users.ujian.auth') }}" method="POST">
            @csrf

            @if(session('success'))
                <div class="text-green-700 bg-green-100 p-3 rounded">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="text-red-700 bg-red-100 p-3 rounded">{{ session('error') }}</div>
            @endif
            @if(session('no_ujian'))
            @endif

            <!-- No Ujian Field -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Ujian</label>
                <input
                    type="text"
                    name="no_ujian"
                    placeholder="U0101"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all text-sm"
                >
                 @error('no_ujian')
            <div style="color: red;">{{ $message }}</div>
        @enderror
            </div>

            <!-- Password Field -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <div class="relative">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="*********"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all text-sm pr-10"
                    >
                    <button
                        type="button"
                        onclick="togglePassword()"
                        class="absolute right-3 top-2.5 text-gray-400 hover:text-gray-600"
                    >
                        <i class="fas fa-eye" id="toggleIcon"></i>
                    </button>
                </div>
                    @error('password')
                        <div style="color: red;">{{ $message }}</div>
                    @enderror
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="flex items-center justify-between">
                <div class="flex items-center">

                </div>
                <a href="#" class="text-sm text-blue-600 hover:text-blue-800 hover:underline">
                    Lupa password?
                </a>
            </div>

            <!-- Tombol Login -->
            <button
                type="submit"
                class="w-full bg-blue-600 text-white font-medium py-2.5 px-4 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 transition-all duration-200 text-sm"
            >
                Login
            </button>
        </form>
    </div>

</div>
@endsection
