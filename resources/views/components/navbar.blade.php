@php
    $link = 'rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700';
    $active = 'bg-gray-700';
@endphp

<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex w-full max-w-6xl flex-col items-center gap-3 px-4 py-3 md:flex-row md:justify-between md:px-6">
        <span class="text-lg font-bold">Training Institute</span>

        <div class="flex flex-wrap items-center justify-center gap-2">
            @guest
                <a href="{{ route('register') }}" class="{{ $link }} {{ request()->routeIs('register') ? $active : '' }}">Register</a>
                <a href="{{ route('login') }}" class="{{ $link }} {{ request()->routeIs('login') ? $active : '' }}">Login</a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}" class="{{ $link }} {{ request()->routeIs('courses.*') ? $active : '' }}">Courses</a>
                <a href="{{ route('students.index') }}" class="{{ $link }} {{ request()->routeIs('students.*') ? $active : '' }}">Students</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="{{ $link }} cursor-pointer">Log Out</button>
                </form>
            @endauth
        </div>
    </div>
</nav>