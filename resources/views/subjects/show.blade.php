
@extends('layouts.app')

@section('title', $subject->name)

@section('content')

<div class="max-w-6xl mx-auto px-6 py-10">

    {{-- Banner Course --}}
    <div class="relative rounded-2xl overflow-hidden h-64 bg-gray-800 flex flex-col justify-center p-8">

        @if ($subject->banner_image)
            <img
                src="{{ asset('storage/' . $subject->banner_image) }}"
                class="absolute inset-0 w-full h-full object-cover">
        @endif

        <div class="absolute inset-0 bg-black/40"></div>

        <div class="relative text-white">
            <p class="text-sm">{{ $subject->user->name }}</p>

            <h1 class="text-4xl font-extrabold">
                {{ strtoupper($subject->name) }}
            </h1>

            <p class="mt-2">{{ $subject->class_name }}</p>
        </div>

    </div>

    {{-- Tiga Fitur Course --}}
    <div class="mt-10">

        <h2 class="text-2xl font-bold mb-2">
            Course Management
        </h2>

        <p class="text-gray-500 mb-6">
            Kelola materi, tugas, dan video pembelajaran kelas ini.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            {{-- Card Materi --}}
            <a href="{{ route('courses.materials.index', $subject->id) }}"
            class="bg-white rounded-2xl border p-6 shadow-sm hover:shadow-lg transition">

                <div class="text-4xl mb-4">📚</div>

                <h3 class="text-xl font-bold">Materi</h3>

                <p class="text-gray-500 text-sm mt-2">
                    Kelola materi pembelajaran untuk siswa.
                </p>

                <p class="text-blue-600 font-semibold text-sm mt-6">
                    Buka Materi →
                </p>

            </a>

            {{-- Card Tugas --}}
            <a href="{{ route('courses.assignments.index', $subject->id) }}"
            class="bg-white rounded-2xl border p-6 shadow-sm hover:shadow-lg transition">

                <div class="text-4xl mb-4">📝</div>

                <h3 class="text-xl font-bold">Tugas</h3>

                <p class="text-gray-500 text-sm mt-2">
                    Kelola dan pantau tugas siswa.
                </p>

                <p class="text-blue-600 font-semibold text-sm mt-6">
                    Buka Tugas →
                </p>

            </a>

            {{-- Card Learning Videos --}}
            <a href="{{ route('courses.learning-videos.index', $subject->id) }}"
            class="bg-white rounded-2xl border p-6 shadow-sm hover:shadow-lg transition">

                <div class="text-4xl mb-4">🎬</div>

                <h3 class="text-xl font-bold">Learning Videos</h3>

                <p class="text-gray-500 text-sm mt-2">
                    Kelola video pembelajaran Guru.
                </p>

                <p class="text-blue-600 font-semibold text-sm mt-6">
                    Buka Video →
                </p>

            </a>

        </div>
    </div>

</div>

@endsection
