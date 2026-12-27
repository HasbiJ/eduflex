<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Models\Student;
use App\Models\TaskSubmission;
use App\Models\VideoComment;

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\Guru\LearningVideoApiController;
use App\Http\Controllers\Api\Guru\MaterialApiController;
use App\Http\Controllers\Api\Guru\AssignmentApiController;

// ==========================================
// LOGIN API
// ==========================================
Route::post('/login', [AuthApiController::class, 'login']);

// ==========================================
// ROUTE YANG MEMBUTUHKAN TOKEN SANCTUM
// ==========================================
Route::middleware('auth:sanctum')->group(function () {

    // Informasi user yang sedang login
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Logout API
    Route::post('/logout', [AuthApiController::class, 'logout']);

    // ======================================
    // API KHUSUS GURU
    // ======================================
    Route::middleware('guru.api')->group(function () {

        // Learning Videos
        Route::apiResource(
            'guru/learning-videos',
            LearningVideoApiController::class
        )->names([
            'index' => 'api.guru.learning-videos.index',
            'store' => 'api.guru.learning-videos.store',
            'show' => 'api.guru.learning-videos.show',
            'update' => 'api.guru.learning-videos.update',
            'destroy' => 'api.guru.learning-videos.destroy',
        ]);

        // Materials
        Route::get('/guru/materials', [
            MaterialApiController::class, 'index'
        ]);

        Route::post('/guru/materials', [
            MaterialApiController::class, 'store'
        ]);

        Route::put('/guru/materials/{id}', [
            MaterialApiController::class, 'update'
        ]);

        Route::delete('/guru/materials/{id}', [
            MaterialApiController::class, 'destroy'
        ]);

        // Assignments
        Route::get('/guru/assignments', [
            AssignmentApiController::class, 'index'
        ]);

        Route::post('/guru/assignments', [
            AssignmentApiController::class, 'store'
        ]);

        Route::put('/guru/assignments/{id}', [
            AssignmentApiController::class, 'update'
        ]);

        Route::delete('/guru/assignments/{id}', [
            AssignmentApiController::class, 'destroy'
        ]);
    });

    // ======================================
    // API KHUSUS SISWA
    // ======================================
    Route::middleware('siswa.api')
        ->prefix('siswa')
        ->group(function () {

        // Logout khusus Siswa
        Route::post('/logout', function (Request $request) {
            $token = $request->user()->currentAccessToken();

            if ($token) {
                $token->delete();
            }

            return response()->json([
                'message' => 'Logout berhasil'
            ]);
        });

        // ==================================
        // CRUD 1: PROFIL SISWA
        // ==================================

        Route::get('/profile', function (Request $request) {
            return response()->json(
                $request->user()->student
            );
        });

        Route::post('/profile', function (Request $request) {
            $data = $request->validate([
                'nis' => 'required|string|unique:students,nis',
                'class_name' => 'required|string',
                'phone' => 'nullable|string',
                'address' => 'nullable|string',
                'date_of_birth' => 'nullable|date',
            ]);

            $data['user_id'] = $request->user()->id;

            return response()->json(
                Student::create($data),
                201
            );
        });

        Route::put('/profile/{student}', function (
            Request $request,
            Student $student
        ) {
            if ($student->user_id !== $request->user()->id) {
                return response()->json([
                    'message' => 'Forbidden'
                ], 403);
            }

            $student->update($request->only([
                'nis',
                'class_name',
                'phone',
                'address',
                'date_of_birth'
            ]));

            return response()->json($student);
        });

        Route::delete('/profile/{student}', function (
            Request $request,
            Student $student
        ) {
            if ($student->user_id !== $request->user()->id) {
                return response()->json([
                    'message' => 'Forbidden'
                ], 403);
            }

            $student->delete();

            return response()->json([
                'message' => 'Profil dihapus'
            ]);
        });

        // ==================================
        // CRUD 2: PENGUMPULAN TUGAS
        // Menggunakan tabel assignments
        // ==================================

        Route::get('/submissions', function (Request $request) {
            return response()->json(
                TaskSubmission::with('assignment.subject')
                    ->where('user_id', $request->user()->id)
                    ->get()
            );
        });

        Route::post('/submissions', function (Request $request) {
            $data = $request->validate([
                'assignment_id' => 'required|exists:assignments,id',
                'file_path' => 'required|file|mimes:pdf,doc,docx,zip,jpg,png|max:5120',
                'note' => 'nullable|string|max:500',
            ]);

            // Cegah pengumpulan ganda
            $alreadySubmitted = TaskSubmission::where(
                'assignment_id',
                $data['assignment_id']
            )
                ->where('user_id', $request->user()->id)
                ->exists();

            if ($alreadySubmitted) {
                return response()->json([
                    'message' => 'Anda sudah mengumpulkan tugas ini.'
                ], 422);
            }

            $path = $request->file('file_path')->store(
                'submissions',
                'public'
            );

            $submission = TaskSubmission::create([
                'assignment_id' => $data['assignment_id'],
                'user_id' => $request->user()->id,
                'file_path' => $path,
                'note' => $data['note'] ?? null,
                'status' => 'Dikumpulkan',
            ]);

            return response()->json($submission, 201);
        });

        Route::delete('/submissions/{submission}', function (
            Request $request,
            TaskSubmission $submission
        ) {
            if ($submission->user_id !== $request->user()->id) {
                return response()->json([
                    'message' => 'Forbidden'
                ], 403);
            }

            \Illuminate\Support\Facades\Storage::disk('public')
                ->delete($submission->file_path);

            $submission->delete();

            return response()->json([
                'message' => 'Pengumpulan tugas dihapus'
            ]);
        });

        // ==================================
        // CRUD 3: KOMENTAR VIDEO
        // ==================================

        Route::get('/video-comments', function (Request $request) {
            return response()->json(
                VideoComment::with('learningVideo')
                    ->where('user_id', $request->user()->id)
                    ->get()
            );
        });

        Route::post('/video-comments', function (Request $request) {
            $data = $request->validate([
                'learning_video_id' => 'required|exists:learning_videos,id',
                'comment' => 'required|string',
            ]);

            $data['user_id'] = $request->user()->id;

            return response()->json(
                VideoComment::create($data),
                201
            );
        });

        Route::put('/video-comments/{videoComment}', function (
            Request $request,
            VideoComment $videoComment
        ) {
            if ($videoComment->user_id !== $request->user()->id) {
                return response()->json([
                    'message' => 'Forbidden'
                ], 403);
            }

            $videoComment->update(
                $request->validate([
                    'comment' => 'required|string'
                ])
            );

            return response()->json($videoComment);
        });

        Route::delete('/video-comments/{videoComment}', function (
            Request $request,
            VideoComment $videoComment
        ) {
            if ($videoComment->user_id !== $request->user()->id) {
                return response()->json([
                    'message' => 'Forbidden'
                ], 403);
            }

            $videoComment->delete();

            return response()->json([
                'message' => 'Komentar dihapus'
            ]);
        });
    });
});
