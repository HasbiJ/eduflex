@extends('admin.layout')
@section('title', $user->exists ? 'Edit akun' : 'Tambah akun')

@section('content')
<form action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST" class="max-w-lg rounded-2xl bg-white p-6 text-sm font-semibold shadow-sm">
    @csrf
    @if ($user->exists) @method('PUT') @endif
    <label>Nama<input type="text" name="name" value="{{ old('name', $user->name) }}" class="input" required></label>
    <label>Email<input type="email" name="email" value="{{ old('email', $user->email) }}" class="input" required></label>
    <label>Password {{ $user->exists ? '(kosongkan jika tidak diganti)' : '' }}<input type="password" name="password" class="input" @required(! $user->exists)></label>
    <label>Role
        <select name="role" class="input" required>
            <option value="">Pilih</option>
            @foreach (['guru', 'siswa'] as $o)<option value="{{ $o }}" @selected(old('role', $user->role) === $o)>{{ ucfirst($o) }}</option>@endforeach
        </select>
    </label>
    <label>Kelas (khusus siswa)
        <select name="school_class_id" class="input">
            <option value="">Pilih</option>
            @foreach ($classes as $o)<option value="{{ $o->id }}" @selected(old('school_class_id', $user->school_class_id) == $o->id)>{{ $o->name }}</option>@endforeach
        </select>
    </label>
    <button class="btn">Simpan</button>
    <a href="{{ route('admin.users.index') }}" class="ml-3 text-gray-500">Batal</a>
</form>
@endsection
