@extends('layouts.siswa')
@section('title', 'Isi Profil Siswa - EduFlex')

@section('content')
<div class="page-header">
    <h2 class="page-title">Lengkapi Profil Siswa</h2>
    <a href="{{ route('siswa.profile.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card">
    <form action="{{ route('siswa.profile.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>NIS *</label>
            <input type="text" name="nis" class="form-control" value="{{ old('nis') }}" required>
        </div>
        <div class="form-group">
            <label>Kelas *</label>
            <input type="text" name="class_name" class="form-control" placeholder="Contoh: XII-IPA 1" value="{{ old('class_name') }}" required>
        </div>
        <div class="form-group">
            <label>No. Telepon</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
        </div>
        <div class="form-group">
            <label>Tanggal Lahir</label>
            <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth') }}">
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="address" class="form-control" rows="3">{{ old('address') }}</textarea>
        </div>
        <div class="form-group">
            <label>Foto Profil (JPG/PNG, maks 2MB)</label>
            <input type="file" name="avatar" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Simpan Profil</button>
    </form>
</div>
@endsection