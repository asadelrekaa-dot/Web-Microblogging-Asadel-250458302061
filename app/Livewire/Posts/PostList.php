<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use App\Models\Post;

class PostList extends Component
{
    public $posts;

    protected $listeners = [
        'post-created' => 'refreshPosts',
    ];

    public function mount()
    {
        $this->refreshPosts();
    }

    public function refreshPosts()
    {
        $this->posts = Post::latest()->get();
    }

    public function render()
    {
        return view('livewire.posts.post-list');
    }
}
