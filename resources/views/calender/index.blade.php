<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-white leading-tight">Calendar</h2>
    </x-slot>

    <div class="py-12 bg-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <ul class="space-y-4">
                @foreach($events as $event)
                    <li class="bg-green-600 text-white rounded-lg p-4">{{ $event['date'] }} - {{ $event['title'] }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</x-app-layout>
@extends('layouts.app')

@section('content')
    <h2 class="text-3xl font-bold mb-4">Calendar</h2>
    <p class="text-gray-300 mb-6">Manage your events and schedules here.</p>

    <div class="bg-gray-800 p-6 rounded-lg shadow-md">
        <p class="text-gray-400">📅 Calendar widget or events will go here.</p>
    </div>
@endsection
