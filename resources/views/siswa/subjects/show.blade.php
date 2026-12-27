@extends('layouts.siswa')
@section('title', $subject->name . ' - EduFlex')

@section('content')
<div class="page-header">
    <div>
        <span class="badge badge-warning">{{ $subject->class_name }}</span>
        <h2 class="page-title" style="margin-top:6px;">{{ $subject->name }}</h2>
        <p style="font-size:14px; color:#6b7280;">Pengajar: {{ $subject->user->name ?? '-' }}</p>
    </div>
    <a href="{{ route('siswa.subjects.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="grid-2">
    <div class="card">
        <h3 style="margin-bottom: 12px;">Materi & Pengumuman</h3>
        @forelse($subject->posts as $post)
            <div style="padding: 12px; border:1px solid #e5e7eb; border-radius:8px; margin-bottom:10px;">
                <span class="badge badge-warning">{{ strtoupper($post->type) }}</span>
                <h4 style="margin: 6px 0;">{{ $post->title }}</h4>
                <p style="font-size:14px; color:#4b5563;">{{ $post->content }}</p>
            </div>
        @empty
            <p style="color:#6b7280;">Belum ada materi atau pengumuman.</p>
        @endforelse
    </div>

    <div class="card">
        <h3 style="margin-bottom: 12px;">Daftar Tugas Kelas Ini</h3>
        @forelse($subject->assignments as $task)
            <div style="padding: 12px; border:1px solid #e5e7eb; border-radius:8px; margin-bottom:10px;">
                <h4>{{ $task->title }}</h4>
                <p style="font-size:13px; color:#4b5563; margin: 6px 0;">{{ $task->description }}</p>
                <p style="font-size:12px; color:#dc2626; margin-bottom:10px;">Deadline: {{ $task->due_date ?? '-' }}</p>
                <a href="{{ route('siswa.submissions.create', ['assignment_id' => $task->id]) }}" class="btn btn-primary btn-sm">Kumpulkan Tugas</a>
            </div>
        @empty
            <p style="color:#6b7280;">Belum ada tugas pada mata pelajaran ini.</p>
        @endforelse
    </div>
</div>
@endsection
