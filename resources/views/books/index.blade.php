@extends('layouts.app')
@section('title', 'Books')

@section('content')
<h2 class="text-3xl font-bold mb-6">📚 Books</h2>

<div class="flex justify-between mb-6">
    <h3 class="text-xl font-semibold">My Library</h3>
    <button class="bg-indigo-600 hover:bg-indigo-500 px-4 py-2 rounded">+ Add Book</button>
</div>

<div class="grid grid-cols-3 gap-6">
    <div class="bg-gray-800 p-5 rounded">
        <h4 class="font-bold">Clean Code</h4>
        <p class="text-gray-400">Robert C. Martin</p>
        <p class="text-yellow-400 mt-2">⭐ 5/5</p>
    </div>

    <div class="bg-gray-800 p-5 rounded">
        <h4 class="font-bold">The Pragmatic Programmer</h4>
        <p class="text-gray-400">Andrew Hunt</p>
        <p class="text-yellow-400 mt-2">⭐ 4/5</p>
    </div>
</div>
@endsection
