@extends('layouts.siswa')
@section('title', 'Subjects - EduFlex')

@section('content')
<div class="page-header">
    <h2 class="page-title">Daftar Mata Pelajaran</h2>
</div>

<div class="grid-3">
    @forelse($subjects as $subject)
        <div class="card">
            <span class="badge badge-warning">{{ $subject->class_name }}</span>
            <h3 style="margin: 10px 0 6px;">{{ $subject->name }}</h3>
            <p style="font-size: 13px; color: #6b7280; margin-bottom: 8px;">Guru: {{ $subject->user->name ?? '-' }}</p>
            <p style="font-size: 14px; color: #4b5563; margin-bottom: 16px;">{{ $subject->description ?? 'Tidak ada deskripsi.' }}</p>
            <a href="{{ route('siswa.subjects.show', $subject->id) }}" class="btn btn-primary btn-sm">Lihat Materi & Tugas</a>
        </div>
    @empty
        <div class="card"><p>Belum ada mata pelajaran tersedia.</p></div>
    @endforelse
</div>
@endsection