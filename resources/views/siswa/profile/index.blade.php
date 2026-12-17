@extends('layouts.siswa')
@section('title', 'Profil Siswa - EduFlex')

@section('content')
<div class="page-header">
    <h2 class="page-title">Profil Siswa</h2>
    @if(!$student)
        <a href="{{ route('siswa.profile.create') }}" class="btn btn-primary">+ Lengkapi Profil</a>
    @endif
</div>

@if($student)
    <div class="grid-2">
        <div class="card">
            <div style="display:flex; align-items:center; gap:16px; margin-bottom:20px;">
                @if($student->avatar)
                    <img src="{{ asset('storage/' . $student->avatar) }}" alt="Foto Profil" style="width:80px; height:80px; border-radius:50%; object-fit:cover;">
                @else
                    <div class="avatar-circle" style="width:80px; height:80px; font-size:28px;">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                @endif
                <div>
                    <h3>{{ $user->name }}</h3>
                    <p style="color:#6b7280; font-size:14px;">{{ $user->email }}</p>
                    <span class="badge badge-warning" style="margin-top:4px;">{{ $student->class_name }}</span>
                </div>
            </div>

            <table class="table">
                <tr><th>NIS</th><td>{{ $student->nis }}</td></tr>
                <tr><th>Kelas</th><td>{{ $student->class_name }}</td></tr>
                <tr><th>No. Telepon</th><td>{{ $student->phone ?? '-' }}</td></tr>
                <tr><th>Tanggal Lahir</th><td>{{ $student->date_of_birth ?? '-' }}</td></tr>
                <tr><th>Alamat</th><td>{{ $student->address ?? '-' }}</td></tr>
            </table>

            <div style="margin-top: 20px; display:flex; gap:10px;">
                <a href="{{ route('siswa.profile.edit', $student->id) }}" class="btn btn-primary">Edit Profil</a>
                <form action="{{ route('siswa.profile.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data profil ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus Profil</button>
                </form>
            </div>
        </div>

        <div class="card" style="background: linear-gradient(135deg, #1f2937, #374151); color:#fff;">
            <p style="font-size:12px; letter-spacing:1px; color:#f59e0b; font-weight:700;">KARTU PELAJAR DIGITAL EDUFLEX</p>
            <h2 style="margin: 14px 0 4px;">{{ $user->name }}</h2>
            <p style="color:#d1d5db; margin-bottom:18px;">NIS: {{ $student->nis }}</p>
            <p style="font-size:14px;">Kelas: <strong>{{ $student->class_name }}</strong></p>
            <p style="font-size:14px;">Email: {{ $user->email }}</p>
            <p style="font-size:12px; color:#9ca3af; margin-top:24px;">Status: Siswa Aktif</p>
        </div>
    </div>
@else
    <div class="card">
        <p style="margin-bottom: 12px;">Data biodata siswa belum diisi.</p>
        <a href="{{ route('siswa.profile.create') }}" class="btn btn-primary">Isi Biodata Sekarang</a>
    </div>
@endif
@endsection