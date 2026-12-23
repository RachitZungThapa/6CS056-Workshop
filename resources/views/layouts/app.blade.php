<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Training Institute')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-gray-50 text-gray-900">

<x-navbar />

<main class="mx-auto w-full max-w-6xl flex-1 px-4 py-6 md:px-6 lg:py-8">
    @if(session('success'))
        <p class="mb-4 rounded-md border border-green-300 bg-green-50 px-4 py-3 text-green-800">
            {{ session('success') }}
        </p>
    @endif

    @yield('content')
</main>

<x-footer />

</body>
</html>