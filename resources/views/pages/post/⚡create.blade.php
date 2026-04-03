<?php

use App\Models\Post;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Create Post')]
class extends Component {
    public string $title = '';
    public string $content = '';

    public function save(): void
    {
        $validated = $this->validate([
            'title' => ['required', 'min:3'],
            'content' => ['required', 'min:3'],
        ]);

        Post::create($validated);

        session()->flash('success', 'Post created successfully.');

        $this->redirect('/');
    }

};
?>

<div class="mx-auto max-w-2xl p-6">
    <h1 class="mb-6 text-2xl font-bold">Create Post</h1>

    @if (session('success'))
        <div class="mb-4 rounded border border-green-500 bg-green-50 px-4 py-3 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit="save" class="space-y-4">
        <flux:input wire:model="title" label="Title" placeholder="Enter post title..." />
        <flux:textarea wire:model="content" label="Content" placeholder="Enter post content..." />
        <flux:button type="submit" color="primary">Save Post</flux:button>
    </form>
</div>
