@extends('layouts.siswa')
@section('title', 'Detail Pengumpulan Tugas - EduFlex')

@section('content')
<div class="page-header">
    <h2 class="page-title">Detail Pengumpulan Tugas</h2>
    <a href="{{ route('siswa.submissions.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card">
    <table class="table">
        <tr>
            <th>Mata Pelajaran</th>
            <td>{{ $submission->assignment->subject->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Judul Tugas</th>
            <td>{{ $submission->assignment->title }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td><span class="badge badge-success">{{ $submission->status }}</span></td>
        </tr>
        <tr>
            <th>Nilai</th>
            <td>{{ $submission->score ?? 'Belum dinilai' }}</td>
        </tr>
        <tr>
            <th>Catatan</th>
            <td>{{ $submission->note ?? '-' }}</td>
        </tr>
        <tr>
            <th>File Jawaban</th>
            <td>
                <a href="{{ asset('storage/' . $submission->file_path) }}" target="_blank" class="btn btn-primary btn-sm">
                    Download / Lihat File
                </a>
            </td>
        </tr>
    </table>
</div>
@endsection
