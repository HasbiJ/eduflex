@extends('layouts.siswa')
@section('title', 'Pengumpulan Tugas - EduFlex')

@section('content')
<div class="page-header">
    <h2 class="page-title">Daftar Tugas & Pengumpulan</h2>
    <a href="{{ route('siswa.submissions.create') }}" class="btn btn-primary">+ Kumpulkan Tugas</a>
</div>

<div class="card">
    <table class="table">
        <thead>
            <tr>
                <th>Mata Pelajaran</th>
                <th>Judul Tugas</th>
                <th>Deadline</th>
                <th>Status</th>
                <th>Nilai</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tasks as $task)
                @php $submission = $task->submissions->first(); @endphp
                <tr>
                    <td>{{ $task->subject->name ?? '-' }}</td>
                    <td><strong>{{ $task->title }}</strong></td>
                    <td>{{ $task->due_date ?? '-' }}</td>
                    <td>
                        @if($submission)
                            <span class="badge badge-success">{{ $submission->status }}</span>
                        @else
                            <span class="badge badge-warning">Belum Dikumpulkan</span>
                        @endif
                    </td>
                    <td>{{ $submission->score ?? '-' }}</td>
                    <td style="display:flex; gap:6px;">
                        @if($submission)
                            <a href="{{ route('siswa.submissions.show', $submission->id) }}" class="btn btn-secondary btn-sm">Detail</a>
                            <a href="{{ route('siswa.submissions.edit', $submission->id) }}" class="btn btn-primary btn-sm">Edit</a>

                            <form action="{{ route('siswa.submissions.destroy', $submission->id) }}" method="POST" onsubmit="return confirm('Hapus pengumpulan tugas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        @else
                            <a href="{{ route('siswa.submissions.create', ['assignment_id' => $task->id]) }}" class="btn btn-primary btn-sm">Kumpulkan</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada tugas tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
