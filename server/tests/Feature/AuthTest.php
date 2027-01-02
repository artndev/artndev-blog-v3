<?php

use App\Models\User;

use function Pest\Laravel\postJson;

test('the right password allows access', function () {
    $user = User::factory()->create(['password' => 'secret']);

    postJson('/api/login', ['email' => $user->email, 'password' => 'secret'])
        ->assertOk()
        ->assertJsonStructure(['token']);
});

test('the wrong password does not allow access', function () {
    $user = User::factory()->create(['password' => 'secret']);

    postJson('/api/login', ['email' => $user->email, 'password' => 'wrong'])
        ->assertUnauthorized();
});
