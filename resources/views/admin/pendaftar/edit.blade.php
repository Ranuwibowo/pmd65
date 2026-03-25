@extends('components.admin')

@section('title', 'EDIT')

@section('CRUD')
<div class=" ml  mt-10">

<form class="max-w-sm mx-auto space-y-4" action="{{route('admin.pendaftar.update', $user)}}" method="POST">
    @csrf
    @method('PUT')
    <div>
        <label for="username" class="block mb-2.5 text-sm font-medium text-heading">Username</label>
        <input type="text" name="username"  value="{{old('username', $user->username)}}" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="" required />
    </div>
    <div>
        <label for="email" class="block mb-2.5 text-sm font-medium text-heading">Email</label>
        <input type="text" name="email"  value="{{old('email', $user->email)}}" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="" required />
    </div>
    <div>
        <label for="nomor_hp" class="block mb-2.5 text-sm font-medium text-heading">Nomor_hp</label>
        <input type="text" name="nomor_hp"   value="{{old('nomor_hp', $user->nomor_hp)}}" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="" required />
    </div>


    <hr>
    <button type="submit">Simpan Perubahan</button>
    <a href="{{ route('admin.pendaftar.index') }}">Batal</a>
</form>

</div>

@endsection
