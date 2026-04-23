<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return view('category.index');
    }

    public function show(string $id)
    {
        return view('category.show');
    }

    public function create()
    {
        return view('category.create');
    }

    public function edit(string $id)
    {
        return view('category.edit');
    }
}
