<?php

namespace App\Http\Controllers;

use App\Models\Books;
use App\Models\Categories;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return view('book.index', compact('books'));
    }

    public function show(string $id)
    {
        return view('book.show');
    }

    public function create()
    {
        return view('book.create');
    }
    
    public function edit(string $id)
    {
        return view('book.edit');
    }
}
