<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\TaskSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StudentTaskController extends Controller
{
    // READ: Daftar tugas dan status pengumpulan siswa
    public function index()
    {
        $tasks = Assignment::with([
            'subject',
            'submissions' => function ($query) {
                $query->where('user_id', Auth::id());
            }
        ])->latest()->get();

        return view('siswa.submissions.index', compact('tasks'));
    }

    // CREATE: Form pengumpulan tugas
    public function create(Request $request)
    {
        $tasks = Assignment::with('subject')->get();

        $selectedAssignmentId = $request->query('assignment_id');

        return view('siswa.submissions.create', compact(
            'tasks',
            'selectedAssignmentId'
        ));
    }

    // STORE: Simpan pengumpulan tugas
    public function store(Request $request)
    {
        $validated = $request->validate([
            'assignment_id' => 'required|exists:assignments,id',
            'file_path' => 'required|file|mimes:pdf,doc,docx,zip,jpg,png|max:5120',
            'note' => 'nullable|string|max:500',
        ]);

        $alreadySubmitted = TaskSubmission::where(
            'assignment_id',
            $validated['assignment_id']
        )
            ->where('user_id', Auth::id())
            ->exists();

        if ($alreadySubmitted) {
            return back()->withErrors([
                'assignment_id' => 'Anda sudah mengumpulkan tugas ini. Silakan edit pengumpulan sebelumnya.'
            ]);
        }

        $filePath = $request->file('file_path')->store(
            'submissions',
            'public'
        );

        TaskSubmission::create([
            'assignment_id' => $validated['assignment_id'],
            'user_id' => Auth::id(),
            'file_path' => $filePath,
            'note' => $validated['note'] ?? null,
            'status' => 'Dikumpulkan',
        ]);

        return redirect()
            ->route('siswa.submissions.index')
            ->with('success', 'Tugas berhasil dikumpulkan.');
    }

    // READ DETAIL: Detail pengumpulan
    public function show(TaskSubmission $submission)
    {
        if ($submission->user_id !== Auth::id()) {
            abort(403);
        }

        $submission->load('assignment.subject');

        return view('siswa.submissions.show', compact('submission'));
    }

    // EDIT: Form edit pengumpulan
    public function edit(TaskSubmission $submission)
    {
        if ($submission->user_id !== Auth::id()) {
            abort(403);
        }

        $submission->load('assignment.subject');

        return view('siswa.submissions.edit', compact('submission'));
    }

    // UPDATE: Perbarui pengumpulan
    public function update(Request $request, TaskSubmission $submission)
    {
        if ($submission->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'file_path' => 'nullable|file|mimes:pdf,doc,docx,zip,jpg,png|max:5120',
            'note' => 'nullable|string|max:500',
        ]);

        if ($request->hasFile('file_path')) {
            Storage::disk('public')->delete($submission->file_path);

            $submission->file_path = $request
                ->file('file_path')
                ->store('submissions', 'public');
        }

        $submission->note = $validated['note'] ?? $submission->note;
        $submission->save();

        return redirect()
            ->route('siswa.submissions.index')
            ->with('success', 'Pengumpulan tugas berhasil diperbarui.');
    }

    // DELETE: Hapus pengumpulan
    public function destroy(TaskSubmission $submission)
    {
        if ($submission->user_id !== Auth::id()) {
            abort(403);
        }

        Storage::disk('public')->delete($submission->file_path);
        $submission->delete();

        return redirect()
            ->route('siswa.submissions.index')
            ->with('success', 'Pengumpulan tugas berhasil dihapus.');
    }
}
