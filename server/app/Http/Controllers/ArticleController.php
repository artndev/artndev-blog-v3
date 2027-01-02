<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreArticleRequest;
use App\Models\Article;
use Illuminate\Support\Facades\DB;

class ArticleController extends Controller
{
    public function index()
    {
        $isVisitor = !auth('sanctum')->check();

        return Article::query()
            ->select(['id', 'title', 'summary', 'picture', 'published_at'])
            ->when($isVisitor, fn ($query) => $query->where('published_at', '<=', now()))
            ->get();
    }

    public function show(string $id)
    {
        $isVisitor = !auth('sanctum')->check();

        return Article::query()
            ->with('sections')
            ->when($isVisitor, fn ($query) => $query->where('published_at', '<=', now()))
            ->findOrFail($id);
    }

    public function store(StoreArticleRequest $req)
    {
        return DB::transaction(function () use ($req) {
            $article = Article::query()->create($req->validated());
            $article->sections()->createMany($req->validated('sections'));

            return $article->load('sections');
        });
    }

    public function destroy(string $id)
    {
        Article::query()->findOrFail($id)->delete();

        return response()->noContent();
    }

    public function update(StoreArticleRequest $req, string $id)
    {
        return DB::transaction(function () use ($req, $id) {
            $article = Article::query()->findOrFail($id);
            $article->update($req->validated());

            $article->sections()->delete();
            $article->sections()->createMany($req->validated('sections'));

            return $article->load('sections');
        });
    }
}
