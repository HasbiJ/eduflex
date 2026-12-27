@extends('layouts.siswa')
@section('title', 'Edit Komentar - EduFlex')

@section('content')
<div class="page-header">
    <h2 class="page-title">Edit Komentar</h2>
    <a href="{{ route('siswa.videos.show', $comment->learning_video_id) }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card">
    <form action="{{ route('siswa.video-comments.update', $comment->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Komentar *</label>
            <textarea name="comment" class="form-control" rows="3" required>{{ old('comment', $comment->comment) }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
</div>
@endsection