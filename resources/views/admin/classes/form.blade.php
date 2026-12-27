@extends('admin.layout')
@section('title', $class->exists ? 'Edit kelas' : 'Tambah kelas')

@section('content')
<form action="{{ $class->exists ? route('admin.classes.update', $class) : route('admin.classes.store') }}" method="POST" class="max-w-lg rounded-2xl bg-white p-6 text-sm font-semibold shadow-sm">
    @csrf
    @if ($class->exists) @method('PUT') @endif
    <label>Nama kelas (contoh: XI MIPA 1)<input type="text" name="name" value="{{ old('name', $class->name) }}" class="input" required></label>
    <label>Tingkat
        <select name="tingkat" class="input" required>
            <option value="">Pilih</option>
            @foreach (['X', 'XI', 'XII'] as $o)<option @selected(old('tingkat', $class->tingkat) === $o)>{{ $o }}</option>@endforeach
        </select>
    </label>
    <label>Jurusan<input type="text" name="jurusan" value="{{ old('jurusan', $class->jurusan) }}" class="input"></label>
    <label>Wali kelas
        <select name="wali_kelas_id" class="input">
            <option value="">Pilih</option>
            @foreach ($teachers as $o)<option value="{{ $o->id }}" @selected(old('wali_kelas_id', $class->wali_kelas_id) == $o->id)>{{ $o->name }}</option>@endforeach
        </select>
    </label>
    <label>Tahun ajaran (contoh: 2026/2027)<input type="text" name="tahun_ajaran" value="{{ old('tahun_ajaran', $class->tahun_ajaran) }}" class="input" required></label>
    <button class="btn">Simpan</button>
    <a href="{{ route('admin.classes.index') }}" class="ml-3 text-gray-500">Batal</a>
</form>
@endsection
