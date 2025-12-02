<?php

namespace App\Livewire\Actions;

use Livewire\Component;
use App\Models\Like;
use App\Models\Post;
use Illuminate\Support\Facades\Auth; // Gunakan Facade Auth untuk lebih jelas

class LikeButton extends Component
{
    // Properti ini harusnya bertipe Model Post
    public Post $post; 

    // Properti publik
    public bool $isLiked = false;
    public int $likesCount = 0;

    public function mount(Post $post)
    {
        $this->post = $post;
        $this->likesCount = $post->likes()->count();

        // WAJIB: Periksa apakah pengguna sudah login sebelum mencari ID mereka
        if (Auth::check()) {
            // Cek apakah pengguna saat ini sudah menyukai post ini
            $this->isLiked = $post->likes()
                ->where('user_id', Auth::id())
                ->exists();
        }
    }

    public function toggleLike()
    {
        // PENCEGAHAN ERROR: Menghentikan eksekusi jika pengguna belum login
        if (!Auth::check()) {
            // Pilihan Terbaik: Redirect ke halaman login
            session()->flash('notification', 'Anda harus login untuk menyukai postingan.');
            return $this->redirect('/login');
            
            // Atau, Anda bisa langsung menghentikan dan menampilkan pesan (jika tidak redirect)
            // return; 
        }

        $userId = Auth::id(); // Ambil ID pengguna sekali saja
        
        if ($this->isLiked) {
            // UNLIKE: Hapus record Like
            Like::where('post_id', $this->post->id)
                ->where('user_id', $userId)
                ->delete();

            $this->isLiked = false;
            $this->likesCount--;
        } else {
            // LIKE: Buat record Like baru
            Like::create([
                'post_id' => $this->post->id,
                'user_id' => $userId,
            ]);

            $this->isLiked = true;
            $this->likesCount++;
        }
        
        // Opsional: Dispatch event jika perlu me-refresh komponen lain
        // $this->dispatch('post-liked'); 
    }

    public function render()
    {
        // Pastikan nama view sudah benar
        return view('livewire.actions.like-button'); 
    }
}