@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="mx-auto w-full max-w-3xl">
        <h1 class="mb-4 text-2xl font-bold">Course Details</h1>

        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <dl class="grid grid-cols-1 gap-4 md:grid-cols-2 [&_dt]:text-sm [&_dt]:text-gray-500 [&_dd]:font-semibold [&_dd]:text-gray-900">
                <div><dt>ID</dt><dd>{{ $course->id }}</dd></div>
                <div><dt>Name</dt><dd>{{ $course->name }}</dd></div>
                <div class="md:col-span-2"><dt>Description</dt><dd>{{ $course->description }}</dd></div>
                <div><dt>Duration</dt><dd>{{ $course->duration }} weeks</dd></div>
                <div><dt>Fee</dt><dd>{{ number_format($course->fee, 2) }}</dd></div>
                <div><dt>Difficulty</dt><dd>{{ $course->difficulty }}</dd></div>
                <div><dt>Active</dt><dd>{{ $course->is_active ? 'Yes' : 'No' }}</dd></div>
            </dl>

            <div class="mt-6 flex flex-col gap-3 md:flex-row">
                <a href="{{ route('courses.edit', $course) }}" class="rounded-md bg-blue-600 px-4 py-2 text-center font-medium text-white hover:bg-blue-700">Edit Course</a>
                <a href="{{ route('courses.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-center font-medium hover:bg-gray-100">Back to Courses</a>
            </div>
        </div>
    </div>
@endsection