@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="mx-auto w-full max-w-3xl">
        <h1 class="mb-4 text-2xl font-bold">Student Details</h1>

        <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
            <dl class="grid grid-cols-1 gap-4 md:grid-cols-2 [&_dt]:text-sm [&_dt]:text-gray-500 [&_dd]:font-semibold [&_dd]:text-gray-900">
                <div><dt>ID</dt><dd>{{ $student->id }}</dd></div>
                <div><dt>Name</dt><dd>{{ $student->name }}</dd></div>
                <div><dt>Email</dt><dd class="break-all">{{ $student->email }}</dd></div>
                <div><dt>Phone</dt><dd>{{ $student->phone }}</dd></div>
                <div class="md:col-span-2"><dt>Address</dt><dd>{{ $student->address }}</dd></div>
                <div><dt>Date of Birth</dt><dd>{{ $student->date_of_birth?->format('d M Y') }}</dd></div>
                <div><dt>Age</dt><dd>{{ $student->age ?? 'Not available' }}</dd></div>
            </dl>

            <div class="mt-6 flex flex-col gap-3 md:flex-row">
                <a href="{{ route('students.edit', $student) }}" class="rounded-md bg-blue-600 px-4 py-2 text-center font-medium text-white hover:bg-blue-700">Edit Student</a>
                <a href="{{ route('students.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-center font-medium hover:bg-gray-100">Back to Students</a>
            </div>
        </div>
    </div>
@endsection