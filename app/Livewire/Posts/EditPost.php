<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use App\Models\Post;

class EditPost extends Component
{
    public $post;
    public $content;

    public function mount(Post $post)
    {
        $this->post = $post;
        $this->content = $post->content;
    }

    public function updatePost()
    {
        $this->validate([
            'content' => 'required|string|max:500',
        ]);

        $this->post->update([
            'content' => $this->content,
        ]);

        $this->dispatch('post-updated');
    }

    public function render()
    {
        return view('livewire.posts.edit-post');
    }
}
