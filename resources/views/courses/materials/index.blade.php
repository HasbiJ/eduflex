
@extends('layouts.app')

@section('title', 'Materi Pembelajaran')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10">

    {{-- Header --}}
    <div class="mb-8">
        <a href="{{ route('subjects.show', $subject->id) }}"
           class="text-sm text-blue-600 hover:underline">
            ← Kembali ke Course
        </a>

        <div class="flex justify-between items-center mt-4">
            <div>
                <h1 class="text-3xl font-bold">Materi Pembelajaran</h1>
                <p class="text-gray-500 mt-2">
                    {{ $subject->name }} - {{ $subject->class_name }}
                </p>
            </div>

            <a href="{{ route('courses.materials.create', $subject->id) }}"
               class="bg-blue-600 text-white px-5 py-3 rounded-xl hover:bg-blue-700">
                + Tambah Materi
            </a>
        </div>
    </div>

    {{-- Daftar Materi --}}
    <div class="space-y-4">
        @forelse ($materials as $material)
            <div class="bg-white border rounded-2xl p-6 shadow-sm">
                <div class="flex items-start gap-4">
                    <div class="text-3xl">📚</div>

                    <div class="flex-1">
                        <h2 class="text-xl font-bold">{{ $material->title }}</h2>

                        <p class="text-sm text-gray-400 mt-1">
                            {{ $material->created_at->format('d F Y') }}
                        </p>

                        <p class="text-gray-600 mt-3 whitespace-pre-line">
                            {{ $material->content ?? 'Tidak ada deskripsi.' }}
                        </p>

                        {{-- Tombol Edit dan Hapus --}}
                        <div class="flex gap-3 mt-5">
                            <a href="{{ route('posts.edit', $material->id) }}"
                               class="px-4 py-2 bg-yellow-500 text-white rounded-lg">
                                Edit
                            </a>

                            <form action="{{ route('posts.destroy', $material->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus materi ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="px-4 py-2 bg-red-600 text-white rounded-lg">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white border rounded-2xl p-10 text-center">
                <div class="text-4xl mb-3">📖</div>
                <h2 class="font-bold text-lg">Belum Ada Materi</h2>
                <p class="text-gray-500 text-sm mt-2">
                    Materi untuk kelas ini belum tersedia.
                </p>
            </div>
        @endforelse
    </div>

</div>
@endsection
