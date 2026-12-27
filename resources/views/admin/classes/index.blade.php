@extends('admin.layout')
@section('title', 'Data kelas')

@section('content')
<div class="grid grid-cols-1 gap-4 mb-6 sm:grid-cols-3">
    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <p class="text-sm text-gray-500">Jumlah kelas</p>
        <p class="text-3xl font-extrabold text-purple-700">{{ $ringkas['kelas'] }}</p>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <p class="text-sm text-gray-500">Siswa sudah punya kelas</p>
        <p class="text-3xl font-extrabold text-orange-500">{{ $ringkas['siswa_berkelas'] }}</p>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <p class="text-sm text-gray-500">Siswa belum punya kelas</p>
        <p class="text-3xl font-extrabold text-gray-800">{{ $ringkas['siswa_tanpa'] }}</p>
    </div>
</div>

<div class="rounded-2xl bg-white p-5 shadow-sm mb-6">
    <h2 class="font-bold mb-4">Jumlah kelas per tingkat</h2>
    @foreach (['X', 'XI', 'XII'] as $t)
        @include('admin.partials.bar', ['label' => 'Kelas ' . $t, 'nilai' => $perTingkat[$t] ?? 0, 'maks' => $perTingkat->max() ?? 1, 'warna' => 'bg-purple-600'])
    @endforeach
</div>

<a href="{{ route('admin.classes.create') }}" class="btn mb-4">Tambah kelas</a>

<div class="overflow-x-auto rounded-2xl bg-white shadow-sm">
    <table class="w-full text-sm">
        <thead>
            <tr><th>Kelas</th><th>Tingkat</th><th>Jurusan</th><th>Wali kelas</th><th>Tahun ajaran</th><th>Siswa</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($classes as $class)
                <tr>
                    <td>{{ $class->name }}</td>
                    <td>{{ $class->tingkat }}</td>
                    <td>{{ $class->jurusan ?? '-' }}</td>
                    <td>{{ $class->waliKelas->name ?? '-' }}</td>
                    <td>{{ $class->tahun_ajaran }}</td>
                    <td>{{ $class->students_count }}</td>
                    <td class="whitespace-nowrap">
                        <a href="{{ route('admin.classes.edit', $class) }}" class="font-bold text-purple-700 mr-3">Edit</a>
                        <form action="{{ route('admin.classes.destroy', $class) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus kelas ini? Jadwal kelas ikut terhapus.')">
                            @csrf @method('DELETE')
                            <button class="font-bold text-red-600">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">Belum ada kelas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $classes->links() }}</div>
@endsection
