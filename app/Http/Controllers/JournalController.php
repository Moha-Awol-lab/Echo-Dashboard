<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JournalController extends Controller
{
    public function index()
    {
        // Show all journal entries
        return view('journals.index');
    }

    public function create()
    {
        // Show form to create new entry
        return view('journals.create');
    }

    public function store(Request $request)
    {
        // Save new journal entry
        // Example: Journal::create($request->all());
        return redirect()->route('journals.index')->with('success', 'Journal entry added!');
    }
}
