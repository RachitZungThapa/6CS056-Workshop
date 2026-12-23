@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="mb-4 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold">Courses</h1>
            <p class="text-sm text-gray-500">View and manage training courses.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="rounded-md bg-blue-600 px-4 py-2 text-center font-medium text-white hover:bg-blue-700">Create Course</a>
    </div>

    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
        <label for="course-search" class="block text-sm font-medium">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..." class="mt-1 mb-4 block w-full rounded-md border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 md:max-w-sm">

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm [&_th]:bg-gray-100 [&_th]:px-4 [&_th]:py-3 [&_td]:whitespace-nowrap [&_td]:px-4 [&_td]:py-3 [&_tbody_tr]:border-t [&_tbody_tr]:border-gray-200 [&_tbody_tr:hover]:bg-gray-50 [&_td_a]:mr-3 [&_td_a]:text-blue-600 [&_td_a:hover]:underline [&_td_button]:cursor-pointer [&_td_button]:text-red-600 [&_td_button:hover]:underline">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Duration (weeks)</th>
                        <th>Fee</th>
                        <th>Difficulty</th>
                        <th>Active</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results">
                    @forelse($courses as $course)
                        <tr>
                            <td>{{ $course->id }}</td>
                            <td>{{ $course->name }}</td>
                            <td>{{ $course->duration }}</td>
                            <td>{{ number_format($course->fee, 2) }}</td>
                            <td>{{ $course->difficulty }}</td>
                            <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                            <td>
                                <a href="{{ route('courses.show', $course) }}">View</a>
                                <a href="{{ route('courses.edit', $course) }}">Edit</a>
                                <form action="{{ route('courses.destroy', $course) }}" method="POST" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let searchTimeout;
        let searchController = null;

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (c) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
            });
        }

        async function searchCourses(search) {
            if (searchController) {
                searchController.abort();
            }
            searchController = new AbortController();

            const params = new URLSearchParams({ search: search });

            try {
                const response = await fetch(`{{ route('courses.search', [], false) }}?${params}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: searchController.signal
                });

                if (!response.ok) {
                    throw new Error('Server error: ' + response.status);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = '<tr><td colspan="7">No courses found.</td></tr>';
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }
                courseResults.innerHTML = '<tr><td colspan="7">Something went wrong. Please try again.</td></tr>';
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 300);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            return `
                <tr>
                    <td>${course.id}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${course.duration}</td>
                    <td>${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    <td>
                        <a href="/courses/${course.id}">View</a>
                        <a href="/courses/${course.id}/edit">Edit</a>
                        <form action="/courses/${course.id}" method="POST" style="display:inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
@endsection