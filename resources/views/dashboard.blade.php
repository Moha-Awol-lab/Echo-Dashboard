@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div>
    <h2 class="text-3xl font-bold">Good morning, {{ Auth::user()->name }}!</h2>
    <p class="text-gray-400">{{ now()->format('l, F d, Y') }}</p>

    <div class="grid grid-cols-4 gap-6 mt-8">
        <!-- Tasks -->
        <div class="bg-gray-800 p-5 rounded-lg shadow">
            <h3 class="text-xl font-semibold">Total Tasks</h3>
            <p class="mt-2 text-3xl font-bold">7</p>
            <p class="text-sm text-gray-400">6 completed (86%)</p>
        </div>

        <!-- Media -->
        <div class="bg-gray-800 p-5 rounded-lg shadow">
            <h3 class="text-xl font-semibold">Media Tracked</h3>
            <p class="mt-2 text-3xl font-bold">2</p>
            <p class="text-sm text-yellow-400">Avg rating: 8.0 ⭐</p>
        </div>

        <!-- Journal -->
        <div class="bg-gray-800 p-5 rounded-lg shadow">
            <h3 class="text-xl font-semibold">Journal Entries</h3>
            <p class="mt-2 text-3xl font-bold">5</p>
            <p class="text-sm text-gray-400">1 this week</p>
        </div>

        <!-- Focus -->
        <div class="bg-gray-800 p-5 rounded-lg shadow">
            <h3 class="text-xl font-semibold">Today's Focus</h3>
            <p class="mt-2 text-3xl font-bold">0</p>
            <p class="text-sm text-gray-400">Tasks due today</p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mt-10">
        <h3 class="text-xl font-semibold mb-4">Quick Actions</h3>
        <div class="grid grid-cols-4 gap-6">
            <button class="bg-indigo-600 hover:bg-indigo-500 p-5 rounded-lg">+ Add Task</button>
            <button class="bg-purple-600 hover:bg-purple-500 p-5 rounded-lg">+ Add Media</button>
            <button class="bg-green-600 hover:bg-green-500 p-5 rounded-lg">+ Write Journal</button>
            <button class="bg-orange-600 hover:bg-orange-500 p-5 rounded-lg">+ Add Memory</button>
        </div>
    </div>
</div>
@endsection
