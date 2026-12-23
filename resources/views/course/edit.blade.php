@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    @php
        $input = 'mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200';
    @endphp

    <div class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <h1 class="mb-4 text-2xl font-bold">Edit Course</h1>

        @include('partials.errors')

        <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $course->name) }}" class="{{ $input }}">
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium">Description</label>
                <textarea id="description" name="description" rows="4" class="{{ $input }}">{{ old('description', $course->description) }}</textarea>
                @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="duration" class="block text-sm font-medium">Duration (weeks)</label>
                <input type="number" id="duration" name="duration" value="{{ old('duration', $course->duration) }}" class="{{ $input }}">
                @error('duration') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="fee" class="block text-sm font-medium">Fee</label>
                <input type="number" step="0.01" id="fee" name="fee" value="{{ old('fee', $course->fee) }}" class="{{ $input }}">
                @error('fee') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="difficulty" class="block text-sm font-medium">Difficulty</label>
                <select id="difficulty" name="difficulty" class="{{ $input }}">
                    @foreach(['Easy', 'Medium', 'Hard'] as $level)
                        <option value="{{ $level }}" {{ old('difficulty', $course->difficulty) === $level ? 'selected' : '' }}>{{ $level }}</option>
                    @endforeach
                </select>
                @error('difficulty') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-2">
                <label for="is_active" class="text-sm font-medium">Active</label>
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" id="is_active" name="is_active" value="1" class="h-4 w-4" {{ old('is_active', $course->is_active) ? 'checked' : '' }}>
            </div>

            <div class="flex flex-col gap-3 md:flex-row">
                <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">Update Course</button>
                <a href="{{ route('courses.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-center font-medium hover:bg-gray-100">Back to Courses</a>
            </div>
        </form>
    </div>
@endsection