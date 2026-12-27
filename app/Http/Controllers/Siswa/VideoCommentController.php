<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\LearningVideo;
use App\Models\VideoComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VideoCommentController extends Controller
{
    // READ: Daftar semua video pembelajaran dari guru
    public function index()
    {
        $videos = LearningVideo::with(['user', 'comments'])->latest()->get();
        return view('siswa.videos.index', compact('videos'));
    }

    // READ DETAIL: Tonton video + lihat daftar komentar
    public function show(LearningVideo $learningVideo)
    {
        $learningVideo->load(['user', 'comments.user']);
        return view('siswa.videos.show', ['video' => $learningVideo]);
    }

    // CREATE (STORE): Tambah komentar siswa di video
    public function store(Request $request)
    {
        $validated = $request->validate([
            'learning_video_id' => 'required|exists:learning_videos,id',
            'comment'           => 'required|string|max:500',
        ]);

        VideoComment::create([
            'learning_video_id' => $validated['learning_video_id'],
            'user_id'           => Auth::id(),
            'comment'           => $validated['comment'],
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan.');
    }

    // EDIT: Form edit komentar milik siswa sendiri
    public function edit(VideoComment $videoComment)
    {
        if ($videoComment->user_id !== Auth::id()) {
            abort(403);
        }

        return view('siswa.videos.edit-comment', ['comment' => $videoComment]);
    }

    // UPDATE: Simpan perubahan komentar
    public function update(Request $request, VideoComment $videoComment)
    {
        if ($videoComment->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'comment' => 'required|string|max:500',
        ]);

        $videoComment->update($validated);

        return redirect()->route('siswa.videos.show', $videoComment->learning_video_id)
            ->with('success', 'Komentar berhasil diperbarui.');
    }

    // DELETE: Hapus komentar milik siswa sendiri
    public function destroy(VideoComment $videoComment)
    {
        if ($videoComment->user_id !== Auth::id()) {
            abort(403);
        }

        $videoId = $videoComment->learning_video_id;
        $videoComment->delete();

        return redirect()->route('siswa.videos.show', $videoId)
            ->with('success', 'Komentar berhasil dihapus.');
    }
}