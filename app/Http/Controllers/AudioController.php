<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Audio;

class AudioController extends Controller
{
    public function index()
    {
        $audios = Audio::all();
        return view('audios.index', compact('audios'));
    }

    public function create()
    {
        return view('audios.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        Audio::create($request->all());

        return redirect()->route('audios.index')->with('success', 'Audio track added successfully!');
    }
}
