@extends('layouts.app')

@section('title', 'Edit Tugas')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-10">

    <div class="mb-8">
        <a href="{{ route('courses.assignments.index', $subject->id) }}"
           class="text-sm text-blue-600 hover:underline">
            ← Kembali ke Tugas
        </a>

        <h1 class="text-3xl font-bold mt-4">Edit Tugas</h1>

        <p class="text-gray-500 mt-2">
            {{ $subject->name }} - {{ $subject->class_name }}
        </p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border p-8">
        <form action="{{ route('assignments.update', $assignment->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label class="block font-semibold mb-2">Judul Tugas</label>

                <input type="text"
                       name="title"
                       value="{{ old('title', $assignment->title) }}"
                       class="w-full border rounded-xl px-4 py-3"
                       required>

                @error('title')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block font-semibold mb-2">Deskripsi Tugas</label>

                <textarea name="description"
                          rows="6"
                          class="w-full border rounded-xl px-4 py-3">{{ old('description', $assignment->description) }}</textarea>

                @error('description')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block font-semibold mb-2">Deadline</label>

                <input type="datetime-local"
                       name="due_date"
                       value="{{ old('due_date', $assignment->due_date ? \Carbon\Carbon::parse($assignment->due_date)->format('Y-m-d\TH:i') : '') }}"
                       class="w-full border rounded-xl px-4 py-3">

                @error('due_date')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('courses.assignments.index', $subject->id) }}"
                   class="px-5 py-3 rounded-xl border hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                        class="px-5 py-3 rounded-xl bg-blue-600 text-white hover:bg-blue-700">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
