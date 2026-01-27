<div>
    <h1>selemat welcome admin </h1>
    @auth
    <p>hi {{Auth::user()->name}}.</p> <br>
    <a href="{{route('logout')}}">logout</a>
    @else 
    @endauth

{{-- <div class="mb-3">
    <label for="jurusan" class="form-label">Jurusan</label>
    <select name="jurusan" id="jurusan" class="form-control" required>
        <option value="">-- Pilih Jurusan --</option>
        <option value="Informatika" {{ old('jurusan') == 'Informatika' ? 'selected' : '' }}>Informatika</option>
        <option value="Sistem Informasi" {{ old('jurusan') == 'Sistem Informasi' ? 'selected' : '' }}>Sistem Informasi</option>
        <option value="Teknologi Informasi" {{ old('jurusan') == 'Teknologi Informasi' ? 'selected' : '' }}>Teknologi Informasi</option>
        <option value="Teknik Komputer" {{ old('jurusan') == 'Teknik Komputer' ? 'selected' : '' }}>Teknik Komputer</option>
    </select> --}}
</div>
    <!-- You must be the change you wish to see in the world. - Mahatma Gandhi -->
</div>
