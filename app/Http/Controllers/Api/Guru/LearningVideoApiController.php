<?php

namespace App\Http\Controllers\Api\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LearningVideoApiController extends Controller
{
public function index()
{
    $videos = auth()->user()
        ->learningVideos()
        ->latest()
        ->paginate(10);

    return response()->json([
        'success' => true,
        'message' => 'Data video berhasil ditampilkan',
        'data' => $videos
    ], 200);
}

    // 2. Menambahkan video
public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'video_url' => 'required|url',
    ]);

    $video = auth()->user()
        ->learningVideos()
        ->create($validated);

    return response()->json([
        'success' => true,
        'message' => 'Video berhasil ditambahkan',
        'data' => $video
    ], 201);
}

    // 3. Menampilkan detail satu video
public function show($id)
{
    $video = auth()->user()
        ->learningVideos()
        ->findOrFail($id);

    return response()->json([
        'success' => true,
        'message' => 'Detail video berhasil ditampilkan',
        'data' => $video
    ], 200);
}

    // 4. Memperbarui video
public function update(Request $request, $id)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'video_url' => 'required|url',
    ]);

    $video = auth()->user()
        ->learningVideos()
        ->findOrFail($id);

    $video->update($validated);

    return response()->json([
        'success' => true,
        'message' => 'Video berhasil diperbarui',
        'data' => $video
    ], 200);
}

    // 5. Menghapus video
public function destroy($id)
{
    $video = auth()->user()
        ->learningVideos()
        ->findOrFail($id);

    $video->delete();

    return response()->json([
        'success' => true,
        'message' => 'Video berhasil dihapus'
    ], 200);
}
}