@extends('layouts.siswa')
@section('title', 'Learning Video Center - EduFlex')

@section('content')
<div class="page-header">
    <h2 class="page-title">Learning Video Center</h2>
</div>

<div class="grid-3">
    @forelse($videos as $video)
        <div class="card">
            <h3 style="margin-bottom: 6px;">{{ $video->title }}</h3>
            <p style="font-size:13px; color:#6b7280; margin-bottom:8px;">Oleh: {{ $video->user->name ?? 'Guru' }} | {{ $video->comments->count() }} Komentar</p>
            <p style="font-size:14px; color:#4b5563; margin-bottom:14px;">{{ Str::limit($video->description, 90) }}</p>
            <a href="{{ route('siswa.videos.show', $video->id) }}" class="btn btn-primary btn-sm">Tonton & Diskusi</a>
        </div>
    @empty
        <div class="card"><p>Belum ada video pembelajaran yang diunggah guru.</p></div>
    @endforelse
</div>
@endsection