@extends('layouts.app')

@section('content')
<div class="p-6 text-white">
    <h1 class="text-2xl font-bold mb-4">Add New Audio 🎵</h1>

    <form action="{{ route('audios.store') }}" method="POST" class="space-y-4">
        @csrf
        <input type="text" name="title" placeholder="Track Title" class="w-full p-2 rounded bg-gray-800 text-white">
        <input type="text" name="artist" placeholder="Artist" class="w-full p-2 rounded bg-gray-800 text-white">
        <input type="text" name="genre" placeholder="Genre" class="w-full p-2 rounded bg-gray-800 text-white">
        <input type="number" name="duration" placeholder="Duration (seconds)" class="w-full p-2 rounded bg-gray-800 text-white">

        <button type="submit" class="px-4 py-2 bg-purple-600 rounded">Save Audio</button>
    </form>
</div>
@endsection
