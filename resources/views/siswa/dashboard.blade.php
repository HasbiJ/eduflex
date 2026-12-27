@extends('layouts.siswa')
@section('title', 'Dashboard Siswa - EduFlex')

@section('content')
<div class="banner-welcome">
    <h1>Welcome, {{ $user->name }}!</h1>
    <p>Kelas: {{ $student->class_name ?? 'Belum diatur (lengkapi di menu Profil)' }} | NIS: {{ $student->nis ?? '-' }}</p>
</div>

<div class="grid-3">
    <div class="card">
        <p style="color:#6b7280; font-size:14px;">Total Mata Pelajaran</p>
        <div class="stat-number">{{ $totalSubjects }}</div>
        <a href="{{ route('siswa.subjects.index') }}" class="btn btn-secondary btn-sm">Lihat Mapel</a>
    </div>

    <div class="card">
        <p style="color:#6b7280; font-size:14px;">Tugas Dikumpulkan</p>
        <div class="stat-number">{{ $submittedTasks }} / {{ $totalTasks }}</div>
        <a href="{{ route('siswa.submissions.index') }}" class="btn btn-primary btn-sm">Kelola Tugas</a>
    </div>

    <div class="card">
        <p style="color:#6b7280; font-size:14px;">Video Pembelajaran</p>
        <div class="stat-number">{{ $totalVideos }}</div>
        <a href="{{ route('siswa.videos.index') }}" class="btn btn-secondary btn-sm">Tonton Video</a>
    </div>
</div>

<div class="card">
    <h3 style="margin-bottom: 14px;">Mata Pelajaran Terbaru</h3>
    <div class="grid-3" style="margin-bottom: 0;">
        @forelse($subjects as $subject)
            <div class="card" style="margin-bottom: 0; background:#f9fafb;">
                <small style="color:#e68a2e; font-weight:600;">{{ $subject->class_name }}</small>
                <h4 style="margin: 6px 0;">{{ $subject->name }}</h4>
                <p style="font-size:13px; color:#6b7280; margin-bottom:12px;">Pengajar: {{ $subject->user->name ?? '-' }}</p>
                <a href="{{ route('siswa.subjects.show', $subject->id) }}" class="btn btn-primary btn-sm">Buka Kelas</a>
            </div>
        @empty
            <p style="color:#6b7280;">Belum ada mata pelajaran.</p>
        @endforelse
    </div>
</div>
@endsection