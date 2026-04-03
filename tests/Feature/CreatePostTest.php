<?php

use App\Models\Post;
use Livewire\Livewire;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;

test('example', function () {
    assertDatabaseMissing(Post::class, [
        'title' => 'Test Post',
        'content' => 'This is a test post.',
    ]);

    //    Livewire::test('pages::post.create')->set('title', 'Test Post')->set('content', 'This is a test post.')->call('save')->assertRedirect('/');

    Livewire::visit('pages::post.create')
        ->type('[wire\:model="title"]', 'My first post')
        ->type('[wire\:model="content"]', 'This is the content')
        ->press('Save Post')
        ->assertSee('Post created successfully.');

    assertDatabaseHas(Post::class, [
        'title' => 'Test Post',
        'content' => 'This is a test post.',
    ]);
});
