@extends('admin.layout')
@section('title', 'Akun guru dan siswa')

@section('content')
@php
    $totalUser = max($jumlah['guru'] + $jumlah['siswa'], 1);
    $maxKelas  = max($perKelas->max('students_count'), 1);
@endphp

<div class="grid grid-cols-1 gap-4 mb-6 sm:grid-cols-3">
    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <p class="text-sm text-gray-500">Jumlah guru</p>
        <p class="text-3xl font-extrabold text-purple-700">{{ $jumlah['guru'] }}</p>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <p class="text-sm text-gray-500">Jumlah siswa</p>
        <p class="text-3xl font-extrabold text-orange-500">{{ $jumlah['siswa'] }}</p>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <p class="text-sm text-gray-500">Jumlah kelas</p>
        <p class="text-3xl font-extrabold text-gray-800">{{ $jumlah['kelas'] }}</p>
    </div>
</div>

<div class="grid grid-cols-1 gap-4 mb-6 lg:grid-cols-2">
    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <h2 class="font-bold mb-4">Perbandingan guru dan siswa</h2>
        @foreach ([['Guru', $jumlah['guru'], 'bg-purple-600'], ['Siswa', $jumlah['siswa'], 'bg-orange-500']] as [$label, $nilai, $warna])
            <div class="mb-3">
                <div class="flex justify-between text-sm mb-1">
                    <span>{{ $label }}</span>
                    <span class="font-bold">{{ $nilai }} ({{ round($nilai / $totalUser * 100) }}%)</span>
                </div>
                <div class="h-3 rounded-full bg-gray-100">
                    <div class="h-3 rounded-full {{ $warna }}" style="width: {{ round($nilai / $totalUser * 100) }}%"></div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <h2 class="font-bold mb-4">Jumlah siswa per kelas</h2>
        @forelse ($perKelas as $kelas)
            @include('admin.partials.bar', ['label' => $kelas->name, 'nilai' => $kelas->students_count, 'maks' => $maxKelas])
        @empty
            <p class="text-sm text-gray-400">Belum ada data kelas.</p>
        @endforelse
    </div>
</div>

<div class="flex flex-wrap items-center justify-between gap-3 mb-3">
    <p class="text-sm">Tampilkan:
        <a class="underline" href="{{ route('admin.users.index') }}">Semua</a>,
        <a class="underline" href="{{ route('admin.users.index', ['role' => 'guru']) }}">Guru</a>,
        <a class="underline" href="{{ route('admin.users.index', ['role' => 'siswa']) }}">Siswa</a>
    </p>
    <a href="{{ route('admin.users.create') }}" class="btn">Tambah akun</a>
</div>

<div class="overflow-x-auto rounded-2xl bg-white shadow-sm">
    <table class="w-full text-sm">
        <thead>
            <tr><th>Nama</th><th>Email</th><th>Role</th><th>Kelas</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td><span class="rounded-full px-3 py-1 text-xs font-bold {{ $user->role === 'guru' ? 'bg-purple-100 text-purple-700' : 'bg-orange-100 text-orange-600' }}">{{ ucfirst($user->role) }}</span></td>
                    <td>{{ $user->schoolClass->name ?? '-' }}</td>
                    <td class="whitespace-nowrap">
                        <a href="{{ route('admin.users.edit', $user) }}" class="font-bold text-purple-700 mr-3">Edit</a>
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus akun ini? Semua data milik akun ikut terhapus.')">
                            @csrf @method('DELETE')
                            <button class="font-bold text-red-600">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada akun.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection
