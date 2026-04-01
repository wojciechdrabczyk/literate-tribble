<?php

use Livewire\Livewire;
use App\Models\Post;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

test('example', function () {
    assertDatabaseMissing(Post::class, [
        'title' => 'Test Post',
        'content' => 'This is a test post.',
    ]);

    Livewire::test('pages::post.create')->set('title', 'Test Post')->set('content', 'This is a test post.')->call('save')->assertRedirect('/');

    assertDatabaseHas(Post::class, [
        'title' => 'Test Post',
        'content' => 'This is a test post.',
    ]);
});
