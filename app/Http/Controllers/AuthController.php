<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Validasi input registrasi
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:guru,siswa,admin',
            'kode_admin' => [
                'exclude_unless:role,admin',
                'required',
                Rule::in([config('app.admin_code')])
            ],
        ], [
            'kode_admin.required' => 'Kode admin wajib diisi.',
            'kode_admin.in' => 'Kode admin salah.',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil, silakan login.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Admin masuk ke halaman pengelolaan pengguna
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.users.index');
            }

            // Guru masuk ke dashboard
            if (Auth::user()->role === 'guru') {
                return redirect()->route('dashboard');
            }

            // Siswa masuk ke halaman jadwal
            if (Auth::user()->role === 'siswa') {
                return redirect()->route('siswa.jadwal');
            }

            Auth::logout();

            return back()->withErrors([
                'email' => 'Role pengguna tidak valid.'
            ])->withInput();
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.'
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
