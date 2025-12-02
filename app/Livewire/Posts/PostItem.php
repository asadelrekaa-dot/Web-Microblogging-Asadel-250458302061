<?php

namespace App\Livewire\Posts;

use Livewire\Component;
use App\Models\Post;

class PostItem extends Component
{
    public $post;

    public function mount(Post $post)
    {
        $this->post = $post;
    }

    public function render()
    {
        return view('livewire.posts.post-item');
    }
}
