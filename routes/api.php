<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\Student;
use App\Models\TaskSubmission;
use App\Models\VideoComment;

// 1. Login API untuk mendapatkan Bearer Token di Postman
Route::post('/login', function (Request $request) {
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Email atau password salah'], 401);
    }

    $token = $user->createToken('postman-token')->plainTextToken;

    return response()->json([
        'token' => $token,
        'user'  => $user,
    ]);
});

// 2. Route terproteksi token Sanctum
Route::middleware('auth:sanctum')->prefix('siswa')->group(function () {

    // Logout API (hapus token)
    Route::post('/logout', function (Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logout berhasil']);
    });

    // CRUD 1: Profil Siswa
    Route::get('/profile', fn (Request $request) => response()->json($request->user()->student));
    Route::post('/profile', function (Request $request) {
        $data = $request->validate([
            'nis'           => 'required|string|unique:students,nis',
            'class_name'    => 'required|string',
            'phone'         => 'nullable|string',
            'address'       => 'nullable|string',
            'date_of_birth' => 'nullable|date',
        ]);
        $data['user_id'] = $request->user()->id;
        return response()->json(Student::create($data), 201);
    });
    Route::put('/profile/{student}', function (Request $request, Student $student) {
        if ($student->user_id !== $request->user()->id) return response()->json(['message' => 'Forbidden'], 403);
        $student->update($request->only(['nis', 'class_name', 'phone', 'address', 'date_of_birth']));
        return response()->json($student);
    });
    Route::delete('/profile/{student}', function (Request $request, Student $student) {
        if ($student->user_id !== $request->user()->id) return response()->json(['message' => 'Forbidden'], 403);
        $student->delete();
        return response()->json(['message' => 'Profil dihapus']);
    });

    // CRUD 2: Pengumpulan Tugas
    Route::get('/submissions', fn (Request $request) => response()->json(
        TaskSubmission::with('task.subject')->where('user_id', $request->user()->id)->get()
    ));
    Route::post('/submissions', function (Request $request) {
        $data = $request->validate([
            'task_id'   => 'required|exists:tasks,id',
            'file_path' => 'required|file|mimes:pdf,doc,docx,zip,jpg,png|max:5120',
            'note'      => 'nullable|string',
        ]);
        $path = $request->file('file_path')->store('submissions', 'public');
        $submission = TaskSubmission::create([
            'task_id'   => $data['task_id'],
            'user_id'   => $request->user()->id,
            'file_path' => $path,
            'note'      => $data['note'] ?? null,
            'status'    => 'Dikumpulkan',
        ]);
        return response()->json($submission, 201);
    });
    Route::delete('/submissions/{submission}', function (Request $request, TaskSubmission $submission) {
        if ($submission->user_id !== $request->user()->id) return response()->json(['message' => 'Forbidden'], 403);
        $submission->delete();
        return response()->json(['message' => 'Pengumpulan tugas dihapus']);
    });

    // CRUD 3: Komentar Video
    Route::get('/video-comments', fn (Request $request) => response()->json(
        VideoComment::with('learningVideo')->where('user_id', $request->user()->id)->get()
    ));
    Route::post('/video-comments', function (Request $request) {
        $data = $request->validate([
            'learning_video_id' => 'required|exists:learning_videos,id',
            'comment'           => 'required|string',
        ]);
        $data['user_id'] = $request->user()->id;
        return response()->json(VideoComment::create($data), 201);
    });
    Route::put('/video-comments/{videoComment}', function (Request $request, VideoComment $videoComment) {
        if ($videoComment->user_id !== $request->user()->id) return response()->json(['message' => 'Forbidden'], 403);
        $videoComment->update($request->validate(['comment' => 'required|string']));
        return response()->json($videoComment);
    });
    Route::delete('/video-comments/{videoComment}', function (Request $request, VideoComment $videoComment) {
        if ($videoComment->user_id !== $request->user()->id) return response()->json(['message' => 'Forbidden'], 403);
        $videoComment->delete();
        return response()->json(['message' => 'Komentar dihapus']);
    });
});