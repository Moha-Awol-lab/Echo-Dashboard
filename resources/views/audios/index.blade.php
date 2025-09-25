@extends('layouts.app')

@section('content')
<div class="p-6 text-white">
    <h1 class="text-2xl font-bold mb-4">🎵 Audio Library</h1>

    <div class="grid grid-cols-4 gap-4">
        <div class="bg-purple-800 p-4 rounded-xl">
            <h2 class="text-lg font-semibold">Total Tracks</h2>
            <p class="text-3xl">35</p>
        </div>
        <div class="bg-green-800 p-4 rounded-xl">
            <h2 class="text-lg font-semibold">Played</h2>
            <p class="text-3xl">15</p>
        </div>
        <div class="bg-blue-800 p-4 rounded-xl">
            <h2 class="text-lg font-semibold">Playing</h2>
            <p class="text-3xl">3</p>
        </div>
        <div class="bg-orange-800 p-4 rounded-xl">
            <h2 class="text-lg font-semibold">To Listen</h2>
            <p class="text-3xl">17</p>
        </div>
    </div>

    <div class="mt-6">
        <a href="{{ route('audios.create') }}" class="px-4 py-2 bg-purple-600 rounded">+ Add Track</a>
    </div>
</div>
@endsection
