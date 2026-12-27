@extends('layouts.siswa')
@section('title', $video->title . ' - EduFlex')

@section('content')
<div class="page-header">
    <h2 class="page-title">{{ $video->title }}</h2>
    <a href="{{ route('siswa.videos.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card">
    <p style="font-size:13px; color:#6b7280; margin-bottom:12px;">Diunggah oleh: <strong>{{ $video->user->name ?? 'Guru' }}</strong></p>

    <div style="margin-bottom: 16px;">
        <a href="{{ $video->video_url }}" target="_blank" class="btn btn-primary">Buka Link Video Pembelajaran</a>
    </div>

    <p style="font-size:14px; color:#374151;">{{ $video->description }}</p>
</div>

<div class="card">
    <h3 style="margin-bottom: 14px;">Diskusi & Komentar ({{ $video->comments->count() }})</h3>

    <form action="{{ route('siswa.video-comments.store') }}" method="POST" style="margin-bottom: 24px;">
        @csrf
        <input type="hidden" name="learning_video_id" value="{{ $video->id }}">
        <div class="form-group">
            <textarea name="comment" class="form-control" rows="2" placeholder="Tulis komentar atau pertanyaan..." required></textarea>
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Kirim Komentar</button>
    </form>

    @forelse($video->comments as $comment)
        <div style="padding: 12px; border:1px solid #e5e7eb; border-radius:8px; margin-bottom:10px; display:flex; justify-content:space-between; align-items:flex-start;">
            <div>
                <strong>{{ $comment->user->name ?? 'User' }}</strong>
                <small style="color:#6b7280; margin-left:6px;">{{ $comment->created_at->diffForHumans() }}</small>
                <p style="margin-top:6px; font-size:14px;">{{ $comment->comment }}</p>
            </div>

            @if($comment->user_id === Auth::id())
                <div style="display:flex; gap:6px;">
                    <a href="{{ route('siswa.video-comments.edit', $comment->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                    <form action="{{ route('siswa.video-comments.destroy', $comment->id) }}" method="POST" onsubmit="return confirm('Hapus komentar ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </div>
            @endif
        </div>
    @empty
        <p style="color:#6b7280;">Belum ada komentar pada video ini.</p>
    @endforelse
</div>
@endsection