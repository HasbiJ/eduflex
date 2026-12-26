@extends('layouts.app')

@section('title', 'Daftar Tugas')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10">

    <div class="mb-8">
        <a href="{{ route('subjects.show', $subject->id) }}"
           class="text-sm text-blue-600 hover:underline">
            ← Kembali ke Course
        </a>

        <div class="flex justify-between items-center mt-4">
            <div>
                <h1 class="text-3xl font-bold">Daftar Tugas</h1>
                <p class="text-gray-500 mt-2">
                    {{ $subject->name }} - {{ $subject->class_name }}
                </p>
            </div>

            <a href="{{ route('courses.assignments.create', $subject->id) }}"
               class="bg-blue-600 text-white px-5 py-3 rounded-xl hover:bg-blue-700">
                + Tambah Tugas
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-5">
            {{ session('success') }}
        </div>
    @endif

    <div class="space-y-4">
        @forelse ($assignments as $assignment)
            <div class="bg-white border rounded-2xl p-6 shadow-sm">
                <h2 class="text-xl font-bold">
                    {{ $assignment->title }}
                </h2>

                <p class="text-gray-600 mt-3 whitespace-pre-line">
                    {{ $assignment->description ?? 'Tidak ada deskripsi.' }}
                </p>

                <p class="text-sm text-gray-500 mt-3">
                    Deadline:
                    {{ $assignment->due_date
                        ? \Carbon\Carbon::parse($assignment->due_date)->format('d F Y H:i')
                        : 'Tidak ditentukan' }}
                </p>

                <div class="flex gap-3 mt-5">
                    <a href="{{ route('assignments.edit', $assignment->id) }}"
                       class="px-4 py-2 bg-yellow-500 text-white rounded-lg">
                        Edit
                    </a>

                    <form action="{{ route('assignments.destroy', $assignment->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="px-4 py-2 bg-red-600 text-white rounded-lg">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white border rounded-2xl p-10 text-center">
                <div class="text-4xl mb-3">📝</div>
                <h2 class="font-bold text-lg">Belum Ada Tugas</h2>
                <p class="text-gray-500 text-sm mt-2">
                    Belum ada tugas untuk kelas ini.
                </p>
            </div>
        @endforelse
    </div>

</div>
@endsection
