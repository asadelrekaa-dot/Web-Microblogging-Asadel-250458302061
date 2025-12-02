<?php

namespace App\Livewire\Actions;

use Livewire\Component;
use App\Models\Post;
use Illuminate\Support\Facades\Auth; // Gunakan Facade Auth

class RepostButton extends Component
{
    // Gunakan Type Hinting
    public Post $post;
    
    // Opsional: Untuk mengelola status tombol jika diperlukan
    // public bool $hasReposted = false; 

    public function mount(Post $post)
    {
        $this->post = $post;
        
        // Opsional: Cek apakah pengguna sudah repost post ini sebelumnya
        // if (Auth::check()) {
        //     $this->hasReposted = Post::where('user_id', Auth::id())
        //                              ->where('repost_id', $this->post->id)
        //                              ->exists();
        // }
    }

    public function repost()
    {
        // 1. KEAMANAN: Cek Autentikasi dan Redirect Guest
        if (!Auth::check()) {
            session()->flash('notification', 'Anda harus login untuk memposting ulang (repost).');
            return $this->redirect('/login');
        }

        // 2. Pencegahan Repost Diri Sendiri (Opsional)
        if (Auth::id() === $this->post->user_id) {
             session()->flash('warning', 'Anda memposting ulang (repost) postingan Anda sendiri.');
             // Atau hentikan: return;
        }

        // 3. Buat Postingan Baru (Repost)
        Post::create([
            'user_id' => Auth::id(), // ID pengguna yang repost (Aman karena sudah dicek)
            'content' => $this->post->content,
            'image'   => $this->post->image,
            'repost_id' => $this->post->id,
            // Tambahkan kolom lain yang mungkin perlu disalin, misalnya 'video'
        ]);

        // Opsional: Update status (jika diaktifkan)
        // $this->hasReposted = true; 

        // 4. Dispatch Event untuk memberi tahu komponen lain
        $this->dispatch('post-created'); 
        
        // 5. Berikan Notifikasi Sukses
        session()->flash('success', 'Postingan berhasil diposting ulang!');
    }

    public function render()
    {
        return view('livewire.actions.repost-button');
    }
}