<!DOCTYPE html>
<html lang="en" class="bg-gray-900 text-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Echo - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-800 p-5 flex flex-col">
        <h1 class="text-2xl font-bold text-indigo-400 mb-8">Echo</h1>
        <nav class="flex flex-col space-y-3">
            <a href="{{ route('dashboard') }}" class="hover:bg-gray-700 p-2 rounded">Dashboard</a>
            <a href="{{ route('activities.index') }}" class="hover:bg-gray-700 p-2 rounded">Activities</a>
            <a href="{{ route('tasks.index') }}" class="hover:bg-gray-700 p-2 rounded">Tasks</a>
            <a href="{{ route('journals.index') }}" class="hover:bg-gray-700 p-2 rounded">Journal</a>
            <a href="{{ route('books.index') }}" class="hover:bg-gray-700 p-2 rounded">Books</a>
            <a href="{{ route('calendar') }}" class="hover:bg-gray-700 p-2 rounded">Calendar</a>
            <a href="{{ route('profile') }}" class="hover:bg-gray-700 p-2 rounded">Profile</a>
            <a href="{{ route('about') }}" class="hover:bg-gray-700 p-2 rounded">About</a>
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="mt-auto">
            @csrf
            <button type="submit" class="w-full bg-red-500 hover:bg-red-600 p-2 rounded mt-6">Logout</button>
        </form>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8 overflow-y-auto">
        @yield('content')
    </main>

</body>
</html>
