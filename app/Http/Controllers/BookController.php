<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        // Show all books
        return view('books.index');
    }

    public function create()
    {
        // Show form to add new book
        return view('books.create');
    }

    public function store(Request $request)
    {
        // Save new book
        // Example: Book::create($request->all());
        return redirect()->route('books.index')->with('success', 'Book added!');
    }
}
