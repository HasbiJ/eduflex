<?php

namespace App\Http\Controllers\Api\Guru;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\SubjectPost;
use Illuminate\Http\Request;

class MaterialApiController extends Controller
{
    // GET: Menampilkan semua materi milik guru
    public function index()
    {
        $materials = SubjectPost::where('user_id', auth()->id())
            ->where('type', 'module')
            ->with('subject')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data materi berhasil ditampilkan',
            'data' => $materials
        ], 200);
    }

    // POST: Menambahkan materi pembelajaran
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_id' => 'required|integer|exists:subjects,id',
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
        ]);

        // Memastikan kelas tersebut milik guru yang login
        $subject = Subject::where('user_id', auth()->id())
            ->findOrFail($validated['subject_id']);

        $material = SubjectPost::create([
            'subject_id' => $subject->id,
            'user_id' => auth()->id(),
            'type' => 'module',
            'title' => $validated['title'],
            'content' => $validated['content'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Materi berhasil ditambahkan',
            'data' => $material
        ], 201);
    }

    public function update(Request $request, $id)
{
    $validated = $request->validate([
        'subject_id' => 'required|integer|exists:subjects,id',
        'title' => 'required|string|max:255',
        'content' => 'nullable|string',
    ]);

    $material = SubjectPost::where('user_id', auth()->id())
        ->where('type', 'module')
        ->findOrFail($id);

    $subject = Subject::where('user_id', auth()->id())
        ->findOrFail($validated['subject_id']);

    $material->update([
        'subject_id' => $subject->id,
        'title' => $validated['title'],
        'content' => $validated['content'] ?? null,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Materi berhasil diperbarui',
        'data' => $material
    ], 200);
}

    // DELETE: Menghapus materi
    public function destroy($id)
    {
        $material = SubjectPost::where('user_id', auth()->id())
            ->where('type', 'module')
            ->findOrFail($id);

        $material->delete();

        return response()->json([
            'success' => true,
            'message' => 'Materi berhasil dihapus'
        ], 200);
    }
}