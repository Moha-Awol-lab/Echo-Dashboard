@extends('layouts.app')
@section('title', 'Activities')

@section('content')
<h2 class="text-3xl font-bold mb-6">🏃 Activities</h2>

<div class="flex justify-between mb-6">
    <h3 class="text-xl font-semibold">Recent Activities</h3>
    <button class="bg-indigo-600 hover:bg-indigo-500 px-4 py-2 rounded">+ Add Activity</button>
</div>

<ul class="space-y-4">
    <li class="bg-gray-800 p-4 rounded">✅ Completed Task: Finish Echo Dashboard</li>
    <li class="bg-gray-800 p-4 rounded">📚 Added new book: Clean Code</li>
    <li class="bg-gray-800 p-4 rounded">✍️ Wrote a journal entry</li>
</ul>
@endsection
