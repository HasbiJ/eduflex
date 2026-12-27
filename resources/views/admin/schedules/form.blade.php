@extends('admin.layout')
@section('title', $schedule->exists ? 'Edit jadwal' : 'Tambah jadwal')

@section('content')
<form action="{{ $schedule->exists ? route('admin.schedules.update', $schedule) : route('admin.schedules.store') }}" method="POST" class="max-w-lg rounded-2xl bg-white p-6 text-sm font-semibold shadow-sm">
    @csrf
    @if ($schedule->exists) @method('PUT') @endif
    <label>Kelas
        <select name="school_class_id" class="input" required>
            <option value="">Pilih</option>
            @foreach ($classes as $o)<option value="{{ $o->id }}" @selected(old('school_class_id', $schedule->school_class_id) == $o->id)>{{ $o->name }}</option>@endforeach
        </select>
    </label>
    <label>Guru
        <select name="teacher_id" class="input" required>
            <option value="">Pilih</option>
            @foreach ($teachers as $o)<option value="{{ $o->id }}" @selected(old('teacher_id', $schedule->teacher_id) == $o->id)>{{ $o->name }}</option>@endforeach
        </select>
    </label>
    <label>Mata pelajaran<input type="text" name="mapel" value="{{ old('mapel', $schedule->mapel) }}" class="input" required></label>
    <label>Hari
        <select name="hari" class="input" required>
            <option value="">Pilih</option>
            @foreach (\App\Models\Schedule::HARI as $o)<option @selected(old('hari', $schedule->hari) === $o)>{{ $o }}</option>@endforeach
        </select>
    </label>
    <label>Jam mulai<input type="time" name="jam_mulai" value="{{ old('jam_mulai', substr($schedule->jam_mulai, 0, 5)) }}" class="input" required></label>
    <label>Jam selesai<input type="time" name="jam_selesai" value="{{ old('jam_selesai', substr($schedule->jam_selesai, 0, 5)) }}" class="input" required></label>
    <label>Ruangan<input type="text" name="ruangan" value="{{ old('ruangan', $schedule->ruangan) }}" class="input" required></label>
    <button class="btn">Simpan</button>
    <a href="{{ route('admin.schedules.index') }}" class="ml-3 text-gray-500">Batal</a>
</form>
@endsection
