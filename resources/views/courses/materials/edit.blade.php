
@extends('layouts.app')

@section('title', 'Edit Materi')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-10">

    <a href="{{ route('courses.materials.index', $subject->id) }}"
       class="text-sm text-blue-600 hover:underline">
        ← Kembali ke Materi
    </a>

    <h1 class="text-3xl font-bold mt-4">Edit Materi</h1>

    <p class="text-gray-500 mt-2">
        {{ $subject->name }} - {{ $subject->class_name }}
    </p>

    <div class="bg-white border rounded-2xl shadow-sm p-8 mt-8">

        <form action="{{ route('posts.update', $material->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <input type="hidden" name="type" value="module">

            <div class="mb-6">
                <label class="block font-semibold mb-2">
                    Judul Materi
                </label>

                <input
                    type="text"
                    name="title"
                    value="{{ old('title', $material->title) }}"
                    class="w-full border rounded-xl px-4 py-3"
                    required
                >

                @error('title')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block font-semibold mb-2">
                    Isi Materi
                </label>

                <textarea
                    name="content"
                    rows="7"
                    class="w-full border rounded-xl px-4 py-3"
                >{{ old('content', $material->content) }}</textarea>

                @error('content')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3">

                <a href="{{ route('courses.materials.index', $subject->id) }}"
                   class="px-5 py-3 border rounded-xl">
                    Batal
                </a>

                <button type="submit"
                        class="px-5 py-3 bg-blue-600 text-white rounded-xl">
                    Simpan Perubahan
                </button>

            </div>

        </form>
    </div>
</div>
@endsection
