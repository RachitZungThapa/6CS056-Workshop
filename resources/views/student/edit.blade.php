@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    @php
        $input = 'mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200';
    @endphp

    <div class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
        <h1 class="mb-4 text-2xl font-bold">Edit Student</h1>

        @include('partials.errors')

        <form action="{{ route('students.update', $student) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $student->name) }}" class="{{ $input }}">
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $student->email) }}" class="{{ $input }}">
                @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="phone" class="block text-sm font-medium">Phone</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone', $student->phone) }}" class="{{ $input }}">
                @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="address" class="block text-sm font-medium">Address</label>
                <textarea id="address" name="address" rows="3" class="{{ $input }}">{{ old('address', $student->address) }}</textarea>
                @error('address') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="date_of_birth" class="block text-sm font-medium">Date of Birth</label>
                <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}" class="{{ $input }}">
                @error('date_of_birth') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-3 md:flex-row">
                <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700">Update Student</button>
                <a href="{{ route('students.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-center font-medium hover:bg-gray-100">Back to Students</a>
            </div>
        </form>
    </div>
@endsection