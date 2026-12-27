@extends('layouts.siswa')
@section('title', 'Kumpulkan Tugas - EduFlex')

@section('content')
<div class="page-header">
    <h2 class="page-title">Form Pengumpulan Tugas</h2>
    <a href="{{ route('siswa.submissions.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card">
    <form action="{{ route('siswa.submissions.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>Pilih Tugas *</label>
            <select name="assignment_id" class="form-control" required>
                <option value="">-- Pilih Tugas --</option>
                @foreach($tasks as $task)
                    <option value="{{ $task->id }}" {{ (old('assignment_id', $selectedAssignmentId) == $task->id) ? 'selected' : '' }}>
                        [{{ $task->subject->name ?? '-' }}] {{ $task->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Upload File Jawaban (PDF/DOC/DOCX/ZIP/JPG/PNG, maks 5MB) *</label>
            <input type="file" name="file_path" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Catatan (Opsional)</label>
            <textarea name="note" class="form-control" rows="3" placeholder="Tulis catatan untuk guru...">{{ old('note') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Kirim Jawaban</button>
    </form>
</div>
@endsection
