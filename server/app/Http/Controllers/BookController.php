<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Models\Book;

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

    public function store(StoreBookRequest $req)
    {
        return Book::query()->create($req->validated());
    }

    public function destroy(string $id)
    {
        Book::query()->findOrFail($id)->delete();

        return response()->noContent();
    }

    public function update(StoreBookRequest $req, string $id)
    {
        $book = Book::query()->findOrFail($id);
        $book->update($req->validated());

        return $book;
    }
}
