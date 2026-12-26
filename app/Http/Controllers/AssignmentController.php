<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssignmentController extends Controller
{
    // Tampilkan daftar tugas
    public function index($id)
    {
        $subject = Subject::where('user_id', Auth::id())
            ->findOrFail($id);

        $assignments = Assignment::where('user_id', Auth::id())
            ->where('subject_id', $subject->id)
            ->latest()
            ->get();

        return view('courses.assignments.index', compact(
            'subject',
            'assignments'
        ));
    }

    // Form tambah tugas
    public function create($id)
    {
        $subject = Subject::where('user_id', Auth::id())
            ->findOrFail($id);

        return view('courses.assignments.create', compact('subject'));
    }

    // Simpan tugas baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_id'  => 'required|exists:subjects,id',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date'    => 'nullable|date',
        ]);

        $subject = Subject::where('user_id', Auth::id())
            ->findOrFail($validated['subject_id']);

        Assignment::create([
            'subject_id'  => $subject->id,
            'user_id'     => Auth::id(),
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'due_date'    => $validated['due_date'] ?? null,
        ]);

        return redirect()
            ->route('courses.assignments.index', $subject->id)
            ->with('success', 'Tugas berhasil ditambahkan!');
    }

    // Form edit tugas
    public function edit($id)
    {
        $assignment = Assignment::where('user_id', Auth::id())
            ->findOrFail($id);

        $subject = Subject::where('user_id', Auth::id())
            ->findOrFail($assignment->subject_id);

        return view('courses.assignments.edit', compact(
            'assignment',
            'subject'
        ));
    }

    // Simpan perubahan tugas
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date'    => 'nullable|date',
        ]);

        $assignment = Assignment::where('user_id', Auth::id())
            ->findOrFail($id);

        $assignment->update([
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null,
            'due_date'    => $validated['due_date'] ?? null,
        ]);

        return redirect()
            ->route('courses.assignments.index', $assignment->subject_id)
            ->with('success', 'Tugas berhasil diperbarui!');
    }

    // Hapus tugas
    public function destroy($id)
    {
        $assignment = Assignment::where('user_id', Auth::id())
            ->findOrFail($id);

        $assignment->delete();

        return redirect()->back()
            ->with('success', 'Tugas berhasil dihapus!');
    }
}
