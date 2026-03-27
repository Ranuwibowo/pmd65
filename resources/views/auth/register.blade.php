<x-layout>

<h1>login/register</h1>

<div>
    <form method="POST" action="{{ route('register.process') }}">
        @csrf
        <label for="username">username:</label>
        <input type="text" id="username" name="username" value="{{old('username')}}" >
        @error('username')
            <div style="color: red;">{{ $message }}</div>
        @enderror
        <br>
        <label for="nama_lengkap">nama Lengkap:</label>
        <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{old('nama_lengkap')}}" >
        @error('nama_lengkap')
            <div style="color: red;">{{ $message }}</div>
        @enderror
        <br>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="{{old('email')}}" >
        @error('email')
            <div style="color: red;">{{ $message }}</div>
        @enderror
        <br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" >
        @error('password')
            <div style="color: red;">{{ $message }}</div>
        @enderror
        <br>
        <label for="password_confirmation"> Confirm Password:</label>
        <input type="password" id="password_confirmation" name="password_confirmation">
        <br>
        <button type="submit">Register</button>
    </form>
</div>
</x-layout>
