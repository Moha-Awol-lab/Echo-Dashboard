@extends('layouts.app')
@section('title', 'Journal')

@section('content')
<h2 class="text-3xl font-bold mb-6">📔 Journal</h2>

<div class="flex justify-between mb-6">
    <h3 class="text-xl font-semibold">Entries</h3>
    <button class="bg-indigo-600 hover:bg-indigo-500 px-4 py-2 rounded">+ Write Entry</button>
</div>

<div class="space-y-4">
    <div class="bg-gray-800 p-4 rounded">
        <h4 class="font-bold">Sep 21, 2025</h4>
        <p class="text-gray-300">Worked on Echo app, dashboard is looking amazing 🚀.</p>
    </div>

    <div class="bg-gray-800 p-4 rounded">
        <h4 class="font-bold">Sep 20, 2025</h4>
        <p class="text-gray-300">Read a book about Laravel authentication.</p>
    </div>
</div>
@endsection
