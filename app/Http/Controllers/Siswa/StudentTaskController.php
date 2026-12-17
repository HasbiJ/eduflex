<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\TaskSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StudentTaskController extends Controller
{
    // READ: Daftar semua tugas + status pengumpulan milik siswa yang login
    public function index()
    {
        $tasks = Task::with(['subject', 'submissions' => function ($query) {
            $query->where('user_id', Auth::id());
        }])->latest()->get();

        return view('siswa.submissions.index', compact('tasks'));
    }

    // CREATE: Form kumpulkan tugas (menerima ?task_id=...)
    public function create(Request $request)
    {
        $tasks = Task::with('subject')->get();
        $selectedTaskId = $request->query('task_id');

        return view('siswa.submissions.create', compact('tasks', 'selectedTaskId'));
    }

    // STORE: Simpan file pengumpulan tugas baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'task_id'   => 'required|exists:tasks,id',
            'file_path' => 'required|file|mimes:pdf,doc,docx,zip,jpg,png|max:5120',
            'note'      => 'nullable|string|max:500',
        ]);

        // Cegah pengumpulan ganda untuk tugas yang sama
        $alreadySubmitted = TaskSubmission::where('task_id', $validated['task_id'])
            ->where('user_id', Auth::id())
            ->exists();

        if ($alreadySubmitted) {
            return back()->withErrors(['task_id' => 'Anda sudah mengumpulkan tugas ini. Silakan edit pengumpulan sebelumnya.']);
        }

        $filePath = $request->file('file_path')->store('submissions', 'public');

        TaskSubmission::create([
            'task_id'   => $validated['task_id'],
            'user_id'   => Auth::id(),
            'file_path' => $filePath,
            'note'      => $validated['note'] ?? null,
            'status'    => 'Dikumpulkan',
        ]);

        return redirect()->route('siswa.submissions.index')->with('success', 'Tugas berhasil dikumpulkan.');
    }

    // READ DETAIL: Lihat detail pengumpulan tugas
    public function show(TaskSubmission $submission)
    {
        if ($submission->user_id !== Auth::id()) {
            abort(403);
        }

        $submission->load('task.subject');
        return view('siswa.submissions.show', compact('submission'));
    }

    // EDIT: Form ganti file atau catatan pengumpulan tugas
    public function edit(TaskSubmission $submission)
    {
        if ($submission->user_id !== Auth::id()) {
            abort(403);
        }

        $submission->load('task.subject');
        return view('siswa.submissions.edit', compact('submission'));
    }

    // UPDATE: Simpan perubahan pengumpulan tugas
    public function update(Request $request, TaskSubmission $submission)
    {
        if ($submission->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'file_path' => 'nullable|file|mimes:pdf,doc,docx,zip,jpg,png|max:5120',
            'note'      => 'nullable|string|max:500',
        ]);

        if ($request->hasFile('file_path')) {
            Storage::disk('public')->delete($submission->file_path);
            $submission->file_path = $request->file('file_path')->store('submissions', 'public');
        }

        $submission->note = $validated['note'] ?? $submission->note;
        $submission->save();

        return redirect()->route('siswa.submissions.index')->with('success', 'Pengumpulan tugas berhasil diperbarui.');
    }

    // DELETE: Hapus/batalkan pengumpulan tugas
    public function destroy(TaskSubmission $submission)
    {
        if ($submission->user_id !== Auth::id()) {
            abort(403);
        }

        Storage::disk('public')->delete($submission->file_path);
        $submission->delete();

        return redirect()->route('siswa.submissions.index')->with('success', 'Pengumpulan tugas berhasil dihapus.');
    }
}