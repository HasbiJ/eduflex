<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SchoolClassController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::with('waliKelas')->withCount('students')->orderBy('name')->paginate(10);

        $ringkas = [
            'kelas'          => SchoolClass::count(),
            'siswa_berkelas' => User::where('role', 'siswa')->whereNotNull('school_class_id')->count(),
            'siswa_tanpa'    => User::where('role', 'siswa')->whereNull('school_class_id')->count(),
        ];

        $perTingkat = SchoolClass::selectRaw('tingkat, count(*) as total')->groupBy('tingkat')->pluck('total', 'tingkat');

        return view('admin.classes.index', compact('classes', 'ringkas', 'perTingkat'));
    }

    public function create()
    {
        return $this->form(new SchoolClass);
    }

    public function store(Request $request)
    {
        SchoolClass::create($this->validated($request, new SchoolClass));

        return redirect()->route('admin.classes.index')->with('success', 'Kelas berhasil ditambahkan');
    }

    public function edit(SchoolClass $class)
    {
        return $this->form($class);
    }

    public function update(Request $request, SchoolClass $class)
    {
        $class->update($this->validated($request, $class));

        return redirect()->route('admin.classes.index')->with('success', 'Kelas berhasil diperbarui');
    }

    public function destroy(SchoolClass $class)
    {
        $class->delete();

        return back()->with('success', 'Kelas berhasil dihapus');
    }

    private function form(SchoolClass $class)
    {
        return view('admin.classes.form', ['class' => $class, 'teachers' => User::where('role', 'guru')->orderBy('name')->get()]);
    }

    private function validated(Request $request, SchoolClass $class): array
    {
        return $request->validate([
            'name'          => ['required', 'string', Rule::unique('school_classes')->where('tahun_ajaran', $request->tahun_ajaran)->ignore($class->id)],
            'tingkat'       => 'required|in:X,XI,XII',
            'jurusan'       => 'nullable|string',
            'wali_kelas_id' => ['nullable', Rule::exists('users', 'id')->where('role', 'guru')],
            'tahun_ajaran'  => 'required|string',
        ]);
    }
}
