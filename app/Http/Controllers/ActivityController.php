<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index() {
        $activities = [
            ['title' => 'Morning Exercise', 'description' => 'Jogging for 30 mins'],
            ['title' => 'Team Meeting', 'description' => 'Project discussion at 10 AM'],
        ];
        return view('activities.index', compact('activities'));
    }

    public function create() {
        return view('activities.create');
    }

    public function store(Request $request) {
        // Add saving logic
        return redirect()->route('activities.index')->with('success', 'Activity added!');
    }

    public function show($id) {}
    public function edit($id) {}
    public function update(Request $request, $id) {}
    public function destroy($id) {}
}
