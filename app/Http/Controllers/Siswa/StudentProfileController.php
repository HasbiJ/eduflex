<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StudentProfileController extends Controller
{
    // READ: Tampilkan profil siswa yang sedang login
    public function index()
    {
        $user = Auth::user();
        $student = $user->student;

        return view('siswa.profile.index', compact('user', 'student'));
    }

    // CREATE: Form isi biodata siswa pertama kali
    public function create()
    {
        if (Auth::user()->student) {
            return redirect()->route('siswa.profile.edit', Auth::user()->student->id);
        }

        return view('siswa.profile.create');
    }

    // STORE: Simpan biodata siswa baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis'           => 'required|string|max:30|unique:students,nis',
            'class_name'    => 'required|string|max:50',
            'phone'         => 'nullable|string|max:20',
            'address'       => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'avatar'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $validated['user_id'] = Auth::id();

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        Student::create($validated);

        return redirect()->route('siswa.profile.index')->with('success', 'Profil siswa berhasil disimpan.');
    }

    public function show(Student $profile)
    {
        return redirect()->route('siswa.profile.index');
    }

    // EDIT: Form ubah biodata siswa
    public function edit(Student $profile)
    {
        if ($profile->user_id !== Auth::id()) {
            abort(403);
        }

        return view('siswa.profile.edit', ['student' => $profile]);
    }

    // UPDATE: Simpan perubahan biodata siswa
    public function update(Request $request, Student $profile)
    {
        if ($profile->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'nis'           => 'required|string|max:30|unique:students,nis,' . $profile->id,
            'class_name'    => 'required|string|max:50',
            'phone'         => 'nullable|string|max:20',
            'address'       => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'avatar'        => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            if ($profile->avatar) {
                Storage::disk('public')->delete($profile->avatar);
            }
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $profile->update($validated);

        return redirect()->route('siswa.profile.index')->with('success', 'Profil siswa berhasil diperbarui.');
    }

    // DELETE: Hapus data profil siswa
    public function destroy(Student $profile)
    {
        if ($profile->user_id !== Auth::id()) {
            abort(403);
        }

        if ($profile->avatar) {
            Storage::disk('public')->delete($profile->avatar);
        }

        $profile->delete();

        return redirect()->route('siswa.profile.index')->with('success', 'Data profil siswa berhasil dihapus.');
    }
}