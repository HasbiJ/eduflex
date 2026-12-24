<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\SubjectPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Assignment;

class SubjectController extends Controller
{
    // Tampilkan semua kelas milik guru yang sedang login
    public function index()
    {
        $subjects = Subject::where('user_id', Auth::id())->get();

        return view('subjects.index', compact('subjects'));
    }

    // Tampilkan form tambah kelas
    public function create()
    {
        return view('subjects.create');
    }

    // Simpan kelas baru
    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required',
            'class_name'   => 'required',
            'description'  => 'nullable',
            'banner_image' => 'nullable|image|max:2048',
        ]);

        // upload gambar banner (kalau ada), disimpan di storage/app/public/banners
        $banner = null;
        if ($request->hasFile('banner_image')) {
            $banner = $request->file('banner_image')->store('banners', 'public');
        }

        Subject::create([
            'user_id'      => Auth::id(),
            'name'         => $request->name,
            'class_name'   => $request->class_name,
            'description'  => $request->description,
            'banner_image' => $banner,
        ]);

        return redirect()->route('subjects.index')->with('success', 'Kelas berhasil ditambahkan');
    }


public function show($id)
{
    // Ambil kelas milik Guru yang sedang login
    $subject = Subject::where('user_id', Auth::id())
        ->findOrFail($id);

    // Ambil semua kelas Guru untuk sidebar
    $subjects = Subject::where('user_id', Auth::id())->get();

    // Ambil materi khusus kelas ini
    $materials = SubjectPost::where('subject_id', $id)
        ->where('type', 'module')
        ->latest()
        ->get();

    // Ambil tugas khusus kelas ini
    $assignments = Assignment::where('subject_id', $id)
        ->latest()
        ->get();

    // Tetap ambil postingan lama agar halaman lama tidak error
    $posts = SubjectPost::where('subject_id', $id)
        ->latest()
        ->get();

    return view('subjects.show', compact(
        'subject',
        'subjects',
        'posts',
        'materials',
        'assignments'
    ));
}


    // Tampilkan form edit kelas
    public function edit($id)
    {
        $subject = Subject::findOrFail($id);

        return view('subjects.edit', compact('subject'));
    }

    // Simpan perubahan kelas
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'         => 'required',
            'class_name'   => 'required',
            'description'  => 'nullable',
            'banner_image' => 'nullable|image|max:2048',
        ]);

        $subject = Subject::findOrFail($id);
        $subject->name        = $request->name;
        $subject->class_name  = $request->class_name;
        $subject->description = $request->description;

        // ganti banner hanya kalau ada gambar baru
        if ($request->hasFile('banner_image')) {
            $subject->banner_image = $request->file('banner_image')->store('banners', 'public');
        }

        $subject->save();

        return redirect()->route('subjects.show', $id)->with('success', 'Kelas berhasil diperbarui');
    }

    public function courses()
    {
        $subjects = Subject::where('user_id', Auth::id())->get();

        return view('courses.index', compact('subjects'));
    }


    public function materials($id)
    {
        // Pastikan kelas milik Guru yang sedang login
        $subject = Subject::where('user_id', Auth::id())
        ->findOrFail($id);

        // Ambil materi berdasarkan kelas
        $materials = SubjectPost::where('subject_id', $id)
        ->where('user_id', Auth::id())
        ->where('type', 'module')
        ->latest()
        ->get();

    return view('courses.materials.index', compact(
        'subject',
        'materials'
    ));
}


public function assignments($id)
{
    // Pastikan kelas milik Guru yang sedang login
    $subject = Subject::where('user_id', Auth::id())
        ->findOrFail($id);

    // Ambil tugas berdasarkan kelas
    $assignments = Assignment::where('subject_id', $id)
        ->where('user_id', Auth::id())
        ->latest()
        ->get();

    return view('courses.assignments.index', compact(
        'subject',
        'assignments'
    ));
}


public function learningVideos($id)
{
    // Pastikan kelas milik Guru yang sedang login
    $subject = Subject::where('user_id', Auth::id())
        ->findOrFail($id);

    // Ambil semua video milik Guru
    $videos = Auth::user()
        ->learningVideos()
        ->latest()
        ->get();

    return view('courses.learning-videos.index', compact(
        'subject',
        'videos'
    ));
}




    // Hapus kelas (postingan ikut terhapus karena onDelete cascade)
    public function destroy($id)
    {
        Subject::findOrFail($id)->delete();

        return redirect()->route('subjects.index')->with('success', 'Kelas berhasil dihapus');
    }
}
