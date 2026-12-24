
@extends('layouts.app')

@section('title', 'Daftar Tugas')

@section('content')

<div class="max-w-6xl mx-auto px-6 py-10">

    {{-- Header --}}
    <div class="mb-8">
        <a href="{{ route('subjects.show', $subject->id) }}"
           class="text-sm text-blue-600 hover:underline">
            ← Kembali ke Course
        </a>

        <h1 class="text-3xl font-bold mt-4">
            Daftar Tugas
        </h1>

        <p class="text-gray-500 mt-2">
            {{ $subject->name }} - {{ $subject->class_name }}
        </p>
    </div>

    {{-- Daftar Tugas --}}
    <div class="space-y-4">

        @forelse ($assignments as $assignment)

            <div class="bg-white border rounded-2xl p-6 shadow-sm">

                <div class="flex items-start gap-4">

                    <div class="text-3xl">📝</div>

                    <div class="flex-1">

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

                    </div>

                </div>

            </div>

        @empty

            <div class="bg-white border rounded-2xl p-10 text-center">
                <div class="text-4xl mb-3">📝</div>

                <h2 class="font-bold text-lg">
                    Belum Ada Tugas
                </h2>

                <p class="text-gray-500 text-sm mt-2">
                    Tugas untuk kelas ini belum tersedia.
                </p>
            </div>

        @endforelse

    </div>

</div>

@endsection
