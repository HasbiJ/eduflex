@extends('layouts.app')

@section('title', 'Tambah Materi')

@section('content')

    <div class="max-w-3xl mx-auto px-6 py-10">

        <div class="mb-8">
            <a href="{{ route('courses.materials.index', $subject->id) }}" class="text-sm text-blue-600 hover:underline">
                ← Kembali ke Materi
            </a>

            <h1 class="text-3xl font-bold mt-4">
                Tambah Materi
            </h1>

            <p class="text-gray-500 mt-2">
                {{ $subject->name }} - {{ $subject->class_name }}
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border p-8">

            <form action="{{ route('posts.store') }}" method="POST">
                @csrf

                <input type="hidden" name="subject_id" value="{{ $subject->id }}">

                <input type="hidden" name="type" value="module">

                <div class="mb-6">
                    <label class="block font-semibold mb-2">
                        Judul Materi
                    </label>

                    <input type="text" name="title" value="{{ old('title') }}" placeholder="Contoh: Pengenalan Laravel"
                        class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500" required>

                    @error('title')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block font-semibold mb-2">
                        Isi Materi
                    </label>

                    <textarea name="content" rows="7" placeholder="Tuliskan materi pembelajaran di sini..."
                        class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500">{{ old('content') }}</textarea>

                    @error('content')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('courses.materials.index', $subject->id) }}"
                        class="px-5 py-3 rounded-xl border hover:bg-gray-50">
                        Batal
                    </a>

                    <button type="submit" class="px-5 py-3 rounded-xl bg-blue-600 text-white hover:bg-blue-700">
                        Simpan Materi
                    </button>
                </div>

            </form>

        </div>

    </div>

@endsection