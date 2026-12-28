<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        return Book::all();
    }

    public function show(string $id)
    {
        return Book::query()->findOrFail($id);
    }

    public function store(StoreBookRequest $req) {
        return Book::query()->create($req->validated());
    }
}
