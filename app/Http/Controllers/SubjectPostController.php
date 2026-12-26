<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\SubjectPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubjectPostController extends Controller
{
    // Tampilkan form tambah materi
    public function create($id)
    {
        $subject = Subject::where('user_id', Auth::id())
            ->findOrFail($id);

        return view('courses.materials.create', compact('subject'));
    }

    // Tampilkan form edit materi
    public function edit($id)
    {
        $material = SubjectPost::where('user_id', Auth::id())
            ->where('type', 'module')
            ->findOrFail($id);

        $subject = Subject::where('user_id', Auth::id())
            ->findOrFail($material->subject_id);

        return view('courses.materials.edit', compact(
            'material',
            'subject'
        ));
    }

    // Simpan materi baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_id' => 'required|exists:subjects,id',
            'type'       => 'required|in:news,module',
            'title'      => 'required|string|max:255',
            'content'    => 'nullable|string',
        ]);

        // Pastikan kelas milik Guru yang sedang login
        $subject = Subject::where('user_id', Auth::id())
            ->findOrFail($validated['subject_id']);

        SubjectPost::create([
            'subject_id' => $subject->id,
            'user_id'    => Auth::id(),
            'type'       => $validated['type'],
            'title'      => $validated['title'],
            'content'    => $validated['content'] ?? null,
        ]);

        return redirect()
            ->route('courses.materials.index', $subject->id)
            ->with('success', 'Materi berhasil ditambahkan!');
    }

    // Simpan perubahan materi
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'nullable|string',
        ]);

        // Pastikan materi milik Guru yang sedang login
        $material = SubjectPost::where('user_id', Auth::id())
            ->where('type', 'module')
            ->findOrFail($id);

        $material->update([
            'title'   => $validated['title'],
            'content' => $validated['content'] ?? null,
        ]);

        return redirect()
            ->route('courses.materials.index', $material->subject_id)
            ->with('success', 'Materi berhasil diperbarui!');
    }

    // Hapus materi
    public function destroy($id)
    {
        // Pastikan materi milik Guru yang sedang login
        $material = SubjectPost::where('user_id', Auth::id())
            ->where('type', 'module')
            ->findOrFail($id);

        $material->delete();

        return redirect()->back()
            ->with('success', 'Materi berhasil dihapus!');
    }
}
