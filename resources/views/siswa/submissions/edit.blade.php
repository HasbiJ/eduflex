@extends('layouts.siswa')
@section('title', 'Edit Pengumpulan Tugas - EduFlex')

@section('content')
<div class="page-header">
    <h2 class="page-title">Edit Pengumpulan: {{ $submission->assignment->title }}</h2>
    <a href="{{ route('siswa.submissions.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card">
    <form action="{{ route('siswa.submissions.update', $submission->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Ganti File Jawaban (Kosongkan jika tetap menggunakan file lama)</label>
            <input type="file" name="file_path" class="form-control">
            <small style="color:#6b7280;">File saat ini: <a href="{{ asset('storage/' . $submission->file_path) }}" target="_blank">Lihat File</a></small>
        </div>

        <div class="form-group">
            <label>Catatan</label>
            <textarea name="note" class="form-control" rows="3">{{ old('note', $submission->note) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
@endsection
