@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10">

    <div class="mb-8">
        <h1 class="text-3xl font-bold">My Courses</h1>
        <p class="text-gray-500 mt-2">
            Kelola materi, tugas, dan video pembelajaran dari kelasmu.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        @forelse ($subjects as $subject)

            <a href="{{ route('subjects.show', $subject->id) }}"
               class="bg-white rounded-2xl shadow p-6 hover:shadow-lg transition">

                <div class="h-36 bg-gray-100 rounded-xl mb-4 overflow-hidden">

                    @if ($subject->banner_image)
                        <img
                            src="{{ asset('storage/' . $subject->banner_image) }}"
                            class="w-full h-full object-cover"
                            alt="{{ $subject->name }}">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                            No Banner
                        </div>
                    @endif

                </div>

                <h2 class="text-xl font-bold">
                    {{ $subject->name }}
                </h2>

                <p class="text-gray-500 mt-1">
                    {{ $subject->class_name }}
                </p>

                <p class="text-sm text-gray-400 mt-3">
                    {{ $subject->description ?? 'Belum ada deskripsi.' }}
                </p>

                <p class="text-sm font-semibold text-blue-600 mt-5">
                    Lihat Course →
                </p>

            </a>

        @empty

            <p class="text-gray-500">
                Belum ada course yang tersedia.
            </p>

        @endforelse

    </div>
</div>
@endsection
