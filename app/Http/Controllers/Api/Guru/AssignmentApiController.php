<?php

namespace App\Http\Controllers\Api\Guru;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\Subject;
use Illuminate\Http\Request;

class AssignmentApiController extends Controller
{
    // GET: Menampilkan daftar tugas milik guru
    public function index()
    {
        $assignments = Assignment::where('user_id', auth()->id())
            ->with('subject')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data tugas berhasil ditampilkan',
            'data' => $assignments
        ], 200);
    }

    // POST: Membuat tugas baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_id' => 'required|integer|exists:subjects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
        ]);

        // Memastikan kelas milik guru yang login
        $subject = Subject::where('user_id', auth()->id())
            ->findOrFail($validated['subject_id']);

        $assignment = Assignment::create([
            'subject_id' => $subject->id,
            'user_id' => auth()->id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'due_date' => $validated['due_date'] ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tugas berhasil dibuat',
            'data' => $assignment
        ], 201);
    }

    public function update(Request $request, $id)
{
    $validated = $request->validate([
        'subject_id' => 'required|integer|exists:subjects,id',
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'due_date' => 'nullable|date',
    ]);

    $assignment = Assignment::where('user_id', auth()->id())
        ->findOrFail($id);

    $subject = Subject::where('user_id', auth()->id())
        ->findOrFail($validated['subject_id']);

    $assignment->update([
        'subject_id' => $subject->id,
        'title' => $validated['title'],
        'description' => $validated['description'] ?? null,
        'due_date' => $validated['due_date'] ?? null,
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Tugas berhasil diperbarui',
        'data' => $assignment
    ], 200);
}

    // DELETE: Menghapus tugas
    public function destroy($id)
    {
        $assignment = Assignment::where('user_id', auth()->id())
            ->findOrFail($id);

        $assignment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tugas berhasil dihapus'
        ], 200);
    }
}