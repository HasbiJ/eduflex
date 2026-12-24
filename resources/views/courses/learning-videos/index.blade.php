
@extends('layouts.app')

@section('title', 'Learning Videos')

@section('content')

<div class="max-w-6xl mx-auto px-6 py-10">

    <div class="mb-8">
        <a href="{{ route('subjects.show', $subject->id) }}"
           class="text-sm text-blue-600 hover:underline">
            ← Kembali ke Course
        </a>

        <h1 class="text-3xl font-bold mt-4">
            Learning Videos
        </h1>

        <p class="text-gray-500 mt-2">
            {{ $subject->name }} - {{ $subject->class_name }}
        </p>
    </div>

    <div class="space-y-4">

        @forelse ($videos as $video)

            <div class="bg-white border rounded-2xl p-6 shadow-sm">

                <div class="flex items-start gap-4">

                    <div class="text-3xl">🎬</div>

                    <div class="flex-1">

                        <h2 class="text-xl font-bold">
                            {{ $video->title }}
                        </h2>

                        <p class="text-gray-500 text-sm mt-2">
                            {{ $video->description ?? 'Tidak ada deskripsi.' }}
                        </p>

                        <a href="{{ $video->video_url }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-block mt-4 text-blue-600 font-semibold hover:underline">
                            Tonton Video →
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="bg-white border rounded-2xl p-10 text-center">
                <div class="text-4xl mb-3">🎬</div>

                <h2 class="font-bold text-lg">
                    Belum Ada Video
                </h2>

                <p class="text-gray-500 text-sm mt-2">
                    Belum ada video pembelajaran yang tersedia.
                </p>
            </div>

        @endforelse

    </div>

</div>

@endsection
