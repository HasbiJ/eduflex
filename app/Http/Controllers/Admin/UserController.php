<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with('schoolClass')
            ->whereIn('role', ['guru', 'siswa'])
            ->when($request->role, fn ($q, $role) => $q->where('role', $role))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $jumlah = [
            'guru'  => User::where('role', 'guru')->count(),
            'siswa' => User::where('role', 'siswa')->count(),
            'kelas' => SchoolClass::count(),
        ];

        $perKelas = SchoolClass::withCount('students')->orderBy('name')->get();

        return view('admin.users.index', compact('users', 'jumlah', 'perKelas'));
    }

    public function create()
    {
        return $this->form(new User);
    }

    public function store(Request $request)
    {
        User::create($this->validated($request, new User));

        return redirect()->route('admin.users.index')->with('success', 'Akun berhasil ditambahkan');
    }

    public function edit(User $user)
    {
        abort_if($user->role === 'admin', 403);

        return $this->form($user);
    }

    public function update(Request $request, User $user)
    {
        abort_if($user->role === 'admin', 403);
        $user->update($this->validated($request, $user));

        return redirect()->route('admin.users.index')->with('success', 'Akun berhasil diperbarui');
    }

    public function destroy(User $user)
    {
        abort_if($user->role === 'admin', 403);
        $user->delete();

        return back()->with('success', 'Akun berhasil dihapus');
    }

    private function form(User $user)
    {
        return view('admin.users.form', ['user' => $user, 'classes' => SchoolClass::orderBy('name')->get()]);
    }

    private function validated(Request $request, User $user): array
    {
        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password'        => [$user->exists ? 'nullable' : 'required', 'min:6'],
            'role'            => 'required|in:guru,siswa',
            'school_class_id' => 'nullable|exists:school_classes,id',
        ]);

        // password kosong saat edit = tidak diganti
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        if ($data['role'] !== 'siswa') {
            $data['school_class_id'] = null;
        }

        return $data;
    }
}
