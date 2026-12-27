@extends('admin.layout')
@section('title', 'Jadwal kelas')

@section('content')
<div class="grid grid-cols-1 gap-4 mb-6 sm:grid-cols-3">
    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <p class="text-sm text-gray-500">Jumlah jadwal</p>
        <p class="text-3xl font-extrabold text-purple-700">{{ $ringkas['jadwal'] }}</p>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <p class="text-sm text-gray-500">Guru yang mengajar</p>
        <p class="text-3xl font-extrabold text-orange-500">{{ $ringkas['guru'] }}</p>
    </div>
    <div class="rounded-2xl bg-white p-5 shadow-sm">
        <p class="text-sm text-gray-500">Ruangan terpakai</p>
        <p class="text-3xl font-extrabold text-gray-800">{{ $ringkas['ruangan'] }}</p>
    </div>
</div>

<div class="rounded-2xl bg-white p-5 shadow-sm mb-6">
    <h2 class="font-bold mb-4">Jumlah jadwal per hari</h2>
    @foreach (\App\Models\Schedule::HARI as $hari)
        @include('admin.partials.bar', ['label' => $hari, 'nilai' => $perHari[$hari] ?? 0, 'maks' => $perHari->max() ?? 1, 'warna' => 'bg-orange-500'])
    @endforeach
</div>

<div class="flex flex-wrap items-center justify-between gap-3 mb-3">
    <form method="GET">
        <select name="kelas" class="rounded-lg border px-3 py-2 text-sm" onchange="this.form.submit()">
            <option value="">Semua kelas</option>
            @foreach ($classes as $c)
                <option value="{{ $c->id }}" @selected(request('kelas') == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </form>
    <a href="{{ route('admin.schedules.create') }}" class="btn">Tambah jadwal</a>
</div>

<div class="overflow-x-auto rounded-2xl bg-white shadow-sm">
    <table class="w-full text-sm">
        <thead>
            <tr><th>Hari</th><th>Jam</th><th>Kelas</th><th>Mapel</th><th>Guru</th><th>Ruangan</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($schedules as $schedule)
                <tr>
                    <td>{{ $schedule->hari }}</td>
                    <td>{{ substr($schedule->jam_mulai, 0, 5) }} - {{ substr($schedule->jam_selesai, 0, 5) }}</td>
                    <td>{{ $schedule->schoolClass->name }}</td>
                    <td>{{ $schedule->mapel }}</td>
                    <td>{{ $schedule->teacher->name }}</td>
                    <td>{{ $schedule->ruangan }}</td>
                    <td class="whitespace-nowrap">
                        <a href="{{ route('admin.schedules.edit', $schedule) }}" class="font-bold text-purple-700 mr-3">Edit</a>
                        <form action="{{ route('admin.schedules.destroy', $schedule) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus jadwal ini?')">
                            @csrf @method('DELETE')
                            <button class="font-bold text-red-600">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">Belum ada jadwal.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $schedules->links() }}</div>
@endsection
