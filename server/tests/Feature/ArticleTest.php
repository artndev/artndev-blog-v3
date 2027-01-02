<?php

use App\Models\Article;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\deleteJson;
use function Pest\Laravel\getJson;
use function Pest\Laravel\postJson;
use function Pest\Laravel\putJson;

test('visitors cannot see a draft', function () {
    $article = Article::create(['title' => 'Draft', 'summary' => 'Secret']);

    getJson("/api/articles/{$article->id}")->assertNotFound();
});

test('the admin can see a draft', function () {
    actingAs(User::factory()->create(), 'sanctum');

    $article = Article::create([
        'title' => 'Draft',
        'summary' => 'Secret',
    ]);

    getJson("/api/articles/{$article->id}")->assertOk();
});

test('visitors can see a published article', function () {
    $article = Article::create([
        'title' => 'Article',
        'summary' => 'Secret',
        'published_at' => now()->subDay(),
    ]);

    getJson("/api/articles/{$article->id}")->assertOk();
});

test('visitors cannot delete an article', function () {
    $article = Article::create([
        'title' => 'Article',
        'summary' => 'Secret',
        'published_at' => now()->subDay(),
    ]);

    deleteJson("/api/articles/{$article->id}")->assertUnauthorized();
});

test('the admin can create an article with sections', function () {
    actingAs(User::factory()->create(), 'sanctum');

    postJson('/api/articles', [
        'title' => 'New article',
        'summary' => 'Short summary',
        'sections' => [
            ['heading' => 'Second', 'body' => 'B', 'position' => 2],
            ['heading' => 'First', 'body' => 'A', 'position' => 1],
        ],
    ])
        ->assertCreated()
        ->assertJsonCount(2, 'sections')
        ->assertJsonPath('sections.0.heading', 'First');
});

test('an article needs at least one section', function () {
    actingAs(User::factory()->create(), 'sanctum');

    postJson('/api/articles', [
        'title' => 'New article',
        'summary' => 'Short summary',
        'sections' => [],
    ])->assertUnprocessable();
});

test('the list hides drafts from visitors', function () {
    Article::create([
        'title' => 'Draft',
        'summary' => 'Secret',
    ]);

    Article::create([
        'title' => 'Article',
        'summary' => 'Secret',
        'published_at' => now()->subDay(),
    ]);

    getJson('/api/articles')->assertJsonCount(1);
});

test('updating an article replaces its sections', function () {
    actingAs(User::factory()->create(), 'sanctum');

    $article = Article::create(['title' => 'Old title', 'summary' => 'Old']);
    $article->sections()->create(['heading' => 'Old section', 'body' => 'A', 'position' => 1]);

    putJson("/api/articles/{$article->id}", [
        'title' => 'New title',
        'summary' => 'New summary',
        'sections' => [
            ['heading' => 'New section', 'body' => 'B', 'position' => 1],
        ],
    ])
        ->assertOk()
        ->assertJsonPath('title', 'New title')
        ->assertJsonCount(1, 'sections')
        ->assertJsonPath('sections.0.heading', 'New section');
});
